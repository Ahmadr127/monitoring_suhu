<nav class="navbar navbar-vertical fixed-left navbar-expand-lg navbar-light bg-white" id="sidenav-main">
    <div class="container-fluid">
        <!-- Brand -->
        <div class="text-center w-100 d-none d-lg-block">
            <a class="navbar-brand pt-0 pb-0" href="{{ route('dashboard') }}">
                <img src="{{ asset('img/logo azra.png') }}" class="navbar-brand-img" style="max-height: 3rem;" alt="Azra">
            </a>
        </div>
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
            <!-- Collapse header -->
            <div class="navbar-collapse-header d-lg-none">
                <div class="row">
                    <div class="col-6 collapse-brand">
                        <a href="{{ route('dashboard') }}">
                            <img src="{{ asset('img/logo azra.png') }}">
                        </a>
                    </div>
                    <div class="col-6 collapse-close">
                        <button type="button" class="navbar-toggler" data-toggle="collapse"
                            data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>

            @php
                use App\Models\Menu;
                $roleId = auth()->user()->role_id;
                $isSuperAdmin = $roleId == 1;
                
                // Get menus user has access to
                $allowedRoutes = [];
                if (!$isSuperAdmin) {
                    $allowedRoutes = \DB::table('tbl_menus')
                        ->join('tbl_role_menu', 'tbl_menus.id', '=', 'tbl_role_menu.menu_id')
                        ->where('tbl_role_menu.role_id', $roleId)
                        ->pluck('tbl_menus.route')
                        ->filter()
                        ->toArray();
                }

                $hasAccess = function($menu) use ($isSuperAdmin, $allowedRoutes) {
                    if ($isSuperAdmin) return true;
                    if ($menu['route'] === 'dashboard') return true;
                    if ($menu['route'] && in_array($menu['route'], $allowedRoutes)) return true;
                    
                    // If it's a parent, check if any children are allowed
                    if ($menu['type'] === 'parent') {
                        $children = collect(Menu::getSystemMenus())->where('group', $menu['group'])->where('type', 'child');
                        foreach ($children as $child) {
                            if (in_array($child['route'], $allowedRoutes)) return true;
                        }
                    }
                    return false;
                };

                $menus = collect(Menu::getSystemMenus())->groupBy('group');
            @endphp

            @foreach($menus as $groupName => $items)
                @php
                    $groupHasAccess = false;
                    foreach($items as $menu) {
                        if ($hasAccess($menu)) {
                            $groupHasAccess = true;
                            break;
                        }
                    }
                @endphp
                
                @if($groupHasAccess)
                    <!-- Divider & Heading -->
                    @if(!$loop->first) <hr class="my-3"> @endif
                    <h6 class="navbar-heading text-muted">{{ $groupName }}</h6>
                    
                    <ul class="navbar-nav">
                    @foreach($items as $menu)
                        @if($menu['type'] === 'link' && $hasAccess($menu))
                            <li class="nav-item">
                                <a class="nav-link {{ $menu['route'] && request()->routeIs($menu['route'] . '*') ? 'active' : '' }}" href="{{ $menu['route'] ? route($menu['route']) : '#' }}">
                                    <i class="{{ $menu['icon'] }}"></i> {{ $menu['name'] }}
                                </a>
                            </li>
                        @elseif($menu['type'] === 'parent' && $hasAccess($menu))
                            @php
                                $children = $items->where('type', 'child');
                                $collapseId = 'navbar-' . \Str::slug($menu['name']);
                                $isActiveGroup = false;
                                foreach($children as $child) {
                                    if(request()->routeIs($child['route'] . '*')) {
                                        $isActiveGroup = true;
                                        break;
                                    }
                                }
                            @endphp
                            <li class="nav-item">
                                <a class="nav-link {{ $isActiveGroup ? '' : 'collapsed' }}" href="#{{ $collapseId }}" data-toggle="collapse" role="button" aria-expanded="{{ $isActiveGroup ? 'true' : 'false' }}">
                                    <i class="{{ $menu['icon'] }}"></i>
                                    <span class="nav-link-text">{{ $menu['name'] }}</span>
                                </a>
                                <div class="collapse {{ $isActiveGroup ? 'show' : '' }}" id="{{ $collapseId }}">
                                    <ul class="nav nav-sm flex-column">
                                        @foreach($children as $child)
                                            @if($isSuperAdmin || in_array($child['route'], $allowedRoutes))
                                                <li class="nav-item">
                                                    <a href="{{ route($child['route']) }}" class="nav-link {{ request()->routeIs($child['route']) ? 'active font-weight-bold text-primary' : '' }}">
                                                        {{ $child['name'] }}
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endif
                    @endforeach
                </ul>
                @endif
            @endforeach
        </div>
    </div>
</nav>
