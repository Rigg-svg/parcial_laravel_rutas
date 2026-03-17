<h1>Lista de Productos</h1>

<a href="{{ route('productos.create') }}">Nuevo Producto</a>

<table border="1">
    <thead>
        <tr>
            <th>#</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productos as $producto)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $producto->codigo }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $producto->categoria }}</td>
            <td>{{ $producto->precio }}</td>
            <td>{{ $producto->stock }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No hay productos registrados.</td>
        </tr>
        @endforelse
    </tbody>
</table>