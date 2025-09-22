<?php

// 1. Configuración de la base de datos
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "bdflor"; 

// 2. Crear conexión a la base de datos
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// 3. Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// 4. Obtener datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // 5. Consulta para verificar el usuario y la contraseña
    $sql = "SELECT contrasena FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($contrasena_db);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        if ($contrasena === $contrasena_db) {
            header("Location: potatos.html");
            exit();
        } else {
            echo "<script>alert('Contraseña incorrecta.'); window.location.href='registrar.html';</script>";
        }
    } else {
        echo "<script>alert('El usuario no existe.'); window.location.href='registrar.html';</script>";
    }
    
    $stmt->close();
}

// 6. Cerrar la conexión
$conn->close();

?>