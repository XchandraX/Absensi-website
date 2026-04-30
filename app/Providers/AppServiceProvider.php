<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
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
        //

        Route::resource('kelas', \App\Http\Controllers\AcademicController::class)
            ->names([
                'index' => 'kelas.index',
                'store' => 'kelas.store',
                'update' => 'kelas.update',
                'destroy' => 'kelas.destroy',
            ])
            ->except(['show', 'create', 'edit']); // Kita tidak butuh halaman create/edit terpisah

        Route::resource('jurusan', \App\Http\Controllers\AcademicController::class)
            ->names([
                'index' => 'jurusan.index',
                'store' => 'jurusan.store',
                'update' => 'jurusan.update',
                'destroy' => 'jurusan.destroy',
            ])
            ->except(['show', 'create', 'edit']);
    }
}
