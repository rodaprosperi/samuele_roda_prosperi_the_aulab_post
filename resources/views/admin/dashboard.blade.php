<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Dashboard Admin</h2>

        @if(session('success'))
            <div class="alert alert-success text-dark">{{ session('success') }}</div>
        @endif

        <x-requeststable :roleRequests="$adminRequests" role="admin" />
        <x-requeststable :roleRequests="$revisorRequests" role="revisor" />
        <x-requeststable :roleRequests="$writerRequests" role="writer" />
    </div>

    <div class="container mt-5">
        <h2 class="mb-4">Gestione Categorie</h2>
        <x-metainfo-table :items="$tags" type="tag" />
    </div>

    <div class="container my-5">
        <h2>Tutte le categorie</h2>
        <form action="{{ route('admin.category.store') }}" method="POST" class="d-flex gap-2 mb-3">
         @csrf
            <input type="text" name="name" class="form-control" placeholder="Nuova categoria">
            <button type="submit" class="btn btn-success">Inserisci</button>
        </form>
        <x-metainfo-table :items="$categories" type="category" />
    </div>
</x-layout>
