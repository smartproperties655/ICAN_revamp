<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;

class ViewComposerServiceProvider extends ServiceProvider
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
         // Dynamic Menus 
        View::composer('*', function ($view) {
            $user = Auth::user();
        
            $allowedMenus = collect();
        
            if ($user) {
                $roleIds = $user->roles->pluck('id');

                $allowedMenus = Menu::where('visibility', 'yes')
                    ->whereIn('id', function ($query) use ($roleIds) {
                        $query->select('menu_id')
                            ->from('role_menus')
                            ->whereIn('role_id', $roleIds);
                    })
                    ->select('id', 'uri', 'name', 'icon', 'parent_id', 'sort')
                    ->orderBy('sort', 'ASC')
                    ->get()
                    ->unique('id'); // <-- ensure unique by id (not uri)
            }
        
            $view->with('allowedMenus', $allowedMenus);
        });
        // Roles
        View::composer(['roles.create', 'roles.edit'], function ($view) {
            return $view->with(
                'permissions',
                Permission::select('id', 'name')->get()
            );
        });

        View::composer(['users.create', 'users.edit'], function ($view) {
            return $view->with(
                'roles',
                Role::select('id', 'name')->get()
            );
        });
  

				View::composer(['events.create', 'events.edit'], function ($view) {
            return $view->with(
                'eventCategories',
                \App\Models\EventCategory::select('id', 'title')->get()
            );
        });

		View::composer(['announcements.create', 'announcements.edit'], function ($view) {
            return $view->with(
                'announcementCategories',
                \App\Models\AnnouncementCategory::select('id', 'title')->get()
            );
        });

	}
}