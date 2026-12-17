@extends('theme::layouts.app')
@php
    $title = $term->name ?? 'Our Teachers';
@endphp
@include('theme::includes.seo', ['seo' => $term, 'title' => $title])
@section('contents')
@php
    $filters = view('theme::includes.deptFilter', ['departments' => termList('departments'), 'base' => route('content.teachers'), 'current' => $term])->render();
@endphp
@include('theme::includes.listLayout', ['card' => 'theme::includes.teacherCard', 'param' => 'teacher', 'cols' => 'col-lg-3 col-md-4 col-6'])
@endsection
