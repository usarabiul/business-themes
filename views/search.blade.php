@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => 'Search'])
@section('contents')
@include('theme::includes.banner', ['title' => 'Search'])
<section class="sc-section"><div class="container" style="max-width:900px">
    <form class="sc-search mb-4" action="{{route('search')}}"><input type="search" name="search" class="form-control" value="{{$search}}" placeholder="Search courses, notices, news ..."><button class="btn btn-theme"><i class="bi bi-search"></i></button></form>
    @if($search !== '')
    <p class="fw-semibold">{{$results->total()}} result(s) for "{{$search}}"</p>
    @foreach($results as $item)
    <a href="{{$item->link()}}" class="sc-result"><b>{{$item->name}}</b><small>{{\App\Support\Package::type($item->type)['singular'] ?? ($item->type == 1 ? 'News' : 'Page')}}</small></a>
    @endforeach
    @include('frontend.pagination', ['paginator' => $results])
    @endif
</div></section>
@endsection
