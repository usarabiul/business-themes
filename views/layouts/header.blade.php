@php
    $g = general();
    $headerMenu = menu('Header Menus');
    $currentUrl = url()->current();
    $contactUrl = pageUrl('Contact Us', 'contact-us', route('index').'#contact');
    // used when no "Header Menus" menu is made in admin (Apps > Menu Setting)
    $defaultMenu = [
        ['Home', route('index')],
        ['Packages', route('content.tours')],
        ['Destinations', route('index').'#destinations'],
        ['About', pageUrl('About Us', 'about-us', route('index').'#about')],
        ['Blog', pageUrl('Latest Blog', 'blog', route('index').'#blog')],
        ['Contact', $contactUrl],
    ];
    // menu tree (max 3 levels): [label, link, newTab, children, isActive]
    $menuTree = function ($items, $level = 1) use (&$menuTree, $currentUrl) {
        return $items->map(function ($item) use ($menuTree, $level, $currentUrl) {
            $link = url($item->menuLink() ?: '#');
            $children = $level < 3 ? $menuTree($item->subMenus, $level + 1) : [];
            $active = $link == $currentUrl || collect($children)->contains(fn($c) => $c[4]);
            return [$item->menuName(), $link, (bool)$item->target, $children, $active];
        })->all();
    };
    $menuItems = $headerMenu && $headerMenu->subMenus->count()
        ? $menuTree($headerMenu->subMenus)
        : array_map(fn($m) => [$m[0], $m[1], false, [], $m[1] == $currentUrl], $defaultMenu);
    $socials = array_filter([
        'facebook' => $g->facebook_link, 'instagram' => $g->instagram_link, 'twitter-x' => $g->twitter_link,
        'linkedin' => $g->linkedin_link, 'youtube' => $g->youtube_link, 'pinterest' => $g->pinterest_link,
    ]);
@endphp

<div class="topbar d-none d-lg-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <ul class="info">
                    <li><i class="bi bi-telephone"></i><a href="tel:{{preg_replace('/[^0-9+]/','',$g->mobile ?: '+8801700000000')}}">{{$g->mobile ?: '+880 1700-000000'}}</a></li>
                    <li><i class="bi bi-envelope"></i><a href="mailto:{{$g->email ?: 'info@example.com'}}">{{$g->email ?: 'info@example.com'}}</a></li>
                    <li><i class="bi bi-clock"></i>Sat - Thu: 9:00 AM - 8:00 PM</li>
                </ul>
            </div>
            <div class="col-lg-4">
                <ul class="social">
                    @forelse($socials as $icon => $link)
                    <li><a href="{{$link}}" target="_blank" rel="noopener" aria-label="{{$icon}}"><i class="bi bi-{{$icon}}"></i></a></li>
                    @empty
                    <li><a href="#" aria-label="facebook"><i class="bi bi-facebook"></i></a></li>
                    <li><a href="#" aria-label="instagram"><i class="bi bi-instagram"></i></a></li>
                    <li><a href="#" aria-label="youtube"><i class="bi bi-youtube"></i></a></li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            {{-- logo: Apps Setting > General (logo) or the theme logo --}}
            <a class="navbar-brand" href="{{route('index')}}">
                @if($g->logo)
                <img src="{{asset($g->logo())}}" alt="{{$g->title}}">
                @else
                <img src="{{asset(assetLink().'/images/logo.svg')}}" alt="{{$g->title}}">
                @endif
            </a>

            <div class="collapse navbar-collapse justify-content-center d-none d-lg-flex">
                <ul class="navbar-nav">
                    @foreach($menuItems as [$label, $link, $newTab, $children, $active])
                    @if($children)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{$active?'active':''}}" href="{{$link}}" @if($newTab) target="_blank" @endif>{{$label}}</a>
                        <ul class="dropdown-menu">
                            @foreach($children as [$subLabel, $subLink, $subNewTab, $subChildren, $subActive])
                            @if($subChildren)
                            <li class="dropdown dropend">
                                <a class="dropdown-item dropdown-toggle {{$subActive?'active':''}}" href="{{$subLink}}" @if($subNewTab) target="_blank" @endif>{{$subLabel}}</a>
                                <ul class="dropdown-menu">
                                    @foreach($subChildren as [$l3Label, $l3Link, $l3NewTab, , $l3Active])
                                    <li><a class="dropdown-item {{$l3Active?'active':''}}" href="{{$l3Link}}" @if($l3NewTab) target="_blank" @endif>{{$l3Label}}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                            @else
                            <li><a class="dropdown-item {{$subActive?'active':''}}" href="{{$subLink}}" @if($subNewTab) target="_blank" @endif>{{$subLabel}}</a></li>
                            @endif
                            @endforeach
                        </ul>
                    </li>
                    @else
                    <li class="nav-item"><a class="nav-link {{$active?'active':''}}" href="{{$link}}" @if($newTab) target="_blank" @endif>{{$label}}</a></li>
                    @endif
                    @endforeach
                </ul>
            </div>

            <div class="header-actions">
                <button type="button" class="icon-btn" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Search"><i class="bi bi-search"></i></button>
                @auth
                <div class="dropdown d-none d-sm-block">
                    <button type="button" class="icon-btn" data-bs-toggle="dropdown" aria-label="Account"><i class="bi bi-person"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted">{{auth()->user()->name}}</span></li>
                        <li><a class="dropdown-item" href="{{auth()->user()->admin ? route('admin.dashboard') : route('user.dashboard')}}"><i class="bi bi-grid-1x2 me-2"></i>Dashboard</a></li>
                        <li>
                            <form action="{{route('logout')}}" method="post">@csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                @if($g->login_status)
                <a href="{{route('login')}}" class="icon-btn d-none d-sm-inline-flex" aria-label="Login"><i class="bi bi-person"></i></a>
                @endif
                @endauth
                <a href="{{$contactUrl}}" class="btn btn-accent d-none d-md-inline-block ms-1">Book Now</a>
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Menu"><i class="bi bi-list"></i></button>
            </div>
        </div>
    </nav>
</header>

{{-- mobile menu --}}
<div class="offcanvas offcanvas-end offcanvas-menu" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="mobileMenuLabel">{{$g->title ?: 'Menu'}}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="nav flex-column mobile-nav">
            @foreach($menuItems as $i => [$label, $link, $newTab, $children, $active])
            @if($children)
            <div class="nav-row">
                <a class="nav-link {{$active?'active':''}}" href="{{$link}}" @if($newTab) target="_blank" @endif>{{$label}}</a>
                <button type="button" class="sub-toggle {{$active?'':'collapsed'}}" data-bs-toggle="collapse" data-bs-target="#mSub{{$i}}" aria-expanded="{{$active?'true':'false'}}" aria-label="Toggle {{$label}}"><i class="bi bi-chevron-down"></i></button>
            </div>
            <div class="collapse sub-links {{$active?'show':''}}" id="mSub{{$i}}">
                @foreach($children as $j => [$subLabel, $subLink, $subNewTab, $subChildren, $subActive])
                @if($subChildren)
                <div class="nav-row">
                    <a class="nav-link {{$subActive?'active':''}}" href="{{$subLink}}" @if($subNewTab) target="_blank" @endif>{{$subLabel}}</a>
                    <button type="button" class="sub-toggle {{$subActive?'':'collapsed'}}" data-bs-toggle="collapse" data-bs-target="#mSub{{$i}}_{{$j}}" aria-expanded="{{$subActive?'true':'false'}}" aria-label="Toggle {{$subLabel}}"><i class="bi bi-chevron-down"></i></button>
                </div>
                <div class="collapse sub-links {{$subActive?'show':''}}" id="mSub{{$i}}_{{$j}}">
                    @foreach($subChildren as [$l3Label, $l3Link, $l3NewTab, , $l3Active])
                    <a class="nav-link {{$l3Active?'active':''}}" href="{{$l3Link}}" @if($l3NewTab) target="_blank" @endif>{{$l3Label}}</a>
                    @endforeach
                </div>
                @else
                <a class="nav-link {{$subActive?'active':''}}" href="{{$subLink}}" @if($subNewTab) target="_blank" @endif>{{$subLabel}}</a>
                @endif
                @endforeach
            </div>
            @else
            <a class="nav-link {{$active?'active':''}}" href="{{$link}}" @if($newTab) target="_blank" @endif>{{$label}}</a>
            @endif
            @endforeach
            @auth
                <a class="nav-link" href="{{auth()->user()->admin ? route('admin.dashboard') : route('user.dashboard')}}">Dashboard</a>
                <form action="{{route('logout')}}" method="post">@csrf
                    <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">Logout</button>
                </form>
            @else
                @if($g->login_status)<a class="nav-link" href="{{route('login')}}">Login</a>@endif
            @endauth
        </nav>
        <a href="{{$contactUrl}}" class="btn btn-accent w-100 mt-4">Book Now</a>
        <div class="mt-4 small">
            <div class="mb-2"><i class="bi bi-telephone text-primary me-2"></i>{{$g->mobile ?: '+880 1700-000000'}}</div>
            <div><i class="bi bi-envelope text-primary me-2"></i>{{$g->email ?: 'info@example.com'}}</div>
        </div>
    </div>
</div>

{{-- search --}}
<div class="modal fade search-modal" id="searchModal" tabindex="-1" aria-label="Search" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="{{route('search')}}" method="get" class="position-relative">
                <input type="search" name="search" class="form-control" placeholder="Search tours, destinations, articles..." required maxlength="100">
                <button type="submit" class="btn btn-accent" aria-label="Search"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>
</div>
