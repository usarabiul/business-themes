{{-- @include('theme::includes.seo', ['seo' => $post, 'title' => 'Page title']) --}}
@section('title')
<title>{{($seo->seo_title ?? null) ?: websiteTitle($title)}}</title>
@endsection
@section('SEO')
<meta name="description" content="{{\Str::limit(strip_tags((string)(($seo->seo_description ?? null) ?: (($seo->short_description ?? null) ?: general()->meta_description))), 300)}}" />
<meta property="og:title" content="{{($seo->seo_title ?? null) ?: websiteTitle($title)}}" />
@if(!empty($seo) && method_exists($seo, 'image'))<meta property="og:image" content="{{asset($seo->image())}}" />@endif
<link rel="canonical" href="{{url()->current()}}">
@endsection
