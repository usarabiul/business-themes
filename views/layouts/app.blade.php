<!DOCTYPE html>
<html lang="{{str_replace('_','-',app()->getLocale())}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <script>document.documentElement.classList.add('js');</script>
    @hasSection('title')
    @yield('title')
    @else
    <title>{{websiteTitle()}}</title>
    @endif
    <link rel="icon" href="{{asset(general()->favicon())}}">
    @yield('SEO')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('vendor/bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/bootstrap-icons/bootstrap-icons.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/swiper/swiper-bundle.min.css')}}">
    <link rel="stylesheet" href="{{asset('vendor/glightbox/glightbox.min.css')}}">
    <link rel="stylesheet" href="{{asset(assetLink().'/css/style.css')}}">

    @stack('css')

    {{-- Apps Setting > General: custom code --}}
    @if(general()->custom_css)<style>{!! general()->custom_css !!}</style>@endif
    {!! general()->script_head !!}
</head>

<body class="@yield('bodyClass')">
    {!! general()->script_body !!}

    @include('theme::layouts.header')

    <main class="main-content">
        @yield('contents')
    </main>

    @include('theme::layouts.footer')

    <a href="#" class="back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>
    @if(general()->whatsapp_link)
    <a href="{{general()->whatsapp_link}}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
    @endif

    <script src="{{asset('vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('vendor/bootstrap/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('vendor/swiper/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('vendor/glightbox/glightbox.min.js')}}"></script>
    <script src="{{asset(assetLink().'/js/main.js')}}"></script>

    @stack('js')

    @if(general()->custom_js)<script>{!! general()->custom_js !!}</script>@endif
</body>
</html>
