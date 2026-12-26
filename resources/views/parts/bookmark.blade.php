@auth
<form data-toggle="bookmark" action="{{ route('bookmark',$topic) }}" method="post">@csrf
    <button aria-pressed="{{ $topic->saved ? 'true' : 'false' }}" class="subtle save" aria-label="Закладка" title="{{ $topic->saved?'Убрать из закладок':'Добавить в закладки' }}"><x-icon name="bookmark"/></button>
</form>
@else
<a class="subtle save" href="{{ route('login',['topic'=>$topic->id]) }}" title="Войдите, чтобы добавить в закладки" aria-label="Войти для добавления закладки"><x-icon name="bookmark"/></a>
@endauth
