<?php 
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use App\Models\RoleMenu;

class RoleHasMenu
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        $currentUri = ltrim($request->route()->uri(), '/'); // normalize URI

        // Get all menu URIs assigned to this user's roles via RoleMenu
        $roleIds = $user->roles->pluck('id'); // assuming User hasMany roles
        // Get assigned menu URIs for user's roles
        $allowedUris = Menu::whereIn('id', function ($query) use ($roleIds) {
                $query->select('menu_id')
                    ->from('role_menus')
                    ->whereIn('role_id', $roleIds);
            })
            ->pluck('uri')
            ->unique();
        if ($allowedUris->isEmpty()) {
            return $next($request);
        }
            
        if ($allowedUris->contains($currentUri)) {
           return $next($request);
        }
        // dd($currentUri);
        return redirect()->back()->with('error', 'You do not have permission to access this Route.');
    }
}
