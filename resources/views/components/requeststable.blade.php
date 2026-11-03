@props(['roleRequests', 'role'])

<div class="mb-5">
    <h4>Richieste: {{ ucfirst($role) }}</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Azione</th>
            </tr>
        </thead>
        <tbody>
            @forelse($roleRequests as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @switch($role)
                            @case('admin')
                                <a href="{{ route('admin.accept-admin', $user) }}" class="btn btn-success btn-sm">Accetta</a>
                                @break
                            @case('revisor')
                                <a href="{{ route('admin.accept-revisor', $user) }}" class="btn btn-success btn-sm">Accetta</a>
                                @break
                            @case('writer')
                                <a href="{{ route('admin.accept-writer', $user) }}" class="btn btn-success btn-sm">Accetta</a>
                                @break
                        @endswitch
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Nessuna richiesta</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
