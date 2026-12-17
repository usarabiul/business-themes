<article class="sc-card h-100">
    <a href="{{$course->link()}}" class="thumb"><img src="{{asset($course->image())}}" alt="{{$course->name}}" loading="lazy">
        @if($course->termsOf(30)->first())<span class="tag">{{$course->termsOf(30)->first()->name}}</span>@endif</a>
    <div class="body">
        <h3><a href="{{$course->link()}}">{{$course->name}}</a></h3>
        <p>{{\Str::limit(strip_tags((string)$course->short_description), 95)}}</p>
        <div class="meta">
            @if($course->meta('duration'))<span><i class="bi bi-hourglass-split"></i> {{$course->meta('duration')}}</span>@endif
            @if($course->meta('seats'))<span><i class="bi bi-people"></i> {{$course->meta('seats')}} seats</span>@endif
        </div>
    </div>
</article>
