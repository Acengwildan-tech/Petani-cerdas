<?php

namespace App\Providers;

use App\Services\PetaniNotificationService;
use Illuminate\Support\Facades\Auth;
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
        View::composer('petani.layout', function ($view) {
            $user = Auth::user();
            if ($user && $user->role === 'petani') {
                $data = app(PetaniNotificationService::class)->getNotificationsFor($user);
                $view->with('petaniNotifications', $data['items']);
                $view->with('unreadNotificationCount', $data['unread_count']);
                return;
            }

            $view->with('petaniNotifications', []);
            $view->with('unreadNotificationCount', 0);
        });
    }
}
