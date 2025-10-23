<?php
session_start();
$conn = new mysqli("localhost", "root", "", "novela_visual");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"]);
    $contrasena = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);

    // Verificar si el usuario ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Usuario ya existe";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, contrasena) VALUES (?, ?)");
        $stmt->bind_param("ss", $usuario, $contrasena);
        if ($stmt->execute()) {
            $_SESSION["usuario"] = $usuario;
            echo "registro_exitoso";
        } else {
            echo "Error en el registro";
        }
    }

    $stmt->close();
}

$conn->close();
?>