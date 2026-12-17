@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => 'Downloads'])
@section('contents')
@php
    $cats = \App\Support\CustomFields::forPost($type['id'])['category']['options'];
@endphp
@include('theme::includes.banner', ['title' => 'Downloads'])
<section class="sc-section">
    <div class="container">
        <div class="sc-filter mb-4">
            <a href="{{route('content.downloads')}}" class="{{request('f.category') ? '' : 'active'}}">All</a>
            @foreach($cats as $k => $label)<a href="{{route('content.downloads', ['f' => ['category' => $k]])}}" class="{{request('f.category') == $k ? 'active' : ''}}">{{$label}}</a>@endforeach
        </div>
        <div class="sc-side p-0">
            <table class="table sc-table mb-0">
                <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Date</th><th></th></tr></thead>
                <tbody>
                @forelse($items as $i => $d)
                <tr>
                    <td>{{$items->firstItem() + $i}}</td>
                    <td><b>{{$d->name}}</b>@if($d->short_description)<br><small class="text-muted">{{$d->short_description}}</small>@endif</td>
                    <td>{{$cats[$d->meta('category')] ?? '-'}}</td>
                    <td class="text-nowrap">{{$d->created_at->format('d M Y')}}</td>
                    <td class="text-end">@if($d->meta('file'))<a href="{{asset($d->meta('file'))}}" target="_blank" class="btn btn-sm btn-theme"><i class="bi bi-download"></i> Download</a>@endif</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted p-4">No file found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @include('frontend.pagination', ['paginator' => $items])
    </div>
</section>
@endsection
