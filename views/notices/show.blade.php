@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $item, 'title' => $item->name])
@section('contents')
@include('theme::includes.banner', ['title' => 'Notice', 'crumbs' => [['Notice Board', route('content.notices')]]])
<section class="sc-section">
    <div class="container" style="max-width:900px">
        <div class="sc-side">
            <span class="text-muted"><i class="bi bi-calendar3"></i> {{schoolDate($item,'notice_date','d F Y')}}</span>
            <h2 class="mt-2 mb-4">{{$item->name}}</h2>
            @if($item->imageFile)<img src="{{asset($item->image())}}" class="img-fluid rounded mb-4" alt="">@endif
            <div class="rich">{!! $item->description !!}</div>
            @if($item->meta('attachment'))
            <div class="sc-attach mt-4">
                <i class="bi bi-file-earmark-pdf"></i>
                <div><b>Attachment</b><small>{{basename($item->meta('attachment'))}}</small></div>
                <a href="{{asset($item->meta('attachment'))}}" target="_blank" class="btn btn-theme ms-auto"><i class="bi bi-download"></i> Download</a>
            </div>
            @endif
        </div>
        <a href="{{route('content.notices')}}" class="btn btn-outline-theme mt-4"><i class="bi bi-arrow-left"></i> All Notices</a>
    </div>
</section>
@endsection
