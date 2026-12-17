{{-- Blog posts grid + sidebar. Needs: $posts (paginator), optional $intro (text above grid) --}}
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if(!empty($intro))<p class="mb-4 fw-semibold text-dark">{{$intro}}</p>@endif
                <div class="row g-4">
                    @forelse($posts as $post)
                    <div class="col-md-6">
                        @include('theme::includes.blogCard', ['post' => $post])
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-journal-text"></i>
                            <h4>No articles found</h4>
                            <p>Please check back later or try another search.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
                @include('frontend.pagination', ['paginator' => $posts])
            </div>
            <aside class="col-lg-4">
                @include('theme::blog.includes.sideBar')
            </aside>
        </div>
    </div>
</section>
