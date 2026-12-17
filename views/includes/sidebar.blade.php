<aside class="nw-side">
    {!! newsAd('sidebar') !!}
    <div class="nw-box">
        <h3 class="nw-head"><span>Most Read</span></h3>
        @foreach(newsMostRead(6) as $i => $p)
        <a href="{{$p->link()}}" class="nw-rank"><b>{{$i + 1}}</b><span>{{$p->name}}</span></a>
        @endforeach
    </div>
    <div class="nw-box">
        <h3 class="nw-head"><span>Latest</span></h3>
        @foreach(newsPosts()->latest()->limit(5)->get() as $p)
        @include('theme::includes.card', ['post' => $p, 'size' => 'list'])
        @endforeach
    </div>
</aside>
