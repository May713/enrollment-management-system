
<style>
    .report-detail-card-header{
        background-color: #4fbcb6;
        font-size: 18px;
        font-weight: 700;
    }
</style>
<div id="{{ $id }}" class="card {{ $class }}">
    @if( !empty($title) )
        <div class="card-header report-detail-card-header">
            <strong class="card-title">{!! $title !!}</strong>
        </div>
    @endif
    <div class="card-body">
        {{$slot}}
    </div>
</div>
