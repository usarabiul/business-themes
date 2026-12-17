@extends('theme::layouts.app')
@section('title')
<title>{{$post->seo_title ?: websiteTitle($post->name)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{\Str::limit(strip_tags((string)($post->seo_description ?: ($post->short_description ?: general()->meta_description))), 300)}}" />
<meta name="keywords" content="{{$post->seo_keyword ?: general()->meta_keyword}}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{$post->seo_title ?: websiteTitle($post->name)}}" />
<meta property="og:image" content="{{asset($post->image())}}" />
<meta property="og:url" content="{{route('blogView', $post->slug)}}" />
<link rel="canonical" href="{{route('blogView', $post->slug)}}">
@endsection

@section('contents')
@php
    $blogPage = pageUrl('Latest Blog', 'blog');
    $postUrl = route('blogView', $post->slug);
@endphp
@include('theme::includes.pageBanner', ['title' => $post->name, 'image' => $post->bannerFile ? $post->banner() : null, 'crumbs' => $blogPage ? [['Blog', $blogPage]] : []])

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <article>
                    @if($post->imageFile)
                    <img src="{{asset($post->imageFile->file_url)}}" alt="{{$post->name}}" class="post-hero-img">
                    @endif
                    <div class="post-meta">
                        <span><i class="bi bi-person"></i>@if($post->user)<a href="{{route('blogAuthor', [$post->user->id, \Str::slug($post->user->name) ?: 'author'])}}">{{$post->user->name}}</a>@else Admin @endif</span>
                        <span><i class="bi bi-calendar3"></i>{{$post->created_at->format('d M Y')}}</span>
                        @foreach($post->postCategories as $cat)
                        <span><i class="bi bi-folder2"></i><a href="{{route('blogCategory', $cat->slug ?: 'no-slug')}}">{{$cat->name}}</a></span>
                        @endforeach
                        <span><i class="bi bi-chat-dots"></i>{{$comments->total()}} {{\Str::plural('Comment', $comments->total())}}</span>
                    </div>
                    <h2 class="mb-4">{{$post->name}}</h2>
                    <div class="rich-content">{!! $post->description !!}</div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-top border-bottom py-3 my-5">
                        <div class="tag-cloud">
                            @foreach($post->Tags as $tagItem)
                            <a href="{{route('blogTag', $tagItem->slug ?: 'no-slug')}}">#{{$tagItem->name}}</a>
                            @endforeach
                        </div>
                        <div class="share-links">
                            <span class="fw-semibold me-1">Share:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode($postUrl)}}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{urlencode($postUrl)}}&text={{urlencode($post->name)}}" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{urlencode($postUrl)}}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="https://wa.me/?text={{urlencode($post->name.' '.$postUrl)}}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>
                </article>

                {{-- comments (Admin: Posts > Comments, shown after approve) --}}
                <div id="comments">
                    @if($comments->total())
                    <h4 class="mb-2">{{$comments->total()}} {{\Str::plural('Comment', $comments->total())}}</h4>
                    @foreach($comments as $comment)
                    <div class="comment-item">
                        <span class="avatar">{{mb_substr($comment->name ?: 'G', 0, 1)}}</span>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <h6 class="mb-0">{{$comment->name ?: 'Guest'}}</h6>
                                <small class="text-muted">{{$comment->created_at->format('d M Y')}}</small>
                            </div>
                            <div class="mt-1">{!! nl2br(e(strip_tags((string)($comment->description)))) !!}</div>
                            @foreach($comment->replays as $reply)
                            <div class="review-item ps-3 border-start border-3 mt-3 py-2 border-bottom-0">
                                <span class="avatar" style="width:40px;height:40px;font-size:15px;">{{mb_substr($reply->name ?: 'A', 0, 1)}}</span>
                                <div><h6 class="mb-1">{{$reply->name ?: general()->title}}</h6><div>{!! nl2br(e(strip_tags((string)($reply->description)))) !!}</div></div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    @include('frontend.pagination', ['paginator' => $comments])
                    @endif

                    <div class="comment-form-box mt-5">
                        <h4 class="mb-1">Leave a Comment</h4>
                        <p class="text-muted small mb-4">Your email will not be published. Comments are shown after approval.</p>
                        @include('frontend.alerts')
                        <form action="{{route('blogComments', $post->slug)}}#comments" method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Your Name *" value="{{old('name', auth()->user()->name ?? '')}}" required maxlength="191" aria-label="Your name"></div>
                                <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Your Email *" value="{{old('email', auth()->user()->email ?? '')}}" required maxlength="191" aria-label="Your email"></div>
                                <div class="col-12"><input type="url" name="website" class="form-control" placeholder="Website (optional)" value="{{old('website')}}" maxlength="191" aria-label="Website"></div>
                                <div class="col-12"><textarea name="comment" rows="5" class="form-control" placeholder="Write your comment *" required maxlength="5000" aria-label="Comment">{{old('comment')}}</textarea></div>
                                <div class="col-12"><button type="submit" class="btn btn-primary">Post Comment <i class="bi bi-send ms-1"></i></button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <aside class="col-lg-4">
                @include('theme::blog.includes.sideBar')
            </aside>
        </div>

        @if($relatedPosts->count())
        <div class="mt-5 pt-4">
            <div class="section-head"><span class="tag">Keep reading</span><h2>Related Articles</h2></div>
            <div class="row g-4">
                @foreach($relatedPosts as $related)
                <div class="col-lg-4 col-md-6">@include('theme::includes.blogCard', ['post' => $related])</div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
