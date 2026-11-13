<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Tutti gli articoli</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center;">
            @foreach($articles as $article)
            <div style="width: 280px;">
                <div class="card h-100">
                    @if($article->image)
                        <img src="{{ Storage::url($article->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $article->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-subtitle">{{ $article->subtitle }}</p>
                        <p class="card-text">
                            @if($article->category)
                                <small><a href="{{ route('article.by-category', $article->category) }}" class="text-capitalize">
                                    {{ $article->category->name }}
                                </a></small>
                            @else
                                <small class="text-muted fst-italic">Nessuna categoria</small>
                            @endif
                        </p>
                        <p class="card-text small fst-italic text-capitalize">
                            @foreach($article->tags as $tag)
                                #{{ $tag->name }}
                            @endforeach
                        </p>
                        <p class="card-text">
                            <small>Autore: <a href="{{ route('article.by-user', $article->user) }}">{{ $article->user->name }}</a></small>
                        </p>
                        <p class="card-text"><small>{{ $article->created_at->format('d/m/Y') }}</small></p>
                        <a href="{{ route('article.show', $article) }}" class="btn btn-primary">Leggi</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layout>
