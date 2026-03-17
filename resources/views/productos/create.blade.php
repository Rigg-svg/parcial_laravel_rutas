<h1>Nuevo Producto</h1>

<form action="{{ route('productos.store') }}" method="POST">
    @csrf

    <label>Código: <input type="text" name="codigo"></label><br>
    <label>Nombre: <input type="text" name="nombre"></label><br>
    <label>Categoría: <input type="text" name="categoria"></label><br>
    <label>Precio: <input type="number" name="precio" step="0.01"></label><br>
    <label>Stock: <input type="number" name="stock"></label><br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('productos.index') }}">Regresar</a>