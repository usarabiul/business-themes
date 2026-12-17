@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => 'Video'])
@section('contents')
<div class="container">
    <h1 class="nw-page-title">Video</h1>
    <div class="row g-3">
        @forelse($posts as $p)
        <div class="col-lg-3 col-md-4 col-6">@include('theme::includes.card', ['post' => $p])</div>
        @empty
        <div class="col-12 nw-box text-center py-5 text-muted">No video yet.</div>
        @endforelse
    </div>
    <div class="mt-4">@include('frontend.pagination', ['paginator' => $posts])</div>
</div>
@endsection
