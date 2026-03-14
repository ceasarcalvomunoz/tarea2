<!DOCTYPE html>
<html lang="es">
<head>
    <title>Landing</title>
</head>
<body>
    <h2>Datos Registrados</h2>
    @if (session()->has('name'))

        <p><label>Nombre:</label> {{ session('name') }}</p>
        <p><label>Teléfono:</label> {{ session('phone') }}</p>
        <p><label>Dirección:</label> {{ session('address') }}</p>
        <p><label>Email:</label> {{ session('email') }}</p>
        <p><label>Estado Civil:</label> {{ session('maritalstatus') }}</p>
        <br>
        <a href="/">Ir al Formulario</a>

    @else
        <p>No hay datos registrados.</p>
        <a href="/">Ir al Formulario</a>
    @endif

</body>
</html>