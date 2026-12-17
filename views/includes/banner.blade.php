{{-- @include('theme::includes.banner', ['title' => 'Courses', 'crumbs' => [['Courses', url]]]) --}}
<section class="sc-banner">
    <div class="container">
        <h1>{{$title}}</h1>
        <nav><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
            @foreach($crumbs ?? [] as [$cl, $cu])<li class="breadcrumb-item"><a href="{{$cu}}">{{$cl}}</a></li>@endforeach
            <li class="breadcrumb-item active">{{\Str::limit($title, 50)}}</li>
        </ol></nav>
    </div>
</section>
