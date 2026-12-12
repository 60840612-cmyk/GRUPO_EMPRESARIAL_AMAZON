<?php

namespace App\Providers;

use App\Models\Repuesto;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('plantillas.app', function ($vista): void {
            $repuestosStockBajo = collect();

            try {
                if (Auth::check() && Auth::user()?->can('repuestos.ver') && Schema::hasTable('repuestos')) {
                    $repuestosStockBajo = Repuesto::where('activo', true)
                        ->stockBajo()
                        ->orderBy('stock_actual')
                        ->limit(6)
                        ->get(['id', 'sku', 'nombre', 'stock_actual', 'stock_minimo', 'unidad']);
                }
            } catch (Throwable) {
                $repuestosStockBajo = collect();
            }

            $vista->with('repuestosStockBajoNav', $repuestosStockBajo);
        });
    }
}
