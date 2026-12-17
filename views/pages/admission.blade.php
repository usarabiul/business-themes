@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
@include('theme::includes.banner', ['title' => $page->name])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="rich">{!! $page->description !!}</div>
                <div class="sc-side mt-4">
                    <h4>How to apply</h4>
                    <ol class="sc-steps">
                        <li>Fill the online form with student and guardian info.</li>
                        <li>Our office calls you within 2 working days.</li>
                        <li>Visit campus with documents for the admission test / interview.</li>
                        <li>Pay the admission fee and collect the student ID.</li>
                    </ol>
                    @guest
                    <p class="small text-muted mb-0"><a href="{{route('login')}}">Login</a> before applying to follow your application from <b>My Admission</b>.</p>
                    @endguest
                </div>
            </div>
            <div class="col-lg-7">
                <div class="sc-side">
                    @include('frontend.inquiryForm', ['formType' => 2, 'title' => 'Online Admission Form', 'button' => 'Submit Application'])
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
