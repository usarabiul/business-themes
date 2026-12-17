@extends('theme::layouts.app')
@php
    $title = $term->name ?? 'Courses';
    $departments = termList('departments');
@endphp
@include('theme::includes.seo', ['seo' => $term, 'title' => $title])
@section('contents')
@php
    $filters = view('theme::includes.deptFilter', ['departments' => $departments, 'base' => route('content.courses'), 'current' => $term])->render();
@endphp
@include('theme::includes.listLayout', ['card' => 'theme::includes.courseCard', 'param' => 'course', 'crumbs' => $term ? [['Courses', route('content.courses')]] : []])
@endsection
