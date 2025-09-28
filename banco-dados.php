<?php

$email = $_POST['email'] ?? '';

$senha = $_POST['senha'] ?? '';

$conn = new mysqli('localhost', 'root', '','formulario');

if($conn->connect_error){
    die("Falhou paizão: ".$conn->connect_error);
}

$hashSenha = password_hash($senha, PASSWORD_DEFAULT);

$smtp = $conn->prepare("INSERT INTO login (email, senha) VALUES (?,?)");
$smtp->bind_param("ss", $email, $senha);

if($smtp->execute()){
    echo "Deu certo paizão!";
}else{
    echo "Deu ruim paizão!";
}

$smtp->close();
$conn->close();