@php
    $g = general();
    $footerMenu = menu('Footer Two');
    $footerCategories = termList('tour-types', 6);
    $socials = array_filter([
        'facebook' => $g->facebook_link, 'instagram' => $g->instagram_link, 'twitter-x' => $g->twitter_link,
        'linkedin' => $g->linkedin_link, 'youtube' => $g->youtube_link, 'pinterest' => $g->pinterest_link,
    ]);
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <a href="{{route('index')}}">
                        @if($g->logo)
                        <img src="{{asset($g->logo())}}" alt="{{$g->title}}">
                        @else
                        <img src="{{asset(assetLink().'/images/logo.svg')}}" alt="{{$g->title}}">
                        @endif
                    </a>
                    <p>{{$g->subtitle ?: ($g->meta_description ?: 'We plan memorable tours, holiday packages, visa and ticketing for travellers who want every trip to be easy, safe and unforgettable.')}}</p>
                    <ul class="social-icons mt-4">
                        @forelse($socials as $icon => $link)
                        <li><a href="{{$link}}" target="_blank" rel="noopener" aria-label="{{$icon}}"><i class="bi bi-{{$icon}}"></i></a></li>
                        @empty
                        <li><a href="#" aria-label="facebook"><i class="bi bi-facebook"></i></a></li>
                        <li><a href="#" aria-label="instagram"><i class="bi bi-instagram"></i></a></li>
                        <li><a href="#" aria-label="youtube"><i class="bi bi-youtube"></i></a></li>
                        <li><a href="#" aria-label="linkedin"><i class="bi bi-linkedin"></i></a></li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    @if($footerMenu && $footerMenu->subMenus->count())
                        @foreach($footerMenu->subMenus as $item)
                        <li><a href="{{url($item->menuLink() ?: '#')}}" @if($item->target) target="_blank" @endif><i class="bi bi-chevron-right"></i>{{$item->menuName()}}</a></li>
                        @endforeach
                    @else
                        <li><a href="{{route('index')}}"><i class="bi bi-chevron-right"></i>Home</a></li>
                        <li><a href="{{pageUrl('About Us','about-us','#')}}"><i class="bi bi-chevron-right"></i>About Us</a></li>
                        <li><a href="{{route('content.tours')}}"><i class="bi bi-chevron-right"></i>Tour Packages</a></li>
                        <li><a href="{{pageUrl('Latest Blog','blog','#')}}"><i class="bi bi-chevron-right"></i>Travel Blog</a></li>
                        <li><a href="{{pageUrl('Contact Us','contact-us','#')}}"><i class="bi bi-chevron-right"></i>Contact</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h5>Tour Types</h5>
                <ul class="footer-links">
                    @forelse($footerCategories as $category)
                    <li><a href="{{$category->link()}}"><i class="bi bi-chevron-right"></i>{{$category->name}}</a></li>
                    @empty
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Holiday Packages</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Umrah & Hajj</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Visa Processing</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Air Ticketing</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i>Hotel Booking</a></li>
                    @endforelse
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5>Get In Touch</h5>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt"></i><span>{{$g->address_one ?: 'House 12, Road 5, Dhanmondi, Dhaka 1205, Bangladesh'}}</span></li>
                    <li><i class="bi bi-telephone"></i><a href="tel:{{preg_replace('/[^0-9+]/','',$g->mobile ?: '+8801700000000')}}">{{$g->mobile ?: '+880 1700-000000'}}</a></li>
                    <li><i class="bi bi-envelope"></i><a href="mailto:{{$g->email ?: 'info@example.com'}}">{{$g->email ?: 'info@example.com'}}</a></li>
                </ul>
                <p class="mb-0 mt-2">Get travel deals & new tours in your inbox.</p>
                <form action="{{route('subscribe')}}" method="post" class="newsletter-form">
                    @csrf
                    <input type="email" name="email" class="form-control" placeholder="Your email address" required maxlength="100" aria-label="Email">
                    <button type="submit" aria-label="Subscribe"><i class="bi bi-send"></i></button>
                </form>
                <div class="newsletter-msg"></div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    @if($g->copyright_text)
                    {!! $g->copyright_text !!}
                    @else
                    &copy; {{date('Y')}} {{$g->title ?: 'Travel'}}. All rights reserved.
                    @endif
                </div>
                <div class="col-md-6">
                    <ul class="links">
                        @if($privacy = pageUrl('Privacy Policy','privacy-policy'))<li><a href="{{$privacy}}">Privacy Policy</a></li>@endif
                        @if($terms = pageUrl(null,'terms-conditions'))<li><a href="{{$terms}}">Terms & Conditions</a></li>@endif
                        <li><a href="{{pageUrl('Contact Us','contact-us','#')}}">Support</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
