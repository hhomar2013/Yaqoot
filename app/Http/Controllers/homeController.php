<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class homeController extends Controller
{

    public function getOldGoldPrices()
    {
        try {
            $goldResponse     = Http::get('https://api.gold-api.com/price/XAU');
            $exchangeResponse = Http::get('https://open.er-api.com/v6/latest/USD');

            if ($goldResponse->successful() && $exchangeResponse->successful()) {
                $priceInUsd = $goldResponse->json()['price'];
                $usdToEgp   = $exchangeResponse->json()['rates']['EGP'];

                // تحويل سعر الأونصة للجنيه
                $ounceInEgp = $priceInUsd * $usdToEgp;
                // سعر جرام 24 الخام
                // $baseGram24 = $ounceInEgp / 31.1034768;
                $baseGram24 = $ounceInEgp / 31.1034768;

                /**
                 * إعدادات الهامش (Margins)
                 * يمكنك تغيير هذه النسب بناءً على رغبتك أو جلبها من قاعدة البيانات
                 * Buy Margin: السعر اللي المحل بيشتري بيه (أقل من الخام)
                 * Sell Margin: السعر اللي المحل بيبيع بيه (أعلى من الخام)
                 */
                $sellMargin = 1.015; // زيادة 1.5% عند البيع
                $buyMargin  = 0.985; // نقص 1.5% عند الشراء

                $calculateRates = function ($basePrice) use ($sellMargin, $buyMargin) {
                    return [
                        'raw'  => round($basePrice, 2),
                        'sell' => round($basePrice * $sellMargin, 2), // السعر للزبون
                        'buy'  => round($basePrice * $buyMargin, 2),  // السعر من الزبون
                    ];
                };

                return [
                    'currency'    => 'EGP',
                    'gold_data'   => [
                        '24k' => $calculateRates($baseGram24),
                        '21k' => $calculateRates(($baseGram24 * 21) / 24),
                        '18k' => $calculateRates(($baseGram24 * 18) / 24),
                    ],
                    'last_update' => now()->format('Y-m-d H:i:s'),
                ];
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function getGoldPrices()
    // {
    //     $usdToEgp = 0.0;
    //     try {

    //         $goldResponse     = Http::timeout(5)->get('https://api.gold-api.com/price/XAU');
    //         $exchangeResponse = Http::timeout(5)->get('https://open.er-api.com/v6/latest/USD');

    //         if (! $goldResponse->successful() || ! $exchangeResponse->successful()) {
    //             return response()->json([
    //                 'error' => 'Failed to fetch data from APIs',
    //             ], 500);
    //         }

    //         $priceInUsd = $goldResponse->json()['price']; // ounce price
    //         $baseUsd     = $exchangeResponse->json()['rates']['EGP'];
    //         if ($baseUsd) {
    //             //  * 1.029
    //             $usdToEgp = round($baseUsd + 0.31, 4);
    //         }
    //         /**
    //          * 🧠 تحويل الأونصة إلى جرام
    //          */
    //         $ounceInEgp = ($priceInUsd * $usdToEgp);
    //         $gram24     = $ounceInEgp / 31.1034768;

    //         /**
    //          * 💡 نسب الأعيرة (ثابتة علميًا)
    //          */
    //         $karats = [
    //             '24k' => 1.00,
    //             // '22k' => 0.916,
    //             '21k' => 0.875,
    //             '18k' => 0.75,
    //         ];

    //         /**
    //          * 💰 هامش الربح (ممكن تخليه من DB بعدين)
    //          * - buy: المحل يشتري من الزبون (أقل)
    //          * - sell: المحل يبيع للزبون (أعلى)
    //          */
    //         $margins = [
    //             '24k' => ['buy' => 0.995, 'sell' => 1.010],
    //             // '24k' => ['buy' => 1.0001, 'sell' => 1.008],
    //             // '22k' => ['buy' => 0.993, 'sell' => 1.012],
    //             '21k' => ['buy' => 0.992, 'sell' => 1.015],
    //             '18k' => ['buy' => 0.990, 'sell' => 1.018],
    //         ];

    //         $result = [];

    //         foreach ($karats as $k => $ratio) {

    //             $basePrice = $gram24 * $ratio;

    //             $buyMargin  = $margins[$k]['buy'];
    //             $sellMargin = $margins[$k]['sell'];

    //             $result[$k] = [
    //                 'السعر الاساسي' => round($basePrice, 2),
    //                 'شراء'          => round($basePrice * $buyMargin, 2),
    //                 'بيع'           => round($basePrice * $sellMargin, 2),
    //             ];
    //         }

    //         return response()->json([
    //             'currency'   => 'EGP',
    //             'gold'       => $result,
    //             'source'     => [
    //                 'سعر الأونصة'       => round($priceInUsd, 2),
    //                 'سعر الدولار اليوم' => round($usdToEgp, 2),
    //             ],
    //             'updated_at' => now()->toDateTimeString(),
    //         ]);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }
    public function getGoldPrices()
    {
        try {
            $goldResponse     = Http::timeout(5)->get('https://api.gold-api.com/price/XAU');
            $exchangeResponse = Http::timeout(5)->get('https://open.er-api.com/v6/latest/USD');

            if (! $goldResponse->successful() || ! $exchangeResponse->successful()) {
                return response()->json([
                    'error' => 'Failed to fetch data from APIs',
                ], 500);
            }

            $priceInUsd = $goldResponse->json('price');
            $baseUsd    = $exchangeResponse->json('rates.EGP');

            if (! $priceInUsd || ! $baseUsd) {
                return response()->json(['error' => 'Invalid API payload structure'], 500);
            }

            // حساب سعر الدولار بدون تقريب مبكر (احتفظ بالكسر كاملاً للحسابات)
            $usdToEgp = $baseUsd;

            /**
             * 🧠 تحويل الأونصة إلى جرام عيار 24
             * ملحوظة: لو لاحظت أن السعر لا يزال أعلى بـ 2 جنيه، جرب تغيير القسمة إلى 31.1035 مباشرة
             */
            $ounceInEgp = $priceInUsd * $usdToEgp;
            // $gram24     = $ounceInEgp / 31.1034768;
            $gram24 = $ounceInEgp / 31.10;



            $karats = [
                '24k' => 1.00,
                '21k' => 0.875,
                '18k' => 0.75,
            ];


            $spreads = [
                '24k' => 23, // يطرح 23 للشراء ويجمع 23 للبيع ليطابق الـ Spread الضيق
                '21k' => 25, // عيار 21 وسوقه أسرع فـ السبريد أوسع قليلاً
                '18k' => 30, // عيار 18 سبريد أعلي بسبب حركة التشغيل والمصنعية
            ];

            $result = [];

            foreach ($karats as $k => $ratio) {
                // الحساب يتم بالكسور العائمة الكاملة (Floating points) بدون تقريب جزئي
                $basePrice = $gram24 * $ratio;

                // تطبيق فرق الجنيهات الثابت (طرح للشراء وجمع للبيع)
                $buyPrice  = $basePrice - $spreads[$k];
                $sellPrice = $basePrice + $spreads[$k];

                $result[$k] = [
                    'السعر الاساسي'   => round($basePrice, 2),
                    // التقريب النهائي يتم هنا فقط لعرض الأرقام بشكل نظيف للعميل
                    'شراء'            => round($buyPrice, 2),
                    'بيع'             => round($sellPrice, 2),
                    'الفارق فـ السوق' => $spreads[$k] * 2, // يوضح لك إجمالي فجوة البيع والشراء للعيار
                ];
            }

            return response()->json([
                'currency'   => 'EGP',
                'gold'       => $result,
                'source'     => [
                    'الشاشه'            => round($priceInUsd, 2),
                    'سعر الدولار اليوم' => round($usdToEgp, 2),
                ],
                'updated_at' => now()->toDateTimeString(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
