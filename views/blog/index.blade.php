{{-- Blog list. From WelcomeController: $posts, $heading, optional $page / $category / $tag / $author / $date / $search --}}
@extends('theme::layouts.app')
@php
    $seo = $page ?? $category ?? null;
    $blogPage = pageUrl('Latest Blog', 'blog');
@endphp
@section('title')
<title>{{$seo?->seo_title ?: websiteTitle($heading)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{strip_tags((string)($seo?->seo_description ?: general()->meta_description))}}" />
<meta property="og:title" content="{{$seo?->seo_title ?: websiteTitle($heading)}}" />
<link rel="canonical" href="{{url()->current()}}">
@endsection

@section('contents')
@include('theme::includes.pageBanner', ['title' => $heading, 'image' => $seo && $seo->bannerFile ? $seo->banner() : null, 'crumbs' => !isset($page) && $blogPage ? [['Blog', $blogPage]] : []])
@include('theme::blog.includes.listing', ['intro' => isset($search) ? $posts->total().' result(s)' : null])
@endsection
