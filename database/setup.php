<?php

/**
 * Cria o banco SQLite com um usuário fictício de demonstração.
 * Uso: php database/setup.php
 */

require __DIR__ . '/../vendor/autoload.php';

$arquivo = config('database')['database'];

if (file_exists($arquivo)) {
    fwrite(STDERR, "O banco já existe: {$arquivo}\nApague o arquivo para recriar do zero.\n");
    exit(1);
}

db()->executarScript(file_get_contents(__DIR__ . '/schema.sql'));

db()->query(
    'insert into usuarios (nome, email, senha) values (:nome, :email, :senha)',
    params: [
        'nome' => 'Ana Demo',
        'email' => 'ana@example.com',
        'senha' => password_hash('Lockbox#123', PASSWORD_DEFAULT),
    ]
);

echo "Banco criado em {$arquivo}\nEntre com ana@example.com e a senha Lockbox#123\n";
