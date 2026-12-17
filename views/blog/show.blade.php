@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $post, 'title' => $post->name, 'article' => true])
@php
    $cat = $post->postCategories->first();
    $video = newsYoutubeId($post->meta('video_url'));
    $share = urlencode($post->link());
@endphp
@section('contents')
<div class="container">
    <div class="row g-4">
        <article class="col-lg-8 nw-article">
            <nav class="small mb-2"><a href="{{route('index')}}">Home</a>@if($cat) / <a href="{{route('blogCategory',$cat->slug)}}">{{$cat->name}}</a>@endif</nav>
            @if($post->meta('subtitle'))<div class="sub">{{$post->meta('subtitle')}}</div>@endif
            <h1>{{$post->name}}</h1>
            @if($post->short_description)<p class="lead-text">{{$post->short_description}}</p>@endif
            <div class="byline">
                <img src="{{asset($post->user ? $post->user->image() : 'medies/noimage.jpg')}}" alt="">
                <div>
                    <b>@if($post->user)<a href="{{route('blogAuthor',[$post->user->id, \Str::slug($post->user->name) ?: 'author'])}}">{{$post->meta('reporter') ?: $post->user->name}}</a>@else{{$post->meta('reporter') ?: 'Desk Report'}}@endif</b>
                    <span>Published: {{$post->created_at->format('d F Y, h:i A')}} &middot; <i class="bi bi-eye"></i> {{number_format($post->view)}}</span>
                </div>
                <div class="share ms-auto">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{$share}}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://twitter.com/intent/tweet?url={{$share}}" target="_blank" rel="noopener" aria-label="X"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://wa.me/?text={{$share}}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            @if($video)
            <div class="ratio ratio-16x9 mb-3"><iframe src="https://www.youtube.com/embed/{{$video}}" title="{{$post->name}}" allowfullscreen loading="lazy"></iframe></div>
            @elseif($post->imageFile)
            <figure><img src="{{asset($post->image())}}" alt="{{$post->name}}" class="w-100"></figure>
            @endif
            <div class="body">{!! $post->description !!}</div>
            {!! newsAd('article') !!}
            @if($post->Tags->count())
            <div class="tags">@foreach($post->Tags as $t)<a href="{{route('blogTag',$t->slug)}}">#{{$t->name}}</a>@endforeach</div>
            @endif
            @if($relatedPosts->count())
            <h3 class="nw-head mt-4"><span>Related News</span></h3>
            <div class="row g-3">@foreach($relatedPosts as $p)<div class="col-md-4">@include('theme::includes.card', ['post' => $p])</div>@endforeach</div>
            @endif
        </article>
        <div class="col-lg-4">@include('theme::includes.sidebar')</div>
    </div>
</div>
@endsection
