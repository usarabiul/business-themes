<a href="{{$notice->link()}}" class="sc-notice">
    <span class="date"><b>{{schoolDate($notice,'notice_date','d')}}</b>{{schoolDate($notice,'notice_date','M Y')}}</span>
    <span class="text">{{$notice->name}} @if($notice->meta('important'))<span class="badge bg-danger ms-1">Important</span>@endif</span>
    @if($notice->meta('attachment'))<i class="bi bi-file-earmark-pdf file"></i>@endif
</a>
