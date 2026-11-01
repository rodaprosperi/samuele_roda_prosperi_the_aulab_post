<x-layout>
    <h1 class="text-center">Benvenuto su The Aulab Post</h1>
    @if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success">{{ session('success') }}</div>
    </div>
    @endif
</x-layout>
