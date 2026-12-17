{{-- School theme layout: topbar + notice ticker + header menu (Admin: Menus "Header Menus") + footer --}}
@php
    $g = general();
    $headerMenu = menu('Header Menus');
    $menuItems = $headerMenu && $headerMenu->subMenus->count() ? $headerMenu->subMenus : null;
    $defaultMenu = [
        ['Home', route('index')], ['Courses', route('content.courses')], ['Teachers', route('content.teachers')],
        ['Notices', route('content.notices')], ['Events', route('content.events')], ['Downloads', route('content.downloads')],
        ['Admission', pageUrl('Admission', 'admission', '#')], ['Contact', pageUrl('Contact Us', 'contact-us', '#')],
    ];
    $tickerNotices = schoolTicker();
@endphp
<!DOCTYPE html>
<html lang="{{str_replace('_','-',app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{csrf_token()}}">
    @hasSection('title')
    @yield('title')
    @else
    <title>{{websiteTitle()}}</title>
    @endif
    <link rel="icon" href="{{asset($g->favicon())}}">
    @yield('SEO')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('vendor/bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/bootstrap-icons/bootstrap-icons.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/glightbox/glightbox.min.css')}}">
    <link rel="stylesheet" href="{{asset(assetLink().'/css/style.css')}}">
    @stack('css')
    @if($g->custom_css)<style>{!! $g->custom_css !!}</style>@endif
    {!! $g->script_head !!}
</head>
<body>
    {!! $g->script_body !!}

    <div class="sc-topbar">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <div class="d-flex flex-wrap gap-3">
                @if($g->mobile)<span><i class="bi bi-telephone"></i> {{$g->mobile}}</span>@endif
                @if($g->email)<span class="d-none d-md-inline"><i class="bi bi-envelope"></i> {{$g->email}}</span>@endif
                <span class="d-none d-lg-inline"><i class="bi bi-clock"></i> Sat - Thu: 8:00 AM - 4:00 PM</span>
            </div>
            <div class="d-flex gap-3">
                @auth
                <a href="{{auth()->user()->admin ? route('admin.dashboard') : route('user.dashboard')}}"><i class="bi bi-person-circle"></i> My Account</a>
                @else
                <a href="{{route('login')}}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                @if($g->register_status)<a href="{{route('register')}}">Register</a>@endif
                @endauth
            </div>
        </div>
    </div>

    <header class="sc-header">
        <div class="container">
            <nav class="navbar navbar-expand-lg p-0">
                <a href="{{route('index')}}" class="sc-brand">
                    <span class="sc-logo"><i class="bi bi-mortarboard-fill"></i></span>
                    <span><b>{{$g->title}}</b><small>{{\Str::limit($g->subtitle, 46)}}</small></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#scNav" aria-label="Menu"><i class="bi bi-list"></i></button>
                <div class="collapse navbar-collapse" id="scNav">
                    <ul class="navbar-nav ms-auto">
                        @if($menuItems)
                        @foreach($menuItems as $item)
                        @if($item->subMenus->count())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{$item->menuName()}}</a>
                            <ul class="dropdown-menu">
                                @foreach($item->subMenus as $sub)<li><a class="dropdown-item" href="{{$sub->menuLink()}}">{{$sub->menuName()}}</a></li>@endforeach
                            </ul>
                        </li>
                        @else
                        <li class="nav-item"><a class="nav-link {{url()->current()==$item->menuLink()?'active':''}}" href="{{$item->menuLink()}}">{{$item->menuName()}}</a></li>
                        @endif
                        @endforeach
                        @else
                        @foreach($defaultMenu as [$label, $link])
                        <li class="nav-item"><a class="nav-link {{url()->current()==$link?'active':''}}" href="{{$link}}">{{$label}}</a></li>
                        @endforeach
                        @endif
                    </ul>
                    <a href="{{pageUrl('Admission', 'admission', '#')}}" class="btn btn-theme ms-lg-3 my-2 my-lg-0">Apply Now</a>
                </div>
            </nav>
        </div>
    </header>

    @if($tickerNotices->count())
    <div class="sc-ticker">
        <div class="container d-flex align-items-center">
            <span class="label"><i class="bi bi-megaphone-fill"></i> Notice</span>
            <div class="track"><div class="move">
                @foreach($tickerNotices->concat($tickerNotices) as $n)
                <a href="{{$n->link()}}">{{$n->name}}</a>
                @endforeach
            </div></div>
        </div>
    </div>
    @endif

    <main>
        @yield('contents')
    </main>

    <footer class="sc-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="{{route('index')}}" class="sc-brand light mb-3">
                        <span class="sc-logo"><i class="bi bi-mortarboard-fill"></i></span>
                        <span><b>{{$g->title}}</b></span>
                    </a>
                    <p>{{$g->subtitle}}</p>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Academic</h5>
                    <ul>
                        <li><a href="{{route('content.courses')}}">Courses</a></li>
                        <li><a href="{{route('content.teachers')}}">Teachers</a></li>
                        <li><a href="{{route('content.events')}}">Events</a></li>
                        <li><a href="{{route('content.downloads')}}">Downloads</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-6">
                    <h5>Quick Links</h5>
                    <ul>
                        @php $footerMenu = menu("Footer Two"); @endphp
                        @if($footerMenu && $footerMenu->subMenus->count())
                        @foreach($footerMenu->subMenus as $item)<li><a href="{{$item->menuLink()}}">{{$item->menuName()}}</a></li>@endforeach
                        @else
                        <li><a href="{{route('content.notices')}}">Notice Board</a></li>
                        <li><a href="{{pageUrl('About Us','about-us','#')}}">About Us</a></li>
                        <li><a href="{{pageUrl('Contact Us','contact-us','#')}}">Contact</a></li>
                        @endif
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact</h5>
                    <ul class="contact">
                        @if($g->address_one)<li><i class="bi bi-geo-alt"></i> {{$g->address_one}}</li>@endif
                        @if($g->mobile)<li><i class="bi bi-telephone"></i> {{$g->mobile}}</li>@endif
                        @if($g->email)<li><i class="bi bi-envelope"></i> {{$g->email}}</li>@endif
                    </ul>
                </div>
            </div>
            <div class="copy">{{$g->copyright_text ?: '© '.date('Y').' '.$g->title}}</div>
        </div>
    </footer>

    <script src="{{asset('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendor/bootstrap/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('vendor/glightbox/glightbox.min.js')}}"></script>
    <script>if (window.GLightbox) GLightbox({selector: '.glightbox'});</script>
    @stack('js')
</body>
</html>
