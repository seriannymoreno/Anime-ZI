
<?php

// Incluye el archivo de conexión a la base de datos
include("../php/conex.php");
session_start(); // Inicia la sesión

// Verifica si el formulario de inicio de sesión ha sido enviado
if (isset($_POST["btningresar"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Usa una consulta preparada para evitar inyecciones SQL
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Verifica si se encontró un usuario con el correo electrónico proporcionado
    if ($result->num_rows == 1) {
        $usuario = $result->fetch_assoc();
        $nombre = $usuario['nombre'];
        $rol = $usuario['rol'];
        $stored_password = $usuario['password'];
        $id_usuario = $usuario['id']; 

        // Verifica la contraseña directamente
        if ($password === $stored_password) {
            // Iniciar la sesión y almacenar la información del usuario
            $_SESSION['u_usuario'] = $nombre;
            $_SESSION['u_rol'] = $rol;
            $_SESSION['u_id'] = $id_usuario; // Guarda el ID del usuario en la sesión

            // Redirigir al usuario basado en el rol
            if ($rol == 1) { 
                echo "<script> alert('Bienvenido Administrador: $nombre'); window.location='../paginas_php/perfil.php'</script>";
            } else if ($rol == 2) { 
                echo "<script> alert('Bienvenido Cliente: $nombre'); window.location='../paginas_php/perfil.php'</script>";
            } else {
                echo "<script> alert('Rol desconocido'); window.location='../paginas/registro.html'</script>";
            }
        } else {
            echo "<script> alert('Contraseña incorrecta'); window.location='../paginas/registro.html' </script>";
        }
    } else {
        echo "<script> alert('Usuario no existe'); window.location='../paginas/registro.html' </script>";
    }
}



// Verifica si el formulario de registro ha sido enviado
if (isset($_POST["btnregistrar"])) {
    // Obtiene los datos del formulario de registro
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $password = $_POST["password"];
    $password2 = $_POST["password2"]; // Guardar la segunda contraseña

    // Recupera el valor del rol, con un valor predeterminado de 2 (cliente) si no se encuentra
    $rol = isset($_POST["rol"]) ? $_POST["rol"] : 2;

    // Verifica que las contraseñas coincidan
    if ($password !== $password2) {
        echo "<script>alert('Las contraseñas no coinciden.'); window.location='../paginas/registro.html';</script>";
        exit;
    }

    // Usa una consulta preparada para evitar inyecciones SQL
    $stmt = $conn->prepare("INSERT INTO usuario (nombre, apellido, email, telefono, password, password2, rol) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $nombre, $apellido, $email, $telefono, $password, $password2, $rol); // Almacena ambas contraseñas en texto plano
    
    // Ejecuta la consulta SQL para insertar el nuevo usuario en la base de datos
    if ($stmt->execute()) {
        echo "<script> alert('Usuario registrado con éxito: $nombre'); window.location = '../paginas/registro.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
