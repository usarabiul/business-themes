<?php

// School theme helpers (loaded only when this theme is active)

// important notices for the top ticker (Notice > "Show in top ticker")
function schoolTicker($limit = 8){
  return contentQuery('notices')->whereHas('metas', fn($q) => $q->where('name','important')->where('description','1'))->latest()->limit($limit)->get();
}

// date field shown nicely: schoolDate($notice, 'notice_date', 'd M Y')
function schoolDate($post, $key, $format = 'd M Y'){
  $value = $post->meta($key);
  try { return $value ? \Carbon\Carbon::parse($value)->format($format) : $post->created_at->format($format); }
  catch (\Throwable $e) { return $value; }
}
