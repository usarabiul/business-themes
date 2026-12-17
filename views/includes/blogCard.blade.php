{{-- Blog post card. Needs: $post (with imageFile, user) --}}
@php
    $bcImage = $post->imageFile ? asset($post->imageFile->file_url) : asset(assetLink().'/images/about-2.jpg');
    $bcUrl = route('blogView', $post->slug ?: 'no-slug');
@endphp
<article class="blog-card">
    <a href="{{$bcUrl}}" class="thumb">
        <img src="{{$bcImage}}" alt="{{$post->name}}" loading="lazy">
        <span class="date"><b>{{$post->created_at->format('d')}}</b><span>{{$post->created_at->format('M')}}</span></span>
    </a>
    <div class="body">
        <div class="meta">
            <span><i class="bi bi-person"></i>{{$post->user->name ?? 'Admin'}}</span>
            <span><i class="bi bi-calendar3"></i>{{$post->created_at->format('d M Y')}}</span>
        </div>
        <h3><a href="{{$bcUrl}}">{{\Str::limit($post->name, 70)}}</a></h3>
        @if($post->short_description)
        <p>{{\Str::limit(strip_tags((string)($post->short_description)), 110)}}</p>
        @endif
        <a href="{{$bcUrl}}" class="read-more">Read More <i class="bi bi-arrow-right"></i></a>
    </div>
</article>
