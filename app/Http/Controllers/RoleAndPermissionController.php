<?php

namespace App\Http\Controllers;

use App\Http\Requests\Roles\{StoreRoleRequest, UpdateRoleRequest};
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\RoleMenu;
use App\Models\Menu;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Routing\Controllers\{HasMiddleware, Middleware};
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;


class RoleAndPermissionController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:role & permission view', only: ['index', 'show']),
            new Middleware('permission:role & permission create', only: ['create', 'store']),
            new Middleware('permission:role & permission edit', only: ['edit', 'store']),
            new Middleware('permission:role & permission delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index():  View|JsonResponse
    {
        if (request()->ajax()) {
            $users = Role::query();

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('created_at', fn($row) => $row->created_at->format('d-m-Y'))
                ->addColumn('action', 'roles.include.action')
                ->toJson();
        }

        return view('roles.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = Role::create(['name' => $request->name]);
        $role->givePermissionTo($request->permissions);

        return to_route('roles.index')->with('success', __('The role was created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $role = Role::with('permissions')->findOrFail($id);
        
        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();

        // Convert to lowercase for consistent comparison
        $assignedPermissions = $role->permissions
            ->pluck('name')
            ->map(fn($name) => strtolower($name))
            ->toArray();

        return view('roles.edit', compact('role', 'permissions', 'assignedPermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, string $id): RedirectResponse
    {
        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return to_route('roles.index')->with('success', __('The role was updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $role = Role::withCount('users')->findOrFail($id);

        if ($role->users_count < 1) {
            $role->delete();

            return to_route('roles.index')->with('success', __('The role was deleted successfully.'));
        }

        return to_route('roles.index')->with('error', __('Can`t delete role.'));
    }

    // Get Permission List
    public function getPermission()
    {
        try {
            $permissions = Permission::get();
            return view('permissions.index', compact('permissions'));
        } catch (\Throwable $th) {
            return back()->with('error', 'Server Error...!');
        }
    }
     // ✅ Show create form
    public function createPermission()
    {
        try {
            return view('permissions.create');
        } catch (\Throwable $th) {
            return back()->with('error', 'Server Error...!');
        }
    }

    // ✅ Store new permission
    public function storePermission(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:permissions,name',
            ]);

            Permission::create(['name' => $validated['name']]);

            return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Server Error...!');
        }
    }

    // ✅ Show edit form
    public function editPermission($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            return view('permissions.edit', compact('permission'));
        } catch (\Throwable $th) {
            return back()->with('error', 'Server Error...!');
        }
    }

    // ✅ Update existing permission
    public function updatePermission(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            ]);

            $permission = Permission::findOrFail($id);
            $permission->update(['name' => $validated['name']]);

            return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Server Error...!');
        }
    }

    // ✅ Delete a permission
    public function destroyPermission($id)
    {
        try {
            $permission = Permission::findOrFail($id);
            $permission->delete();

            return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Server Error...!');
        }
    }

     public function roleMenu(int $id): View
    {
        $role = Role::find($id);
        // Get all role menus for this role id
        $roleMenu = RoleMenu::where('role_id', $id)->get();
        $roleMenus = RoleMenu::where('role_id', $id)->pluck('menu_id')->toArray();

        // Get all menus that are NOT already assigned
        $menus = Menu::whereNotIn('id', $roleMenus)->get();
        $roleId = $id;
        // dd($role);
        return view('roles.menu', compact('menus', 'roleMenu', 'roleId', 'role'));
    }

    public function grantAccess(Request $request)
    {
        RoleMenu::create([
            'role_id' => $request->role_id,
            'menu_id' => $request->menu_id,
        ]);

        return response()->json(['success' => true]);
    }

    public function removeAccess(Request $request)
    {
        RoleMenu::where('id', $request->role_menu_id)->delete();

        return response()->json(['success' => true]);
    }

}
