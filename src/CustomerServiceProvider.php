<?php

declare(strict_types=1);

namespace Herkobi\Customer;

use App\Support\Modules\ModuleListeners;
use App\Support\Registry\MenuRegistry;
use App\Support\Registry\PermissionRegistry;
use Herkobi\Customer\Http\Controllers\Panel\CustomersController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Cari kart (müşteri) modülü — generic ve tek başına çalışan bir cari kart
 * yönetimi. Çekirdeği düzenlemeden `panel.*` hook'larına bağlanır ve başka
 * hiçbir modüle bağımlı değildir; ihtiyaç duyulan her kurulumda tek başına
 * kullanılır (servis, cihaz vb. modüller kendi olaylarını `Customer\*Event`
 * üzerinden dinleyerek bağlanabilir).
 */
final class CustomerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Modül listener'ları çekirdek auto-discovery ile bulunamaz; açıkça bağla.
        ModuleListeners::discover(__DIR__.'/Listeners', 'Herkobi\\Customer\\Listeners');

        // (a) Rotalar — panel middleware grubunun içinde; `panel.` önekini miras alır.
        hooks()->action('panel.routes.register', function (): void {
            Route::controller(CustomersController::class)
                ->prefix('customers')
                ->name('customers.')
                ->group(function (): void {
                    Route::get('/', 'index')->name('index');
                    Route::get('/search', 'search')->name('search');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{customer}', 'show')->name('show');
                    Route::put('/{customer}', 'update')->name('update');
                    Route::delete('/{customer}', 'destroy')->name('destroy');
                    Route::post('/{customer}/app-access', 'grantAppAccess')->name('app-access');
                });
        });

        // (b) Menü — kendi grubu.
        hooks()->action('panel.menu.register', function (MenuRegistry $menu): void {
            $menu->group('panel', 'customer', 'Müşteriler', 12);

            $menu->add('panel', 'customer', [
                'key' => 'panel.customers',
                'title' => 'Müşteriler',
                'href' => '#',
                'icon' => 'contactRound',
                'permission' => 'panel.customers.index',
                'order' => 10,
                'items' => [
                    [
                        'key' => 'panel.customers.index',
                        'title' => 'Müşteriler',
                        'href' => route('panel.customers.index'),
                        'permission' => 'panel.customers.index',
                        'order' => 10,
                    ],
                    [
                        'key' => 'panel.customers.create',
                        'title' => 'Yeni Müşteri',
                        'href' => route('panel.customers.create'),
                        'permission' => 'panel.customers.create',
                        'order' => 20,
                    ],
                ],
            ]);
        });

        // (c) Yetkiler — source = modül anahtarı (install/uninstall bunu kullanır).
        hooks()->action('panel.permissions.register', function (PermissionRegistry $permissions): void {
            $permissions->addMany('panel', [
                ['name' => 'panel.customers.index', 'group' => 'Müşteriler', 'label' => 'Müşterileri görüntüle'],
                ['name' => 'panel.customers.search', 'group' => 'Müşteriler', 'label' => 'Müşteri ara'],
                ['name' => 'panel.customers.create', 'group' => 'Müşteriler', 'label' => 'Müşteri oluşturma ekranı'],
                ['name' => 'panel.customers.store', 'group' => 'Müşteriler', 'label' => 'Müşteri ekle'],
                ['name' => 'panel.customers.show', 'group' => 'Müşteriler', 'label' => 'Müşteri detayını görüntüle'],
                ['name' => 'panel.customers.update', 'group' => 'Müşteriler', 'label' => 'Müşteri güncelle'],
                ['name' => 'panel.customers.destroy', 'group' => 'Müşteriler', 'label' => 'Müşteri sil'],
                ['name' => 'panel.customers.app-access', 'group' => 'Müşteriler', 'label' => 'Müşteriye uygulama erişimi aç'],
            ], source: 'customer');
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
