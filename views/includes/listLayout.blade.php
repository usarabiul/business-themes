{{-- list page wrapper: $title, $items (paginator), $slot view name, $cols, $param --}}
@include('theme::includes.banner', ['title' => $title, 'crumbs' => $crumbs ?? []])
<section class="sc-section">
    <div class="container">
        @if(!empty($term) && $term->description)<div class="rich mb-4">{!! $term->description !!}</div>@endif
        @if(!empty($filters)){!! $filters !!}@endif
        <div class="row g-4">
            @forelse($items as $item)
            <div class="{{$cols ?? 'col-lg-4 col-md-6'}}">@include($card, [$param => $item])</div>
            @empty
            <div class="col-12"><div class="sc-empty"><i class="bi bi-inbox"></i><p>Nothing found.</p></div></div>
            @endforelse
        </div>
        @include('frontend.pagination', ['paginator' => $items])
    </div>
</section>
