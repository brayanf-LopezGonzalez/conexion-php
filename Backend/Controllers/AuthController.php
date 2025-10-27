<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['user_name'];
    $contrasena = $_POST['password'];
    
    if ($usuario == "admin" && $contrasena == "12345") {

        header("Location: /Views/home.html");
        exit();

    } else {

        header("Location: /login.html");
        exit();
    }
} else {

    header("Location: /login.html");
    exit();
    
}
?>