@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page ?? $category ?? null, 'title' => $heading])
@section('contents')
@include('theme::includes.listLayout', ['title' => $heading, 'items' => $posts, 'card' => 'theme::includes.postCard', 'param' => 'post'])
@endsection
