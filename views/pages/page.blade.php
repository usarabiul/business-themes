@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
<div class="container" style="max-width:860px">
    <h1 class="nw-page-title">{{$page->name}}</h1>
    <div class="nw-article"><div class="body">{!! $page->description !!}</div></div>
</div>
@endsection
