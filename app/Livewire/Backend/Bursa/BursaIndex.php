<?php
namespace App\Livewire\Backend\Bursa;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;

class BursaIndex extends Component
{
    public array $source = [];
    public array $trends = [];
    public String $currency;
    public $updated_now;
    public $screen_now;
    public $usd_price;
    public $one_pound;
    public $gold_usd_price;

    public function mount()
    {
        $this->fetchPrices();
    }

    public function fetchPrices()
    {
        try {
            // 1. جلب بيانات الـ API (مكيشة لمدة 9 ثواني لحماية السيرفر)
            $goldData = Cache::remember('gold_api_data', 9, function () {
                $goldResponse     = Http::timeout(5)->get('https://api.gold-api.com/price/XAU');
                $exchangeResponse = Http::timeout(5)->get('https://open.er-api.com/v6/latest/USD');

                if (! $goldResponse->successful() || ! $exchangeResponse->successful()) {
                    throw new \Exception('Failed to fetch data from APIs');
                }

                return [
                    'price' => $goldResponse->json('price'),
                    'egp'   => $exchangeResponse->json('rates.EGP'),
                ];
            });

            $priceInUsd = $goldData['price'];
            $baseUsd    = $goldData['egp'];

            if (! $priceInUsd || ! $baseUsd) {
                throw new \Exception('Invalid API payload structure');
            }

            $usdToEgp = $baseUsd + 0.17;
            // $usdToEgp   = $baseUsd;
            $ounceInEgp = $priceInUsd * $usdToEgp;
            $gram24     = $ounceInEgp / 31.10;

            $karats = [
                '24k' => 1.00,
                '21k' => 0.875,
                '18k' => 0.75,
            ];

            // $spreads = [
            //     '24k' => 23,
            //     '21k' => 25,
            //     '18k' => 30,
            // ];

            $spreads_sell = [
                '24k' => 94.4,
                '21k' => 82.59,
                '18k' => 70.79,
            ];

            $spreads_buy = [
                '24k' => 49.675,
                '21k' => 42.59,
                '18k' => 36.51,
            ];

            $result        = [];
            $currentPrices = [];

            // 💡 2. استدعاء الأسعار والاتجاهات التاريخية المخزنة في كاش السيرفر العام
            $globalLastPrices = Cache::get('global_last_gold_prices', []);
            $globalLastTrends = Cache::get('global_last_gold_trends', []);

            foreach ($karats as $k => $ratio) {
                $basePrice = $gram24 * $ratio;
                $buyPrice  = round($basePrice, 2) + $spreads_buy[$k];
                $sellPrice = round($basePrice, 2) + $spreads_sell[$k];

                $newMainPrice      = round($basePrice, 2);
                $currentPrices[$k] = $newMainPrice; // لتحديث الكاش لاحقاً

                // 🧠 3. المقارنة بالكاش العام للسيرفر (حتى لو المستخدم لسه فاتح الصفحة حالا)
                if (isset($globalLastPrices[$k])) {
                    $oldPrice = $globalLastPrices[$k];

                    if ($newMainPrice > $oldPrice) {
                        $this->trends[$k] = 'up';
                    } elseif ($newMainPrice < $oldPrice) {
                        $this->trends[$k] = 'down';
                    } else {
                        // لو السعر الحالي مساوي لآخر سعر مسجل، احتفظ بآخر اتجاه (صعود أو هبوط)
                        // بدلاً من العودة لكلمة "مستقر"، عشان يفضل السهم ظاهر للمستخدمين
                        $this->trends[$k] = $globalLastTrends[$k] ?? 'stable';
                    }
                } else {
                    $this->trends[$k] = 'stable'; // أول تشغيل للسيستم بالكامل فقط
                }

                $result[$k] = [
                    'main_price'     => $newMainPrice,
                    'purchase_price' => round($buyPrice, 2),
                    'sale_price'     => round($sellPrice, 2),
                    'remaning'       => $spreads_sell[$k] * 2,
                ];
                if ($k == '21k') {
                    $this->one_pound = round($sellPrice, 2) * 8;
                }
            }

            // 💡 4. حفظ الأسعار والاتجاهات الحالية في الكاش العام (صلاحية يوم كامل)
            // لتعتمد عليها الصفحة في الريفريش القادم أو عند فتح مستخدم جديد للشاشة
            Cache::put('global_last_gold_prices', $currentPrices, 86400);
            Cache::put('global_last_gold_trends', $this->trends, 86400);

            $this->currency    = __('EGP');
            $this->screen_now  = round($priceInUsd, 2);
            $this->usd_price   = round($usdToEgp, 2);
            $this->source      = $result;
            $this->updated_now = now()->format('Y-m-d H:i:s');

        } catch (\Exception $e) {
            Log::error('Gold API Error: ' . $e->getMessage());

            // Fallback: لو الـ API علّق لأي سبب، اعرض آخر داتا مكيّشة عشان الشاشة متبوظش
            $this->trends = Cache::get('global_last_gold_trends', []);
        }
    }

    public function fetchPrices1()
    {
        try {
            // 1. جلب البيانات العالمية (مكيشة)
            $goldData = Cache::remember('gold_api_data', 9, function () {
                $goldResponse     = Http::timeout(5)->get('https://api.gold-api.com/price/XAU');
                $exchangeResponse = Http::timeout(5)->get('https://open.er-api.com/v6/latest/USD');

                return [
                    'price' => $goldResponse->json('price'),
                    'egp'   => $exchangeResponse->json('rates.EGP'),
                ];
            });

            $priceInUsd  = $goldData['price']; // سعر الأونصة عالمياً بالدولار
             $officialUsd = $goldData['egp'];   // سعر الدولار الرسمي في البنك


            // 💡 2. افترض إننا جلبنا سعر عيار 21 من السوق المصري (عبر Scraping أو داتا عندك)
            // هنعمل fallback للأرقام دي لو الـ Scraping فشل عشان السيستم ميوقفش
            $local21Sell = $this->getScraped21SellPrice() ?? 3200.00;
            $local21Buy  = $this->getScraped21BuyPrice() ?? 3150.00;

            // 🧠 3. حساب السعر الصافي لجرام 24 في مصر (بدون هوامش) بناءً على عيار 21 محلي
            $localGram24Base = $local21Sell / 0.875;

            // 🪙 4. حساب "دولار الصاغة" الحقيقي للمقارنة بالعالمي
            // جرام 24 عالمياً بالدولار = سعر الأونصة / وزن الأونصة
            $globalGram24InUsd = $priceInUsd / 31.1034768;

            // دولار الصاغة = سعر الجرام محلي بالجنيه / سعره عالمي بالدولار
            $goldUsdPrice = $localGram24Base / $globalGram24InUsd;

                                                         // 📊 5. حساب الهوامش (Spreads) الحالية في السوق المصري ديناميكياً
            $local21Spread = $local21Sell - $local21Buy; // الفارق بين البيع والشراء لعيار 21
            $baseSpread24  = $local21Spread / 0.875;     // الفارق المقابل لعيار 24

            // توزيع الهوامش ديناميكياً بناءً على نقاء كل عيار
            $dynamicSpreads = [
                '24k' => $baseSpread24,
                '21k' => $local21Spread,
                '18k' => $baseSpread24 * 0.75,
            ];

            $karats = [
                '24k' => 1.00,
                '21k' => 0.875,
                '18k' => 0.75,
            ];

            $result           = [];
            $currentPrices    = [];
            $globalLastPrices = Cache::get('global_last_gold_prices', []);
            $globalLastTrends = Cache::get('global_last_gold_trends', []);

            foreach ($karats as $k => $ratio) {
                // السعر الأساسي للعيار في مصر
                $basePrice         = $localGram24Base * $ratio;
                $newMainPrice      = round($basePrice, 2);
                $currentPrices[$k] = $newMainPrice;

                // حساب البيع والشراء بناءً على الهامش الديناميكي المستنتج من السوق
                $sellPrice = $newMainPrice;
                $buyPrice  = $newMainPrice - $dynamicSpreads[$k]; // الشراء دايماً أقل من البيع بالهامش

                // حساب الاتجاهات (نفس اللوجيك المحترم بتاعك)
                if (isset($globalLastPrices[$k])) {
                    $oldPrice = $globalLastPrices[$k];
                    if ($newMainPrice > $oldPrice) {
                        $this->trends[$k] = 'up';
                    } elseif ($newMainPrice < $oldPrice) {
                        $this->trends[$k] = 'down';
                    } else {
                        $this->trends[$k] = $globalLastTrends[$k] ?? 'stable';
                    }
                } else {
                    $this->trends[$k] = 'stable';
                }

                $result[$k] = [
                    'main_price'     => $newMainPrice,
                    'purchase_price' => round($buyPrice, 2),           // السعر اللي التطبيق بيشتري بيه من العميل
                    'sale_price'     => round($sellPrice, 2),          // السعر اللي التطبيق بيبيع بيه للعميل
                    'remaining'      => round($dynamicSpreads[$k], 2), // الهامش الفعلي للعيار ده
                ];

                if ($k === '21k') {
                    $this->one_pound = $newMainPrice * 8; // الجنيه الذهب الصافي بدون مصنعية
                }
            }

            // حفظ الكاش
            Cache::put('global_last_gold_prices', $currentPrices, 86400);
            Cache::put('global_last_gold_trends', $this->trends, 86400);

            // البيانات الإضافية للشاشة
            $this->currency   = __('EGP');
            $this->screen_now = round($priceInUsd, 2);

            // هنا هتعرض للمستخدم مقارنة ذكية جداً:
            // سعر البنك الرسمي vs سعر دولار الصاغة الفعلي المتداول في الذهب
            $this->usd_price      = round($officialUsd, 2);
            $this->gold_usd_price = round($goldUsdPrice, 2); // دولار الصاغة الحقيقي

            $this->source      = $result;
            $this->updated_now = now()->format('Y-m-d H:i:s');

        } catch (\Exception $e) {
            Log::error('Gold Dynamic API Error: ' . $e->getMessage());

            // 🛡️ Fallback الآمن والشامل: عند حدوث أي خطأ، يتم سحب البيانات القديمة بالكامل
            // لمنع الشاشة من الانهيار أو الظهور فارغة للمستخدم
            $this->trends = Cache::get('global_last_gold_trends', []);
            $cachedPrices = Cache::get('global_last_gold_prices', []);

            $fallbackSource = [];
            $spreads_sell   = ['24k' => 94.4, '21k' => 82.59, '18k' => 70.79];
            $spreads_buy    = ['24k' => 49.675, '21k' => 42.59, '18k' => 36.51];

            foreach ($cachedPrices as $k => $price) {
                $fallbackSource[$k] = [
                    'main_price'     => $price,
                    'purchase_price' => round($price + $spreads_buy[$k], 2),
                    'sale_price'     => round($price + $spreads_sell[$k], 2),
                    'remaining'      => $spreads_sell[$k] * 2,
                ];
                if ($k === '21k') {
                    $this->one_pound = round($price + $spreads_sell[$k], 2) * 8;
                }
            }

            $this->currency    = __('EGP');
            $this->source      = $fallbackSource;
            $this->updated_now = now()->format('Y-m-d H:i:s') . ' (Cached)';
        }
    }

    #[Layout('backend.layouts.cp')]
    public function render()
    {

        return view('livewire.backend.bursa.bursa-index');
    }
}
