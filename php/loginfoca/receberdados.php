<?php
// Exibir erros para debug (remova em produção)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuração DB
$host = 'localhost:3306';
$dbname = 'login_db';
$usuario = 'root';
$senha_db = ''; // ajuste conforme seu banco

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se recebeu POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo "Use método POST para enviar os dados.";
        exit;
    }

    $email = $_POST['email'] ?? '';
    $senha_digitada = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha_digitada)) {
        echo "Preencha todos os campos!";
        exit;
    }

    // Busca usuário pelo email
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        echo "Usuário não encontrado.";
        exit;
    }

    // Verifica senha
    if (!password_verify($senha_digitada, $usuario['senha'])) {
        echo "Senha incorreta.";
        exit;
    }

    // Grava o login
    $stmtLog = $pdo->prepare("INSERT INTO logins_realizados (nome_completo, email, senha_digitada) VALUES (?, ?, ?)");
    $stmtLog->execute([
        $usuario['nome_completo'],
        $usuario['email'],
        $senha_digitada
    ]);

    echo "Login registrado com sucesso!";

} catch (PDOException $e) {
    echo "Erro no banco de dados: " . $e->getMessage();
}
?>
