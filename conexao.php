<?php

function conectar(): PDO
{
    $host = getenv('MERCADINHO_DB_HOST') ?: '127.0.0.1';
    $porta = getenv('MERCADINHO_DB_PORTA') ?: '3306';
    $usuario = getenv('MERCADINHO_DB_USUARIO') ?: 'root';
    $senha = getenv('MERCADINHO_DB_SENHA') ?: '';

    return new PDO(
        "mysql:host=$host;port=$porta;dbname=mercadinho_e4;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
