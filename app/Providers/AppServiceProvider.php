<?php

namespace App\Providers;

use App\Models\Barang;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Notifikasi stok menipis/habis untuk banner di layout (khusus admin).
        View::composer('gudang.layout', function ($view) {
            $count = 0;
            if (auth()->check() && optional(auth()->user())->role === 'admin') {
                $count = Barang::where('stok_baik', '<=', 0)
                    ->orWhere(function ($q) {
                        $q->where('stok_total', '>', 0)
                            ->whereRaw('stok_baik < stok_total * 0.1');
                    })
                    ->count();
            }
            $view->with('lowStockCount', $count);
        });
    }
}
