<x-layout>
    <div class="container mt-5">
        <h2 class="mb-4">Lavora con noi</h2>

        @if(session('success'))
            <div class="alert alert-success text-dark">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('careers.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Ruolo richiesto</label>
                <select name="role" class="form-select">
                    <option value="writer">Writer</option>
                    <option value="revisor">Revisor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">La tua email</label>
                <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Messaggio di presentazione</label>
                <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Invia candidatura</button>
        </form>
    </div>
</x-layout>
