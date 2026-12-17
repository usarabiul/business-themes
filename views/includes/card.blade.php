{{-- news card. $post, $size: 'big' | 'list' | 'small' (default) --}}
@php
    $size = $size ?? 'small';
    $cat = $post->postCategories->first();
@endphp
@if($size == 'list')
<article class="nw-list">
    <a href="{{$post->link()}}" class="thumb"><img src="{{asset($post->image())}}" alt="{{$post->name}}" loading="lazy">@if($post->meta('video_url'))<i class="bi bi-play-circle-fill play"></i>@endif</a>
    <div>
        <h4><a href="{{$post->link()}}">{{$post->name}}</a></h4>
        <time>{{$post->created_at->diffForHumans()}}</time>
    </div>
</article>
@else
<article class="nw-card {{$size}}">
    <a href="{{$post->link()}}" class="thumb"><img src="{{asset($post->image())}}" alt="{{$post->name}}" loading="lazy">@if($post->meta('video_url'))<i class="bi bi-play-circle-fill play"></i>@endif</a>
    <div class="body">
        @if($cat)<a href="{{route('blogCategory',$cat->slug)}}" class="cat">{{$cat->name}}</a>@endif
        @if($post->meta('subtitle') && $size == 'big')<div class="sub">{{$post->meta('subtitle')}}</div>@endif
        <h3><a href="{{$post->link()}}">{{$post->name}}</a></h3>
        @if($size == 'big')<p>{{\Str::limit(strip_tags((string)($post->short_description ?: $post->description)), 220)}}</p>@endif
        <time><i class="bi bi-clock"></i> {{$post->created_at->diffForHumans()}}</time>
    </div>
</article>
@endif
