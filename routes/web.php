<?php

use App\Http\Controllers\homeController;
use App\Livewire\Backend\Accounts\AccountIndex;
use App\Livewire\Backend\Accounts\AccountTypes;
use App\Livewire\Backend\Accounts\CreateAccount;
use App\Livewire\Backend\Auth\LoginIndex;
use App\Livewire\Backend\Bursa\BursaIndex;
use App\Livewire\Backend\Categories\CategoriesIndex;
use App\Livewire\Backend\Dashboard\DashboradIndex;
use App\Livewire\Backend\Items\ItemsIndex;
use App\Livewire\Backend\PointOfSale\PosIndex;
use App\Livewire\Backend\Settings\SettingIndex;
use App\Livewire\Backend\Store\StotreManagement;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
    ],
    function () {
        Route::get('/login', LoginIndex::class)->name('login');
        Route::get('/gold-prices', [homeController::class, 'getGoldPrices']);

        Route::middleware('auth')->group(function () {
            Route::get('/', DashboradIndex::class)->name('admin.dashboard');
            Route::get('/settings', SettingIndex::class)->name('admin.settings');
            Route::get('/accountTypes', AccountTypes::class)->name('admin.accountTypes');
            Route::get('/accounts', AccountIndex::class)->name('admin.accounts');
            Route::get('/account/create', CreateAccount::class)->name('admin.account.create');
            Route::get('/items', ItemsIndex::class)->name('admin.items');
            Route::get('/categories', CategoriesIndex::class)->name('admin.categories');
            Route::get('/bursa-prices', BursaIndex::class)->name('admin.bursa.price');
            Route::get('/store', StotreManagement::class)->name('admin.store');
            Route::get('/pos', PosIndex::class)->name('admin.pos');

        });

    }
);
