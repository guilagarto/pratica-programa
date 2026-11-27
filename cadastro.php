<?php
session_start();
require_once 'config/conexao.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    if ($nome === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif ($senha !== $confirmarSenha) {
        $erro = 'As senhas digitadas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        // Verifica se o e-mail já existe
        $stmtCheck = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmtCheck->execute([$email]);

        if ($stmtCheck->fetch()) {
            $erro = 'Este e-mail já está cadastrado no sistema.';
        } else {
            // Criptografa a senha antes de salvar
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $senhaHash]);

            $sucesso = 'Conta criada com sucesso! Você já pode fazer login.';
        }
    }
}

include 'includes/header.php';
?>

<div class="detail-box" style="max-width: 450px; margin: 20px auto;">
    <h2 style="text-align: center;">Criar Conta</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 20px;">Cadastre-se para gerenciar eventos e notícias</p>

    <?php if ($erro): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 5px; margin-bottom: 15px;">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 5px; margin-bottom: 15px;">
            <?= htmlspecialchars($sucesso) ?> <br><br>
            <a href="login.php" class="btn" style="width: 100%;">Ir para o Login</a>
        </div>
    <?php else: ?>
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <div class="form-group">
                <label for="nome">Nome Completo *</label>
                <input type="text" name="nome" id="nome" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha (mínimo 6 caracteres) *</label>
                <input type="password" name="senha" id="senha" required>
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar Senha *</label>
                <input type="password" name="confirmar_senha" id="confirmar_senha" required>
            </div>

            <button type="submit" class="btn">Cadastrar Usuário</button>
        </form>
    <?php endif; ?>

    <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
        Já possui uma conta? <a href="login.php" style="color: #2563eb; font-weight: 600;">Entrar aqui</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>
