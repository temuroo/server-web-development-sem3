@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Страницы новостей">
        @if ($paginator->onFirstPage())
            <span>Назад</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">Назад</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <strong aria-current="page">{{ $page }}</strong>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Далее</a>
        @else
            <span>Далее</span>
        @endif
    </nav>
@endif
