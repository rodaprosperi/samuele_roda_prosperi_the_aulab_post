@props(['articles'])

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Titolo</th>
            <th>Categoria</th>
            <th>Stato</th>
            <th>Data</th>
            <th>Azioni</th>
        </tr>
    </thead>
    <tbody>
        @forelse($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->category?->name ?? 'Nessuna' }}</td>
                <td>
                    @if($article->is_accepted === null)
                        In revisione
                    @elseif($article->is_accepted)
                        Accettato
                    @else
                        Rifiutato
                    @endif
                </td>
                <td>{{ $article->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('article.show', $article) }}" class="btn btn-sm btn-primary">Visualizza</a>
                    <a href="{{ route('article.edit', $article) }}" class="btn btn-sm btn-warning">Modifica</a>
                    <form action="{{ route('article.destroy', $article) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Sei sicuro di voler eliminare questo articolo?')">
                            Elimina
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Nessun articolo</td>
            </tr>
        @endforelse
    </tbody>
</table>
