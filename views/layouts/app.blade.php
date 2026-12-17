{{-- News theme layout: date bar, masthead + header ad, category nav, breaking ticker, footer --}}
@php
    $g = general();
    $navCategories = newsCategories(8);
    $breaking = newsFlag('breaking', 8);
    $headerMenu = menu('Header Menus');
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
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('vendor/bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/bootstrap-icons/bootstrap-icons.min.css')}}">
    <link rel="stylesheet" href="{{asset(assetLink().'/css/style.css')}}">
    @stack('css')
    @if($g->custom_css)<style>{!! $g->custom_css !!}</style>@endif
    {!! $g->script_head !!}
</head>
<body>
    {!! $g->script_body !!}

    <div class="nw-datebar">
        <div class="container d-flex justify-content-between align-items-center">
            <span><i class="bi bi-calendar3"></i> {{now()->format('l, d F Y')}}</span>
            <div class="d-flex gap-3 align-items-center">
                <a href="{{route('news.video')}}"><i class="bi bi-play-btn"></i> Video</a>
                <a href="{{route('blogArchives', now()->format('Y-m'))}}"><i class="bi bi-archive"></i> Archive</a>
                @auth
                @if(auth()->user()->admin)<a href="{{route('admin.dashboard')}}"><i class="bi bi-speedometer2"></i> Newsroom</a>@endif
                @endauth
            </div>
        </div>
    </div>

    <header class="nw-masthead">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a href="{{route('index')}}" class="nw-logo">{{$g->title}}<small>{{$g->subtitle}}</small></a>
            <div class="nw-header-ad d-none d-lg-block">{!! newsAd('header') !!}</div>
        </div>
    </header>

    <nav class="nw-nav">
        <div class="container d-flex align-items-center">
            <button class="nw-burger d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#nwNav" aria-label="Menu"><i class="bi bi-list"></i></button>
            <div class="collapse d-lg-flex flex-grow-1" id="nwNav">
                <a href="{{route('index')}}" class="{{request()->routeIs('index') ? 'active' : ''}}"><i class="bi bi-house-door"></i></a>
                @if($headerMenu && $headerMenu->subMenus->count())
                @foreach($headerMenu->subMenus as $item)<a href="{{$item->menuLink()}}" class="{{url()->current()==$item->menuLink()?'active':''}}">{{$item->menuName()}}</a>@endforeach
                @else
                @foreach($navCategories as $c)<a href="{{route('blogCategory',$c->slug)}}" class="{{request()->is('blog/category/'.$c->slug) ? 'active' : ''}}">{{$c->name}}</a>@endforeach
                <a href="{{route('news.video')}}">Video</a>
                @endif
            </div>
            <form action="{{route('blogSearch')}}" class="nw-search ms-auto"><input type="search" name="search" placeholder="Search news" value="{{request('search')}}" aria-label="Search"><button aria-label="Search"><i class="bi bi-search"></i></button></form>
        </div>
    </nav>

    @if($breaking->count())
    <div class="nw-breaking">
        <div class="container d-flex align-items-center">
            <span class="label">Breaking</span>
            <div class="track"><div class="move">
                @foreach($breaking->concat($breaking) as $b)<a href="{{$b->link()}}">{{$b->name}}</a>@endforeach
            </div></div>
        </div>
    </div>
    @endif

    <main class="py-4">
        @yield('contents')
    </main>

    <footer class="nw-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="{{route('index')}}" class="nw-logo light">{{$g->title}}</a>
                    <p class="mt-3">{{$g->subtitle}}</p>
                    @if($g->address_one)<p class="mb-1"><i class="bi bi-geo-alt"></i> {{$g->address_one}}</p>@endif
                    @if($g->email)<p class="mb-1"><i class="bi bi-envelope"></i> {{$g->email}}</p>@endif
                    @if($g->mobile)<p><i class="bi bi-telephone"></i> {{$g->mobile}}</p>@endif
                </div>
                <div class="col-lg-5">
                    <h5>Sections</h5>
                    <div class="nw-footer-cats">@foreach($navCategories as $c)<a href="{{route('blogCategory',$c->slug)}}">{{$c->name}}</a>@endforeach</div>
                </div>
                <div class="col-lg-3">
                    <h5>About</h5>
                    <ul>
                        @php $footerMenu = menu('Footer Two'); @endphp
                        @if($footerMenu && $footerMenu->subMenus->count())
                        @foreach($footerMenu->subMenus as $item)<li><a href="{{$item->menuLink()}}">{{$item->menuName()}}</a></li>@endforeach
                        @else
                        <li><a href="{{pageUrl('About Us','about-us','#')}}">About Us</a></li>
                        <li><a href="{{pageUrl('Contact Us','contact-us','#')}}">Contact</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="copy">{{$g->copyright_text ?: '© '.date('Y').' '.$g->title}}</div>
        </div>
    </footer>

    <script src="{{asset('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendor/bootstrap/bootstrap.bundle.min.js')}}"></script>
    @stack('js')
</body>
</html>
