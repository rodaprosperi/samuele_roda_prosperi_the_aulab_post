<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Dashboard Admin</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <x-requeststable :roleRequests="$adminRequests" role="admin" />
        <x-requeststable :roleRequests="$revisorRequests" role="revisor" />
        <x-requeststable :roleRequests="$writerRequests" role="writer" />
    </div>
</x-layout>
