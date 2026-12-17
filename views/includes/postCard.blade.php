<article class="sc-card h-100">
    <a href="{{$post->link()}}" class="thumb"><img src="{{asset($post->image())}}" alt="{{$post->name}}" loading="lazy"></a>
    <div class="body">
        <div class="meta mb-2"><span><i class="bi bi-calendar3"></i> {{$post->created_at->format('d M Y')}}</span></div>
        <h3><a href="{{$post->link()}}">{{$post->name}}</a></h3>
        <p>{{\Str::limit(strip_tags((string)($post->short_description ?: $post->description)), 110)}}</p>
    </div>
</article>
