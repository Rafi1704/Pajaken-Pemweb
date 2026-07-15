<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Notification;
use Illuminate\Support\Facades\URL;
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
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['layouts.app', 'notification.index'], function ($view) {
            if ($user = request()->user()) {
                $notifications = Notification::where('user_id', $user->id)
                    ->orderByDesc('created_at')
                    ->limit(5)
                    ->get();

                $unreadNotificationsCount = Notification::where('user_id', $user->id)
                    ->whereNull('read_at')
                    ->count();

                $view->with(compact('notifications', 'unreadNotificationsCount'));
            }
        });
    }
}
