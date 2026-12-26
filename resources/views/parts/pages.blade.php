@if($pager->hasPages())
<nav class="pages" aria-label="Страницы">
@foreach($pager->getUrlRange(max(1,$pager->currentPage()-2),min($pager->lastPage(),$pager->currentPage()+2)) as $num=>$url)
    <a @if($num==$pager->currentPage()) aria-current="page" @endif href="{{ $url }}#{{ $anchor }}">{{ $num }}</a>
@endforeach
</nav>
@endif
