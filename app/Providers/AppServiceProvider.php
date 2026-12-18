<?php

namespace App\Providers;

use App\Models\IotProblem;
use App\Services\RoleNotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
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
        $roleViews = [
            'petani.layout' => 'petani',
            'penyuluh.layout' => 'penyuluh',
            'admin.layout' => 'admin',
            'admin.dashboard' => 'admin',
        ];

        foreach ($roleViews as $viewName => $expectedRole) {
            View::composer($viewName, function ($view) use ($expectedRole) {
                $user = Auth::user();
                if ($user && $user->role === $expectedRole) {
                    $data = app(RoleNotificationService::class)->getNotificationsFor($user);
                    $view->with('roleNotifications', $data['items']);
                    $view->with('unreadNotificationCount', $data['unread_count']);
                    if ($expectedRole === 'admin') {
                        $pendingProblemsCount = $view->getData()['pendingProblemsCount'] ?? null;
                        if ($pendingProblemsCount === null) {
                            $pendingProblemsCount = Schema::hasTable('iot_problems')
                                ? IotProblem::where('status', 'Menunggu')->count()
                                : 0;
                        }

                        $view->with('pendingProblemsCount', (int) $pendingProblemsCount);
                    }
                    if ($expectedRole === 'petani') {
                        $view->with('petaniNotifications', $data['items']);
                    }

                    return;
                }

                $view->with('roleNotifications', []);
                $view->with('unreadNotificationCount', 0);
                if ($expectedRole === 'petani') {
                    $view->with('petaniNotifications', []);
                }
            });
        }
    }
}
