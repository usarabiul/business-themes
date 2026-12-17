<article class="sc-event h-100">
    <a href="{{$event->link()}}" class="thumb"><img src="{{asset($event->image())}}" alt="{{$event->name}}" loading="lazy">
        <span class="cal"><b>{{schoolDate($event,'event_date','d')}}</b>{{schoolDate($event,'event_date','M')}}</span></a>
    <div class="body">
        <h3><a href="{{$event->link()}}">{{$event->name}}</a></h3>
        <div class="meta">
            @if($event->meta('event_time'))<span><i class="bi bi-clock"></i> {{\Carbon\Carbon::parse($event->meta('event_time'))->format('h:i A')}}</span>@endif
            @if($event->meta('venue'))<span><i class="bi bi-geo-alt"></i> {{$event->meta('venue')}}</span>@endif
        </div>
    </div>
</article>
