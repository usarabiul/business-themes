{{-- Tours list: /tours, /destination/{slug}, /tour-type/{slug}. From WelcomeController: $type, $items, $term --}}
@extends('theme::layouts.app')
@php
    $listTitle = $term->name ?? $type['label'];
    $listUrl = $term ? $term->link() : route('content.tours');
@endphp
@section('title')
<title>{{$term?->seo_title ?: websiteTitle($listTitle)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{\Str::limit(strip_tags((string)($term?->seo_description ?: ($term?->description ?: general()->meta_description))), 300)}}" />
<meta property="og:title" content="{{$term?->seo_title ?: websiteTitle($listTitle)}}" />
<link rel="canonical" href="{{$listUrl}}">
@endsection

@section('contents')
@include('theme::includes.pageBanner', [
    'title' => $listTitle,
    'image' => $term && $term->bannerFile ? $term->banner() : null,
    'crumbs' => $term ? [['Packages', route('content.tours')]] : [],
])
@if($term && $term->description)
<div class="container pt-5"><div class="rich-content">{!! $term->description !!}</div></div>
@endif
@include('theme::tours.includes.listing', ['services' => $items, 'categories' => termList('destinations'), 'tourTypes' => termList('tour-types'), 'formUrl' => $listUrl, 'category' => $term])
@endsection
