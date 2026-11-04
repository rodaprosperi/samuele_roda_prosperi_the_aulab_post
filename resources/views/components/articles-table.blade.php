@props(['articles', 'title'])

<h4>{{ $title }}</h4>
<table class="table table-bordered table-striped mb-5">
    <thead>
        <tr>
            <th>Titolo</th>
            <th>Categoria</th>
            <th>Autore</th>
            <th>Data</th>
            <th>Azione</th>
        </tr>
    </thead>
    <tbody>
        @foreach($articles as $article)
        <tr>
            <td>{{ $article->title }}</td>
            <td>{{ $article->category->name }}</td>
            <td>{{ $article->user->name }}</td>
            <td>{{ $article->created_at->format('d/m/Y') }}</td>
            <td>
                @if($article->is_accepted === null)
                    <a href="{{ route('article.show', $article) }}" class="btn btn-sm btn-primary">Leggi</a>
                @else
                    <form action="{{ route('revisor.reset', $article) }}" method="GET">
                        <button class="btn btn-sm btn-secondary">Rimetti in revisione</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
