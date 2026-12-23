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

// Compatibilidade: este arquivo usava as funções mysql_* removidas no
// PHP 7+. Agora usa mysqli e expõe a conexão em $conn, como antes.
$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_errno) {
    die('Falha ao conectar ao banco de dados.');
}
