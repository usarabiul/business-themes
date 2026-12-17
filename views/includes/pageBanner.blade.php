{{--
    Page top banner with breadcrumb.
    @include('theme::includes.pageBanner', ['title' => 'Tours', 'image' => $page->bannerFile ? $page->banner() : null, 'crumbs' => [['Blog', url]]])
--}}
<section class="page-banner" style="background-image:url('{{asset(!empty($image) ? $image : assetLink().'/images/page-banner.jpg')}}')">
    <div class="container">
        <h1>{{$title}}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('index')}}"><i class="bi bi-house-door me-1"></i>Home</a></li>
                @foreach($crumbs ?? [] as [$crumbLabel, $crumbUrl])
                <li class="breadcrumb-item"><a href="{{$crumbUrl}}">{{$crumbLabel}}</a></li>
                @endforeach
                <li class="breadcrumb-item active" aria-current="page">{{\Str::limit($title, 50)}}</li>
            </ol>
        </nav>
    </div>
</section>
