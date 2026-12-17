<div class="sc-filter mb-4">
    <a href="{{$base}}" class="{{empty($current) ? 'active' : ''}}">All</a>
    @foreach($departments as $d)
    <a href="{{$base === route('content.courses') ? $d->link() : $base.'?department='.$d->slug}}" class="{{(!empty($current) && $current->id == $d->id) || request('department') == $d->slug ? 'active' : ''}}">{{$d->name}}</a>
    @endforeach
</div>
