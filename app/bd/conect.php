<?php

try {

    $host = getenv('DB_HOST') ?: 'mysql';
    $db   = getenv('DB_NAME') ?: 'sistema_curso';
    $user = getenv('DB_USER') ?: 'user';
    $pass = getenv('DB_PASS') ?: 'Conect54#$';

    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $GLOBALS['pdo'] = $pdo;

} catch (PDOException $e) {

    die("Erro de Conexão: " . $e->getMessage());

}


// Inserir
function Inserir($escolha)
{
    $pdo = $GLOBALS['pdo'];

    $data = new DateTime(
        'now',
        new DateTimeZone('America/Araguaina')
    );

    $sql = $pdo->prepare(
        "INSERT INTO avaliacao VALUES (null, ?, ?)"
    );

    $sql->execute([
        $escolha,
        $data->format('Y-m-d H:i:s')
    ]);
}


// Consultar
function Consultar($opcao)
{
    $pdo = $GLOBALS['pdo'];

    $sql = $pdo->prepare(
        "SELECT COUNT(*) as total
         FROM avaliacao
         WHERE escolha = ?"
    );

    $sql->execute([$opcao]);

    $retorno = $sql->fetch();

    echo $retorno['total'];
}


// Verificar Login
function Verificar($usuario, $senha)
{
    $pdo = $GLOBALS['pdo'];

    $sql = $pdo->prepare(
        "SELECT COUNT(*) as total
         FROM login_usuario
         WHERE usuario = ?
         AND senha = md5(?)"
    );

    $sql->execute([
        $usuario,
        $senha
    ]);

    $consulta = $sql->fetch();

    return $consulta['total'];
}