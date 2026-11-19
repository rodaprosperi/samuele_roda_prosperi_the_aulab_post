<x-layout>
    <div class="container mt-5">
        <h2>Modifica Articolo</h2>

        <form action="{{ route('article.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Titolo</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sottotitolo</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $article->subtitle) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Corpo</label>
                <textarea name="body" class="form-control" rows="10" required>{{ old('body', $article->body) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Immagine attuale</label><br>
                @if($article->image)
                    <img src="{{ Storage::url($article->image) }}" style="height: 200px; object-fit: cover;" class="mb-2 d-block">
                @else
                    <p class="text-muted">Nessuna immagine</p>
                @endif
                <label class="form-label">Nuova immagine (opzionale)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Categoria</label>
                <select name="category_id" class="form-select">
                    <option value="">Nessuna categoria</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tags (separati da virgola)</label>
                <input type="text" name="tags" class="form-control"
                    value="{{ old('tags', implode(',', $article->tags->pluck('name')->toArray())) }}">
            </div>

            <button type="submit" class="btn btn-primary">Aggiorna</button>
            <a href="{{ route('writer.dashboard') }}" class="btn btn-secondary ms-2">Annulla</a>
        </form>
    </div>
</x-layout>
