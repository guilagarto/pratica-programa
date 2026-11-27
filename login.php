<?php
session_start();
require_once 'config/conexao.php';

// Se já estiver logado, redireciona direto para o painel
if (isset($_SESSION['usuario_id'])) {
    header("Location: admin/index.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Inicia a sessão do usuário
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];

        header("Location: admin/index.php");
        exit;
    } else {
        $erro = 'E-mail ou senha inválidos.';
    }
}

include 'includes/header.php';
?>

<div class="detail-box" style="max-width: 420px; margin: 20px auto;">
    <h2 style="text-align: center;">Acesso ao Sistema</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 20px;">Entre com seu e-mail e senha</p>

    <?php if ($erro): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 5px; margin-bottom: 15px;">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" name="senha" id="senha" required>
        </div>

        <button type="submit" class="btn">Entrar</button>
    </form>

    <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
        Ainda não tem conta? <a href="cadastro.php" style="color: #2563eb; font-weight: 600;">Criar usuário</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>
