<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\RoleHelper;
use Illuminate\Support\Facades\View;

class RoleViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
        View::composer('*', function ($view) {
            $roleName = RoleHelper::getRoleName();
            $permissions = RoleHelper::getPermissions();
            $view->with([
                'userRoleName'=> $roleName,
                'userPermissions'=>$permissions
            ]);
        });

    }
}
