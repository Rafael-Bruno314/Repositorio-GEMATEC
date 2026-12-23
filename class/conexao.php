<?php
// Carrega a configuração do banco sem segredos no Git:
// 1) variáveis de ambiente DB_HOST/DB_USER/DB_PASS/DB_NAME, se definidas;
// 2) class/config.local.php (copie de config.example.php), se existir;
// 3) padrões de desenvolvimento local (XAMPP/WAMP).
$configLocal = __DIR__ . '/config.local.php';
$config = file_exists($configLocal) ? require $configLocal : [];

$host = getenv('DB_HOST') ?: ($config['host'] ?? 'localhost');
$usuario = getenv('DB_USER') ?: ($config['usuario'] ?? 'root');
$senha = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($config['senha'] ?? '');
$bd = getenv('DB_NAME') ?: ($config['banco'] ?? 'repositorio_gematec');
$banco = $bd;

$mysqli = new mysqli($host, $usuario, $senha, $bd);
if ($mysqli->connect_errno) {
    echo 'Falha ao conectar: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error;
}
