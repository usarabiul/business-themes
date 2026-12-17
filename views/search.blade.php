@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => 'Search'])
@section('contents')
<div class="container" style="max-width:860px">
    <h1 class="nw-page-title">Search</h1>
    <form action="{{route('search')}}" class="nw-search big mb-4"><input type="search" name="search" value="{{$search}}" placeholder="Search"><button><i class="bi bi-search"></i></button></form>
    @if($search !== '')
    @foreach($results as $p)@include('theme::includes.card', ['post' => $p, 'size' => 'list'])@endforeach
    @include('frontend.pagination', ['paginator' => $results])
    @endif
</div>
@endsection
