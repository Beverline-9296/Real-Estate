<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        View::composer('layouts.partials.admin-sidebar', function ($view) {
            $unreadMessages = Message::where('receiver_id', auth()->id())
                ->where('is_read', false)
                ->count();
            
            $view->with('unreadMessages', $unreadMessages);
        });
    }
}
