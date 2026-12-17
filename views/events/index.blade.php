@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => 'Events'])
@section('contents')
@include('theme::includes.listLayout', ['title' => 'Events', 'card' => 'theme::includes.eventCard', 'param' => 'event'])
@endsection
