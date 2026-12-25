<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Middleware\RoleHasMenu;

/*
|--------------------------------------------------------------------------
| Frontend Routes (/)
|--------------------------------------------------------------------------
*/

Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index']);

Route::get('/blogs', [App\Http\Controllers\Frontend\HomeController::class, 'all_blogs'])->name('blogs');
Route::get('/blog/{slug}', [App\Http\Controllers\Frontend\HomeController::class, 'single_blog'])->name('blog.show');
Route::get('/events', [App\Http\Controllers\Frontend\EventController::class, 'index'])->name('events.frontend.index');
Route::get('/events/{slug}', [App\Http\Controllers\Frontend\EventController::class, 'show'])->name('events.frontend.show');
Route::get('/contact', [App\Http\Controllers\Frontend\HomeController::class, 'contact'])->name('contact');

Route::get('/admission', [App\Http\Controllers\Frontend\HomeController::class, 'admission']);
Route::get('/employer', [App\Http\Controllers\Frontend\HomeController::class, 'employer']);

Route::get('/partners', [App\Http\Controllers\Frontend\PartnerController::class, 'index'])->name('partners.frontend.index');
Route::get('/partners/{partner}', [App\Http\Controllers\Frontend\PartnerController::class, 'show'])->name('partners.frontend.show');
Route::get('/announcements', [App\Http\Controllers\Frontend\AnnouncementController::class, 'index'])
    ->name('announcements.frontend.index');

Route::view('/process-samples', 'frontend.process_sections_samples');
Route::view('/portals', 'frontend.portals')->name('portals');

Route::get('/page/{slug}', [App\Http\Controllers\Frontend\UniversalPageController::class, 'show'])->name('universal-page.show');
/*
|--------------------------------------------------------------------------
| Utility Routes
|--------------------------------------------------------------------------
*/

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('event:clear');
    return "All Cache was cleared";
});

Route::get('/ss', function () {
    Artisan::call('storage:link');
    return "Done";
});

/*
|--------------------------------------------------------------------------
| Backend / Admin Routes (/admin) — route names unchanged
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'web'])->group(function () {

    Route::get('/', App\Http\Controllers\DashboardController::class);
    Route::get('/dashboard', App\Http\Controllers\DashboardController::class)->name('dashboard');

    Route::middleware([RoleHasMenu::class])->group(function () {

        /**
         * Settings - Menus
         */
        Route::get('/settings/menus', [SettingController::class, 'index'])->name('settings.menus');
        Route::get('/settings/menus/create', [SettingController::class, 'create'])->name('settings.menus.create');
        Route::post('/settings/menus/store', [SettingController::class, 'store'])->name('settings.menus.store');
        Route::get('/settings/menus/{id}/edit', [SettingController::class, 'edit'])->name('settings.menus.edit');
        Route::put('/settings/menus/{id}', [SettingController::class, 'update'])->name('settings.menus.update');
        Route::delete('/settings/menus/{id}', [SettingController::class, 'destroy'])->name('settings.menus.destroy');
        Route::post('/settings/menus/{id}/visibility', [SettingController::class, 'updateVisibility'])->name('settings.menus.visibility');
        Route::get('/settings/menus/{id}/sub-menu', [SettingController::class, 'subMenu'])->name('settings.menus.subMenu');
        Route::post('/settings/sub-menu', [SettingController::class, 'storeSubMenu'])->name('settings.menus.storeSubMenu');
        Route::put('/settings/sub-menu/{id}', [SettingController::class, 'updateSubMenu'])->name('settings.menus.updateSubMenu');

        /**
         * Settings - Permissions
         */
        Route::get('/settings/permissions', [App\Http\Controllers\RoleAndPermissionController::class, 'getPermission'])->name('permissions.index');
        Route::get('/settings/permissions/create', [App\Http\Controllers\RoleAndPermissionController::class, 'createPermission'])->name('permissions.create');
        Route::post('/settings/permissions', [App\Http\Controllers\RoleAndPermissionController::class, 'storePermission'])->name('permissions.store');
        Route::get('/settings/permissions/{id}/edit', [App\Http\Controllers\RoleAndPermissionController::class, 'editPermission'])->name('permissions.edit');
        Route::put('/settings/permissions/{id}', [App\Http\Controllers\RoleAndPermissionController::class, 'updatePermission'])->name('permissions.update');
        Route::delete('/settings/permissions/{id}', [App\Http\Controllers\RoleAndPermissionController::class, 'destroyPermission'])->name('permissions.destroy');

        /**
         * Roles - Menu Access
         */
        Route::get('/roles/{id}/menus', [App\Http\Controllers\RoleAndPermissionController::class, 'roleMenu'])->name('roles.menus');
        Route::post('/roles/grant-access', [App\Http\Controllers\RoleAndPermissionController::class, 'grantAccess'])->name('roles.grantAccess');
        Route::post('/roles/remove-access', [App\Http\Controllers\RoleAndPermissionController::class, 'removeAccess'])->name('roles.removeAccess');

        /**
         * Profile & Users & Roles Resources
         */
        Route::get('/profile', App\Http\Controllers\ProfileController::class)->name('profile');
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::resource('roles', App\Http\Controllers\RoleAndPermissionController::class);

        Route::post('blogs/upload-image', [App\Http\Controllers\BlogController::class, 'uploadImage'])->name('blogs.upload-image');

        Route::resource('blogs', App\Http\Controllers\BlogController::class)->middleware('auth');
        Route::get('/blog/{slug}', [App\Http\Controllers\Frontend\HomeController::class, 'single_blog'])->name('blog.show');
        Route::resource('blog-categories', App\Http\Controllers\BlogCategoryController::class)->middleware('auth');
        Route::resource('event-categories', App\Http\Controllers\EventCategoryController::class)->middleware('auth');
        Route::resource('events', App\Http\Controllers\EventController::class)->middleware('auth');

        Route::resource('galleries', App\Http\Controllers\GalleryController::class)->middleware('auth');
        Route::resource('partners', App\Http\Controllers\PartnerController::class)->middleware('auth');
        Route::resource('announcement-categories', App\Http\Controllers\AnnouncementCategoryController::class)->middleware('auth');
        Route::resource('announcements', App\Http\Controllers\AnnouncementController::class)->middleware('auth');


        Route::post('universal-pages/upload-image', [App\Http\Controllers\UniversalPageController::class, 'uploadImage'])
            ->name('universal-pages.upload-image');
        Route::resource('universal-pages', App\Http\Controllers\UniversalPageController::class)->middleware('auth');

    });
});

/*
|--------------------------------------------------------------------------
| Test Route (Permission Example) — name unchanged
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:test view'])
    ->get('/admin/tests', function () {
        dd('This is a test for permission and sidebar menu.');
    })->name('tests.index');

/*
|--------------------------------------------------------------------------
| Universal Page — keyword URL (must be LAST to avoid catching other routes)
|--------------------------------------------------------------------------
*/
Route::get('/{keyword}/{slug}', [App\Http\Controllers\Frontend\UniversalPageController::class, 'showByKeyword'])->name('universal-page.show-keyword');

