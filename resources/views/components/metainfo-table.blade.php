@props(['items', 'type'])

<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Articoli collegati</th>
            <th scope="col">Aggiorna</th>
            <th scope="col">Elimina</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
            <tr>
                <th scope="row">{{ $item->id }}</th>
                <td>{{ $item->name }}</td>
                <td>{{ count($item->articles) }}</td>
                <td>
                    <form action="{{ route('admin.' . $type . '.update', $item) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" class="form-control" value="{{ $item->name }}">
                        <button type="submit" class="btn btn-secondary">Aggiorna</button>
                    </form>
                </td>
                <td>
                    <form action="{{ route('admin.' . $type . '.destroy', $item) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Elimina</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
