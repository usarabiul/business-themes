<?php

use App\Models\Post;
use App\Models\Attribute;

// News theme helpers (loaded only when this theme is active)

// active blog posts with what news cards need
function newsPosts(){
  return Post::where('type',1)->where('status','active')->whereDate('created_at','<=',now())
    ->with(['imageFile','metas','postCategories','user:id,name']);
}

// posts with a checkbox meta on (breaking / lead)
function newsFlag($key, $limit = 10){
  return newsPosts()->whereHas('metas', fn($q) => $q->where('name',$key)->where('description','1'))->latest()->limit($limit)->get();
}

function newsMostRead($limit = 6, $days = 30){
  return newsPosts()->where('created_at','>=',now()->subDays($days))->orderByDesc('view')->limit($limit)->get();
}

function newsVideos($limit = 4){
  return newsPosts()->whereHas('metas', fn($q) => $q->where('name','video_url'))->latest()->limit($limit)->get();
}

function newsCategories($limit = 8){
  return Attribute::where('type',6)->where('status','active')->whereNull('parent_id')->orderByDesc('featured')->orderBy('id')->limit($limit)->get();
}

// YouTube id from a link
function newsYoutubeId($url){
  return preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', (string)$url, $m) ? $m[1] : null;
}

// one active ad of a position (Admin: News Desk > Ad Manager)
function newsAd($position){
  static $ads = null;
  if($ads === null){
    $ads = contentQuery('ads')->latest()->get()->filter(function($ad){
      $end = $ad->meta('end_date');
      return !$end || $end >= now()->format('Y-m-d');
    });
  }
  $ad = $ads->filter(fn($a) => $a->meta('position') == $position)->shuffle()->first();
  if(!$ad) return '';
  if($ad->meta('code')) return '<div class="nw-ad">'.$ad->meta('code').'</div>';
  if(!$ad->imageFile) return '';
  $img = '<img src="'.e(asset($ad->image())).'" alt="'.e($ad->name).'">';
  return '<div class="nw-ad">'.($ad->meta('link') ? '<a href="'.e($ad->meta('link')).'" target="_blank" rel="sponsored noopener">'.$img.'</a>' : $img).'<span>Ad</span></div>';
}
