<x-layout>
    <div class="container mt-5">
        @if($article->image)
            <img src="{{ Storage::url($article->image) }}" class="img-fluid mb-4" alt="{{ $article->title }}">
        @endif
        <h1>{{ $article->title }}</h1>
        <h4 class="text-muted">{{ $article->subtitle }}</h4>
        <p>
            Categoria: <a href="{{ route('article.by-category', $article->category) }}">{{ $article->category->name }}</a>
            &nbsp;|&nbsp;
            Autore: <a href="{{ route('article.by-user', $article->user) }}">{{ $article->user->name }}</a>
            &nbsp;|&nbsp;
            {{ $article->created_at->format('d/m/Y') }}
        </p>
        <hr>
        <p>{{ $article->body }}</p>
        @auth
    @if(Auth::user()->is_revisor)
        <div class="mt-4">
            <a href="{{ route('revisor.accept', $article) }}" class="btn btn-success">Accetta</a>
            <a href="{{ route('revisor.reject', $article) }}" class="btn btn-danger">Rifiuta</a>
        </div>
    @endif
@endauth
    </div>
</x-layout>
