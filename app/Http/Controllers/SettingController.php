<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Http\Requests\Menu\{StoreMenuRequest, UpdateMenuRequest};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\{JsonResponse, RedirectResponse};
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};

class SettingController extends Controller 
{
    // Show all menu list
    public function index()
    {
        $menus = Menu::where('parent_id',null)->get();
        // $routeCollection = Route::getRoutes();
        // $menus = [];

        // foreach ($routeCollection as $route) {
        //     $menus[] = (object)[
        //         'name' => $route->getName(),
        //         'uri' => $route->uri(),
        //         'method' => implode(', ', $route->methods()),
        //         'controller' => $route->getActionName(),
        //         'action' => $route->getAction()['uses'] ?? '',
        //         'middleware' => implode(', ', $route->gatherMiddleware()),
        //         'created_at' => now(), // placeholder
        //     ];
        // }

        // dd($menus);
        return view('settings.menu', compact('menus'));

    }

    // Create new menu page view 
    public function create()
    {
        $menus = Menu::select('uri', 'method')->get(); // get existing menu URIs and methods
        $existingRoutes = $menus->pluck('uri')->toArray(); // get all existing URIs in an array

        $routeCollection = Route::getRoutes();
        $uris = [];

        foreach ($routeCollection as $route) {
            $uri = $route->uri();
            $method = implode(', ', $route->methods());

            // Check if the URI already exists in menus
            if (!in_array($uri, $existingRoutes)) {
                $uris[] = (object)[
                    'uri' => $uri,
                    'method' => $method,
                ];
            }
        }

        return view('settings.create', compact('uris'));
    }


    // Save new menu in DB 
    public function store(StoreMenuRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            
            // If menu_type is sub-menu, ensure uri and slug are not null
            if ($validated['menu_type'] === 'sub-menu') {
                $validated['uri'] = $validated['uri'] ?? '#';
                $validated['slug'] = $validated['slug'] ?? '#';
            }

            Menu::create($validated);

            return to_route('settings.menus')
                ->with('success', __('The Menu was created successfully.'));

        } catch (\Throwable $th) {
            return back()
                ->withInput()
                ->with('error', __('Failed to create the menu. Please try again or contact support.'));
        }
    }


   // Edit existing menu page view
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        $menus = Menu::select('uri', 'method')->get();
        $existingRoutes = $menus->pluck('uri')->toArray();

        $routeCollection = Route::getRoutes();
        $uris = [];

        foreach ($routeCollection as $route) {
            $uri = $route->uri();
            $method = implode(', ', $route->methods());

            // Check if the URI already exists or is the same as current menu's URI
            // if (!in_array($uri, $existingRoutes) || $uri == $menu->uri) {
                $uris[] = (object)[
                    'uri' => $uri,
                    'method' => $method,
                ];
            // }
        }

        return view('settings.edit', compact('menu', 'uris'));
    }

    // Update existing menu in DB
    public function update(UpdateMenuRequest $request, $id): RedirectResponse
    {
        $menu = Menu::findOrFail($id);

        $menu->update($request->validated());

        return to_route('settings.menus')->with('success', __('The Menu was updated successfully.'));
    }

    // Delete menu from DB
    public function destroy($id): RedirectResponse
    {
        $menu = Menu::findOrFail($id);

        $menu->delete();

        return to_route('settings.menus')->with('success', __('The Menu was deleted successfully.'));
    }

    // CHnage Visibility of menu 
    public function updateVisibility(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->visibility = $request->visibility == 'yes' ? 'yes' : 'no';
        $menu->save();

        return response()->json(['message' => 'Visibility updated successfully']);
    }

    // Sub Menu List of Parent Menu
    public function subMenu($id)
    {
        try {
            $currentUrl = Menu::find($id);
            $parentMenus = Menu::where('parent_id', $id)->get(); // get existing menu URIs and methods
            $menus = Menu::select('uri', 'method')->get(); // get existing menu URIs and methods
            $existingRoutes = $menus->pluck('uri')->toArray(); // get all existing URIs in an array
            $assignedSubMenuUris = $parentMenus->pluck('uri')->toArray();
            $routeCollection = Route::getRoutes();
            $uris = [];

            foreach ($routeCollection as $route) {
                $uri = $route->uri();
                $method = implode(', ', $route->methods());
                $uris[] = (object)[
                    'uri' => $uri,
                    'method' => $method,
                    'is_assigned' => in_array($uri, $assignedSubMenuUris), // ✅ new property
                    'exists_in_menu' => in_array($uri, $existingRoutes),
                ];
            }

            return view('settings.sub-menu', compact('currentUrl', 'parentMenus','uris'));
        } catch (\Throwable $th) {
            dd($th);
            return back()
                ->withInput()
                ->with('error', __('SOmething went wrong..!'));
        }
    }

    // Save new menu in DB 
    public function storeSubMenu(StoreMenuRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $pMenu = Menu::find($request->parent_id);
            if(!$pMenu){
                return back()
                ->withInput()
                ->with('error', __('Failed to create the menu. Menu Not Found.'));    
            }

            Menu::create($validated);

            return back()
                ->with('success', __('The Menu was created successfully.'));

        } catch (\Throwable $th) {
            return back()
                ->withInput()
                ->with('error', __('Failed to create the menu. Please try again or contact support.'));
        }
    }

    // Update existing menu in DB
    public function updateSubMenu(Request $request, $id): RedirectResponse
    {
        try {
            // ✅ Find menu first
            $menu = Menu::findOrFail($id);

            // ✅ Detect whether it's a sub-menu
            $isSubMenu = $menu->parent_id !== null;

            // ✅ Validate request
            $validated = $request->validate([
                'parent_id'  => 'nullable|integer',
                'name'       => 'required|string|max:255',
                'method'     => 'nullable|string|max:20',
                'icon'       => 'required|string|max:255',
                'uri'        => $isSubMenu ? 'nullable|string|max:255' : 'required|string|max:255',
                'slug'       => $isSubMenu ? 'nullable|string|max:255' : 'required|string|max:255',
                'menu_type'  => 'required|in:main-menu,sub-menu',
                'sort'       => 'required|integer',
                'visibility' => 'required|in:yes,no',
                'status'     => 'nullable|in:0,1',
            ]);

            // ✅ Update record
            $menu->update($validated);

            return back()->with('success', __('The menu was updated successfully.'));

        } catch (\Throwable $th) {
            // Optional: log or inspect $th for debugging
            return back()
                ->withInput()
                ->with('error', __('Failed to update the menu. Please try again or contact support.'));
        }
    }


}
