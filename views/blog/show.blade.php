@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $post, 'title' => $post->name])
@section('contents')
@include('theme::includes.banner', ['title' => $post->name, 'crumbs' => [['News', pageUrl('Latest Blog','blog','#')]]])
<section class="sc-section">
    <div class="container" style="max-width:900px">
        <div class="text-muted mb-3"><i class="bi bi-calendar3"></i> {{$post->created_at->format('d F Y')}} &middot; <i class="bi bi-person"></i> {{$post->user->name ?? 'Admin'}}
            @foreach($post->postCategories as $c) &middot; <a href="{{route('blogCategory',$c->slug)}}">{{$c->name}}</a>@endforeach</div>
        @if($post->imageFile)<img src="{{asset($post->image())}}" class="img-fluid rounded-4 mb-4 w-100" alt="">@endif
        <div class="rich">{!! $post->description !!}</div>
        @if($relatedPosts->count())
        <h3 class="sc-title mt-5 mb-4">More News</h3>
        <div class="row g-4">@foreach($relatedPosts as $p)<div class="col-md-4">@include('theme::includes.postCard', ['post' => $p])</div>@endforeach</div>
        @endif
    </div>
</section>
@endsection
