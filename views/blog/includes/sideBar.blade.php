@php
    $sbCategories = \App\Models\Attribute::where('type',6)->where('status','active')->whereNull('parent_id')
        ->withCount(['ctgPosts as posts_count' => fn($q) => $q->whereHas('post', fn($p) => $p->where('status','active'))])
        ->orderBy('name')->get(['id','name','slug']);
    $sbRecent = \App\Models\Post::where('type',1)->where('status','active')->whereDate('created_at','<=',now())
        ->with('imageFile')->latest()->limit(4)->get(['id','name','slug','created_at']);
    $sbTags = \App\Models\Attribute::where('type',7)->where('status','active')->orderBy('name')->limit(20)->get(['id','name','slug']);
    $sbArchives = \App\Models\Post::where('type',1)->where('status','active')->whereDate('created_at','<=',now())
        ->latest()->limit(500)->pluck('created_at')->groupBy(fn($d) => $d->format('Y-m'))->map->count()->take(8);
@endphp
<div class="sidebar-widget">
    <h4>Search</h4>
    <form action="{{route('blogSearch')}}" method="get" class="widget-search">
        <input type="search" name="search" class="form-control" placeholder="Search articles" value="{{request('search')}}" required maxlength="100" aria-label="Search articles">
        <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
    </form>
</div>

@if($sbCategories->count())
<div class="sidebar-widget">
    <h4>Categories</h4>
    <ul class="cat-list">
        @foreach($sbCategories as $cat)
        <li><a href="{{route('blogCategory', $cat->slug ?: 'no-slug')}}" class="{{isset($category) && $category->id==$cat->id ? 'active' : ''}}">{{$cat->name}} <span>{{$cat->posts_count}}</span></a></li>
        @endforeach
    </ul>
</div>
@endif

@if($sbRecent->count())
<div class="sidebar-widget">
    <h4>Recent Posts</h4>
    @foreach($sbRecent as $recent)
    <div class="mini-post">
        <img src="{{$recent->imageFile ? asset($recent->imageFile->file_url) : asset(assetLink().'/images/about-2.jpg')}}" alt="{{$recent->name}}" loading="lazy">
        <div>
            <h6><a href="{{route('blogView', $recent->slug ?: 'no-slug')}}">{{\Str::limit($recent->name, 55)}}</a></h6>
            <small><i class="bi bi-calendar3 me-1"></i>{{$recent->created_at->format('d M Y')}}</small>
        </div>
    </div>
    @endforeach
</div>
@endif

@if($sbArchives->count())
<div class="sidebar-widget">
    <h4>Archives</h4>
    <ul class="cat-list">
        @foreach($sbArchives as $month => $count)
        <li><a href="{{route('blogArchives', $month)}}">{{\Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y')}} <span>{{$count}}</span></a></li>
        @endforeach
    </ul>
</div>
@endif

@if($sbTags->count())
<div class="sidebar-widget">
    <h4>Tags</h4>
    <div class="tag-cloud">
        @foreach($sbTags as $tagItem)
        <a href="{{route('blogTag', $tagItem->slug ?: 'no-slug')}}">{{$tagItem->name}}</a>
        @endforeach
    </div>
</div>
@endif
