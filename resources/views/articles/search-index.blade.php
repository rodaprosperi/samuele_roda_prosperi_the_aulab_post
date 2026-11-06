@extends('components.layout')

@section('content')
<div class="container mt-4">
    <h2>Risultati per: <em>"{{ $query }}"</em></h2>

    @if($articles->isEmpty())
        <p class="mt-3">Nessun articolo trovato.</p>
    @else
        <div class="row mt-3">
            @foreach($articles as $article)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 class="card-img-top" alt="{{ $article->title }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $article->subtitle }}</h6>
                            <a href="{{ route('article.show', $article) }}"
                               class="btn btn-primary btn-sm mt-2">Leggi</a>
                        </div>
                        <div class="card-footer text-muted small">
                            {{ $article->category->name }} &bull;
                            {{ $article->user->name }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
