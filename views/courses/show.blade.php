@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $item, 'title' => $item->name])
@section('contents')
@include('theme::includes.banner', ['title' => $item->name, 'crumbs' => [['Courses', route('content.courses')]]])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <img src="{{asset($item->image())}}" alt="{{$item->name}}" class="img-fluid rounded-4 mb-4 w-100" style="max-height:420px;object-fit:cover">
                @if($item->short_description)<p class="lead">{{$item->short_description}}</p>@endif
                <div class="rich">{!! $item->description !!}</div>
            </div>
            <aside class="col-lg-4">
                <div class="sc-side">
                    <h4>Course Info</h4>
                    <ul class="sc-facts">
                        @foreach(\App\Support\CustomFields::forPost($type['id']) as $key => $f)
                        @if($item->meta($key))
                        <li><span>{{$f['label']}}</span><b>{{$key == 'fee' ? (general()->currency ?: '৳').number_format($item->meta($key)) : $item->meta($key)}}</b></li>
                        @endif
                        @endforeach
                        @foreach($item->termsOf(30) as $d)<li><span>Department</span><b><a href="{{$d->link()}}">{{$d->name}}</a></b></li>@endforeach
                    </ul>
                    <a href="{{pageUrl('Admission','admission','#')}}" class="btn btn-theme w-100">Apply For This Course</a>
                </div>
            </aside>
        </div>
        @if($related->count())
        <h3 class="sc-title mt-5 mb-4">Related Courses</h3>
        <div class="row g-4">@foreach($related as $course)<div class="col-lg-4 col-md-6">@include('theme::includes.courseCard', ['course' => $course])</div>@endforeach</div>
        @endif
    </div>
</section>
@endsection
