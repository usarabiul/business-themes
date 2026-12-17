<a href="{{$teacher->link()}}" class="sc-teacher">
    <img src="{{asset($teacher->image())}}" alt="{{$teacher->name}}" loading="lazy">
    <h4>{{$teacher->name}}</h4>
    <span>{{$teacher->meta('designation')}}</span>
    @if($teacher->termsOf(30)->first())<small>{{$teacher->termsOf(30)->first()->name}}</small>@endif
</a>
