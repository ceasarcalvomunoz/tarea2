<!DOCTYPE html>
<html lang="es">
<head>
    <title>Formulario</title>
</head>
<body>
    <h2>Formulario de Registro</h2>
    
    <form method="POST" action="/">
        @csrf <!--  genera un token de seguridad para evitar el 419-->
        
        <label>Nombre</label>
        <input type="text" name="name" required><br><br>

        <label>Teléfono</label>
        <input type="tel" name="phone" required><br><br>

        <label>Dirección</label>
        <input type="text" name="address" required><br><br>

        <label>Email</label>
        <input type="email" name="email" required><br><br>

        <label>Estado Civil</label>
        <input type="text" name="maritalstatus" required><br><br>

        <button type="submit">Enviar</button>

    </form>
</body>
</html>