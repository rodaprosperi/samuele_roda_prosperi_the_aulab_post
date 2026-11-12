<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Crea un nuovo articolo</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('article.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Titolo</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Sottotitolo</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}">
                @error('subtitle') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Immagine</label>
                <input type="file" name="image" class="form-control">
                @error('image') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Categoria</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Testo</label>
                <textarea name="body" class="form-control" rows="6">{{ old('body') }}</textarea>
                @error('body') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label for="tags" class="form-label">Tags</label>
                 <input type="text" class="form-control" id="tags" name="tags" placeholder="Separati da virgola: sport, tech, arte">
            </div>
            <button type="submit" class="btn btn-primary">Pubblica</button>
        </form>
    </div>
</x-layout>
