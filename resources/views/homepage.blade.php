<x-layout>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success text-dark">{{ session('success') }}</div>
        </div>
    @endif

    <div class="container mt-5">
        <h1 class="text-center mb-4">Benvenuto su The Aulab Post</h1>
        <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center;">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
    </div>
</x-layout>
