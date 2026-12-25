<div id="sidebar" class="active">
    <script>
        // Start closed on small screens, where the sidebar overlays the page
        if (window.innerWidth < 1200) document.getElementById('sidebar').classList.remove('active');
    </script>
     <style>
        /* Custom logo styling */
        .logo img {
            filter: hue-rotate(120deg) saturate(150%) brightness(90%);
        }
        
        /* Specific logo styling for different pages */
        .sidebar-item.active .logo img,
        .sidebar-item:hover .logo img {
            filter: hue-rotate(180deg) saturate(200%) brightness(100%);
        }
        
        /* Different logo colors for different sections */
        #sidebar .sidebar-header .logo img {
            filter: hue-rotate(0deg) saturate(200%) brightness(100%); /* Original blue */
        }
        
        #sidebar .sidebar-item:nth-child(1) .logo img { /* Dashboard */
            filter: hue-rotate(30deg) saturate(150%) brightness(90%);
        }
        
        #sidebar .sidebar-item:nth-child(2) .logo img { /* Reports */
            filter: hue-rotate(60deg) saturate(120%) brightness(100%);
        }
        
        #sidebar .sidebar-item:nth-child(3) .logo img { /* RBAC */
            filter: hue-rotate(90deg) saturate(180%) brightness(90%);
        }
        
        #sidebar .sidebar-item:nth-child(4) .logo img { /* Generators */
            filter: hue-rotate(150deg) saturate(200%) brightness(80%);
        }
        
        #sidebar .sidebar-item:nth-child(5) .logo img { /* Account */
            filter: hue-rotate(210deg) saturate(150%) brightness(100%);
        }
    </style>
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <img src="{{ asset('assets/img/casht/casht_logo.webp') }}?v={{ filemtime(public_path('assets/img/casht/casht_logo.webp')) }}" alt="CASHT" class="img-fluid">
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                @auth
                    <li class="sidebar-item{{ request()->is('admin') || request()->is('admin/dashboard') ? ' active' : '' }}">
                        <a class="sidebar-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer"></i>
                            <span>{{ __('Dashboard') }}</span>
                        </a>
                    </li>
                @endauth

                @php
                    $user = Auth::user();
                    $iconColors = ['#ff5722', '#4caf50', '#2196f3', '#9c27b0', '#e91e63', '#795548', '#3f51b5', '#009688', '#ff9800'];
                @endphp

                @if ($user && isset($allowedMenus) && $allowedMenus->isNotEmpty())
                    @php
                        // Group menus by parent_id
                        $menusByParent = $allowedMenus->groupBy('parent_id');
                    
                        function renderSidebarMenus($menusByParent, $parentId = null, $iconColors = [], &$colorIndex = 0, $isChild = false)
                        {
                            if (!isset($menusByParent[$parentId])) return;
                    
                            foreach ($menusByParent[$parentId] as $menu) {
                                $hasChildren = isset($menusByParent[$menu->id]);
                                $iconColor = $iconColors[$colorIndex % count($iconColors)];
                                $colorIndex++;
                    
                                $isActive = request()->is(trim($menu->uri, '/')) ? ' active' : '';
                                $childActive = false;
                    
                                if ($hasChildren) {
                                    foreach ($menusByParent[$menu->id] as $child) {
                                        if (request()->is(trim($child->uri, '/'))) {
                                            $childActive = true;
                                            break;
                                        }
                                    }
                                }
                    
                                if ($childActive) $isActive = ' active';
                    
                                //MAIN OR PARENT MENU ITEMS
                                if (!$isChild) {
                                    echo '<li class="sidebar-item' . ($hasChildren ? ' has-sub' : '') . $isActive . '">';
                                    echo '<a href="' . ($hasChildren ? '#' : url($menu->uri)) . '" class="sidebar-link">';
                                    echo '<span class="menu-icon" style="color:' . $iconColor . ';">' . $menu->icon . '</span>';
                                    echo '<span>' . e(__($menu->name)) . '</span>';
                                    echo '</a>';
                    
                                    if ($hasChildren) {
                                        echo '<ul class="submenu">';
                                        renderSidebarMenus($menusByParent, $menu->id, $iconColors, $colorIndex, true);
                                        echo '</ul>';
                                    }
                    
                                    echo '</li>';
                                } 
                                // ðŸŸ¦ CHILD MENU ITEMS (no icon, no .sidebar-link class)
                                else {
                                    echo '<li class="submenu-item' . $isActive . '">';
                                    echo '<a href="' . url($menu->uri) . '">';
                                    echo '<span>' . e(__($menu->name)) . '</span>';
                                    echo '</a>';
                                    echo '</li>';
                                }
                            }
                        }
                    
                        $colorIndex = 0;
                        renderSidebarMenus($menusByParent, null, $iconColors, $colorIndex);
                    @endphp
                @else
                    @foreach (config('generator.sidebars') as $sidebar)
                        @if (isset($sidebar['permissions']))
                            @canany($sidebar['permissions'])
                                <li class="sidebar-title">{{ $sidebar['header'] }}</li>

                                {{-- RBAC Menu --}}
                                @if($sidebar['header'] == 'Setting')
                                    @php 
                                        $setting = [
                                            ['title' => 'Menus', 'icon' => '<i class="bi bi-menu-down"></i>', 'route' => '/settings/menus', 'permission' => 'test view', 'permissions' => [], 'submenus' => []],
                                            ['title' => 'Permissions', 'icon' => '<i class="bi bi-lock"></i>', 'route' => '/settings/permissions', 'permission' => 'test view', 'permissions' => [], 'submenus' => []],
                                            [
                                                'title' => 'Roles & permissions',
                                                'icon' => '<i class="bi bi-person-check-fill"></i>',
                                                'route' => '/roles',
                                                'permission' => 'role & permission view',
                                                'permissions' => [],
                                                'submenus' => []
                                            ]
                                        ];
                                    @endphp
                                    @foreach ($setting as $menu)
                                        @php $permissions = empty($menu['permission']) ? $menu['permissions'] : [$menu['permission']]; @endphp
                                        @canany($permissions)
                                            @can($menu['permission'])
                                                <li class="submenu-item{{ \App\Support\AdminMenu::activeClass($menu['route']) }}" style="list-style:none">
                                                    <a href="{{ url($menu['route'])}}" class="sidebar-link">
                                                        <span class="menu-icon" style="color: {{ $iconColors[$loop->index % count($iconColors)] }}">
                                                            {!! $menu['icon'] !!}
                                                        </span>
                                                        <span>{{ __($menu['title']) }}</span>
                                                    </a>
                                                </li>
                                            @endcan
                                        @endcanany
                                    @endforeach
                                @endif

                                {{-- Normal Menus --}}
                                @foreach ($sidebar['menus'] as $menu)
                                    @php
                                        $permissions = empty($menu['permission']) ? $menu['permissions'] : [$menu['permission']];
                                    @endphp
                                    @canany($permissions)
                                        @if (empty($menu['submenus']))
                                            @can($menu['permission'])
                                                <li class="sidebar-item{{ \App\Support\AdminMenu::activeClass($menu['route']) }}">
                                                    <a href="{{ $menu['route'] === '/sync-records' 
                                                        ? url($menu['route']) 
                                                        : route(str($menu['route'])->remove('/')->singular()->plural() . '.index')}}"
                                                        class="sidebar-link">
                                                        <span class="menu-icon" style="color: {{ $iconColors[$loop->index % count($iconColors)] }}">
                                                            {!! $menu['icon'] !!}
                                                        </span>
                                                        <span>{{ __($menu['title']) }}</span>
                                                    </a>
                                                </li>
                                            @endcan
                                        @else
                                            <li class="sidebar-item has-sub{{ \App\Support\AdminMenu::activeClass(array_column($menu['submenus'], 'route')) }}">
                                                <a href="#" class="sidebar-link">
                                                    <span class="menu-icon" style="color: {{ $iconColors[$loop->index % count($iconColors)] }}">
                                                        {!! $menu['icon'] !!}
                                                    </span>
                                                    <span>{{ __($menu['title']) }}</span>
                                                </a>
                                                <ul class="submenu">
                                                    @canany($menu['permissions'])
                                                        @foreach ($menu['submenus'] as $submenu)
                                                            @can($submenu['permission'])
                                                                <li class="submenu-item{{ \App\Support\AdminMenu::activeClass($submenu['route']) }}">
                                                                    <a href="{{ route(str($submenu['route'])->remove('/')->singular()->plural() . '.index') }}">
                                                                        {{ __($submenu['title']) }}
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                        @endforeach
                                                    @endcanany
                                                </ul>
                                            </li>
                                        @endif
                                    @endcanany
                                @endforeach
                            @endcanany
                        @endif
                    @endforeach
                @endif

                @auth
                    <li class="sidebar-title">Account</li>
                    <li class="sidebar-item{{ \App\Support\AdminMenu::activeClass('/profile') }}">
                        <a class="sidebar-link" href="{{ route('profile') }}">
                            <i class="bi bi-person-badge-fill"></i>
                            <span>{{ __('Password Setting') }}</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('logout') }}"
                            onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="bi bi-door-open-fill"></i>
                            <span>{{ __('Logout') }}</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </li>
                @endauth
            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
