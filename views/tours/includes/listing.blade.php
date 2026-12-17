{{-- Tours list + filter sidebar. Needs: $services (paginator), $categories (destinations), $tourTypes, $formUrl, optional $category (fixed term) --}}
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8 order-lg-2">
                <form action="{{$formUrl}}" method="get" class="listing-bar">
                    @if(request('search'))<input type="hidden" name="search" value="{{request('search')}}">@endif
                    @foreach(['destination','tour-type','min_price','max_price'] as $keep)
                    @if(request($keep) && is_string(request($keep)))<input type="hidden" name="{{$keep}}" value="{{request($keep)}}">@endif
                    @endforeach
                    <p>{{$services->total()}} {{\Str::plural('package', $services->total())}} found</p>
                    <select name="sort" class="form-select js-auto-submit" aria-label="Sort packages">
                        <option value="">Recommended</option>
                        <option value="price_low" @selected(request('sort')=='price_low')>Price: Low to High</option>
                        <option value="price_high" @selected(request('sort')=='price_high')>Price: High to Low</option>
                        <option value="popular" @selected(request('sort')=='popular')>Most Popular</option>
                        <option value="days_low" @selected(request('sort')=='days_low')>Duration: Short to Long</option>
                    </select>
                </form>

                <div class="row g-4">
                    @forelse($services as $service)
                    <div class="col-md-6">
                        @include('theme::includes.tourCard', ['service' => $service])
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-compass"></i>
                            <h4>No packages found</h4>
                            <p>Try another keyword or tour type, or contact us for a custom plan.</p>
                            <a href="{{$formUrl}}" class="btn btn-primary mt-2">Reset Filters</a>
                        </div>
                    </div>
                    @endforelse
                </div>

                @include('frontend.pagination', ['paginator' => $services])
            </div>

            <aside class="col-lg-4 order-lg-1">
                <div class="sidebar-widget">
                    <h4>Search Packages</h4>
                    <form action="{{$formUrl}}" method="get" class="widget-search">
                        <input type="search" name="search" class="form-control" placeholder="Destination or package name" value="{{request('search')}}" maxlength="100" aria-label="Search packages">
                        <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
                    </form>
                </div>

                <div class="sidebar-widget">
                    <h4>Filter</h4>
                    <form action="{{$formUrl}}" method="get" class="tour-filter">
                        @if(request('search'))<input type="hidden" name="search" value="{{request('search')}}">@endif
                        @if($tourTypes->count())
                        <label class="form-label small fw-semibold">Tour Type</label>
                        <select name="tour-type" class="form-select mb-3">
                            <option value="">Any type</option>
                            @foreach($tourTypes as $tt)
                            <option value="{{$tt->slug}}" @selected(request('tour-type')==$tt->slug)>{{$tt->name}}</option>
                            @endforeach
                        </select>
                        @endif
                        <label class="form-label small fw-semibold">Budget ({{general()->currency ?: '৳'}})</label>
                        <div class="d-flex gap-2 mb-3">
                            <input type="number" name="min_price" class="form-control" placeholder="Min" min="0" value="{{request('min_price')}}">
                            <input type="number" name="max_price" class="form-control" placeholder="Max" min="0" value="{{request('max_price')}}">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                    </form>
                </div>

                @if($categories->count())
                <div class="sidebar-widget">
                    <h4>Destinations</h4>
                    <ul class="cat-list">
                        <li><a href="{{route('content.tours')}}" class="{{empty($category) ? 'active' : ''}}">All Packages</a></li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{$cat->link()}}" class="{{!empty($category) && $category->id==$cat->id ? 'active' : ''}}">
                                {{$cat->name}} <span>{{$cat->items_count}}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="sidebar-widget help-widget">
                    <div class="icon"><i class="bi bi-headset"></i></div>
                    <h4>Need Help?</h4>
                    <p>Not sure which package to choose? Call our travel experts.</p>
                    <a href="tel:{{preg_replace('/[^0-9+]/','',general()->mobile ?: '+8801700000000')}}" class="phone">{{general()->mobile ?: '+880 1700-000000'}}</a>
                    <a href="{{pageUrl('Contact Us', 'contact-us', '#')}}" class="btn btn-accent mt-3">Send Inquiry</a>
                </div>
            </aside>
        </div>
    </div>
</section>
