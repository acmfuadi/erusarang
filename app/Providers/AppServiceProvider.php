<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Observers\ComplaintObserver;
use App\Http\View\Composers\NavbarComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Daftarkan NavbarComposer agar data menu dikirim ke seluruh file Blade
        View::composer('*', NavbarComposer::class);

        // DAFTARKAN OBSERVER PENGADUAN
        // Setiap ada perubahan data di model Complaint, Observer akan mendeteksinya
        Complaint::observe(ComplaintObserver::class);
    }
}