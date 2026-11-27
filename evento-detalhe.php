<?php
require_once 'config/conexao.php';

// 1. Verifica se o ID foi passado na URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: eventos.php");
    exit;
}

$id = (int)$_GET['id'];
$mensagem = '';
$tipoMensagem = '';

// 2. Processa o formulário de inscrição quando enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'inscrever') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $matricula = trim($_POST['matricula'] ?? '');

    if ($nome === '' || $email === '') {
        $mensagem = 'Por favor, preencha seu nome e e-mail para realizar a inscrição.';
        $tipoMensagem = 'erro';
    } else {
        try {
            // Inicia uma transação para garantir que a vaga só diminua se a inscrição for salva
            $pdo->beginTransaction();

            // Verifica as vagas disponíveis bloqueando a linha para evitar duplicidade
            $stmtCheck = $pdo->prepare("SELECT vagas_restantes FROM eventos WHERE id = ? FOR UPDATE");
            $stmtCheck->execute([$id]);
            $vagasAtual = $stmtCheck->fetchColumn();

            if ($vagasAtual > 0) {
                // Verifica se o e-mail já está inscrito neste evento
                $stmtDuplicado = $pdo->prepare("SELECT COUNT(*) FROM inscricoes WHERE evento_id = ? AND email_participante = ?");
                $stmtDuplicado->execute([$id, $email]);

                if ($stmtDuplicado->fetchColumn() > 0) {
                    $pdo->rollBack();
                    $mensagem = 'Este e-mail já está inscrito neste evento.';
                    $tipoMensagem = 'erro';
                } else {
                    // Insere a inscrição
                    $stmtInsere = $pdo->prepare("INSERT INTO inscricoes (evento_id, nome_participante, email_participante, matricula) VALUES (?, ?, ?, ?)");
                    $stmtInsere->execute([$id, $nome, $email, $matricula]);

                    // Captura o ID da inscrição recém-criada antes do commit
                    $inscricaoId = $pdo->lastInsertId();

                    // Diminui 1 vaga restante na tabela de eventos
                    $stmtAtualizaVaga = $pdo->prepare("UPDATE eventos SET vagas_restantes = vagas_restantes - 1 WHERE id = ?");
                    $stmtAtualizaVaga->execute([$id]);

                    $pdo->commit();

                    // Redireciona diretamente para o comprovante de inscrição
                    header("Location: comprovante.php?id=" . $inscricaoId);
                    exit;
                }
            } else {
                $pdo->rollBack();
                $mensagem = 'Desculpe, as vagas para este evento estão esgotadas.';
                $tipoMensagem = 'erro';
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            $mensagem = 'Erro ao processar inscrição. Tente novamente.';
            $tipoMensagem = 'erro';
        }
    }
}

// 3. Busca os dados atualizados do evento
$stmt = $pdo->prepare("SELECT * FROM eventos WHERE id = ?");
$stmt->execute([$id]);
$evento = $stmt->fetch();

if (!$evento) {
    die("Evento não encontrado.");
}

include 'includes/header.php';
?>

<div style="margin-bottom: 15px;">
    <a href="eventos.php" class="btn btn-outline">&larr; Voltar para Eventos</a>
</div>

<!-- Mensagem de feedback caso ocorra algum erro na inscrição -->
<?php if ($mensagem !== ''): ?>
    <div style="padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500;
        background-color: <?= $tipoMensagem === 'sucesso' ? '#dcfce7' : '#fee2e2' ?>;
        color: <?= $tipoMensagem === 'sucesso' ? '#166534' : '#991b1b' ?>;
        border: 1px solid <?= $tipoMensagem === 'sucesso' ? '#86efac' : '#fca5a5' ?>;">
        <?= htmlspecialchars($mensagem) ?>
    </div>
<?php endif; ?>

<article class="detail-box">
    <span class="badge"><?= htmlspecialchars($evento['area']) ?> • <?= htmlspecialchars($evento['universidade']) ?></span>
    <h1><?= htmlspecialchars($evento['titulo']) ?></h1>

    <div class="card-meta" style="font-size: 0.95rem; background: #f8fafc; padding: 15px; border-radius: 6px; margin: 20px 0;">
        <strong>Data e Horário:</strong> <?= date('d/m/Y', strtotime($evento['data_evento'])) ?> às <?= date('H:i', strtotime($evento['horario'])) ?><br>
        <strong>Local:</strong> <?= htmlspecialchars($evento['local_evento']) ?><br>
        <strong>Vagas Disponíveis:</strong> 
        <span style="font-weight: bold; color: <?= $evento['vagas_restantes'] > 0 ? '#16a34a' : '#dc2626' ?>;">
            <?= $evento['vagas_restantes'] ?> de <?= $evento['vagas_totais'] ?> vagas
        </span>
    </div>

    <h3>Sobre o Evento</h3>
    <p style="line-height: 1.6; margin-bottom: 25px;">
        <?= nl2br(htmlspecialchars($evento['descricao'])) ?>
    </p>

    <?php if (!empty($evento['cronograma'])): ?>
        <h3>Cronograma</h3>
        <div style="background: #f8fafc; padding: 15px; border-left: 4px solid #2563eb; margin-bottom: 30px; line-height: 1.8;">
            <?= nl2br(htmlspecialchars($evento['cronograma'])) ?>
        </div>
    <?php endif; ?>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 30px 0;">

    <!-- Formulário de Inscrição -->
    <section id="inscricao">
        <h2>Realizar Inscrição</h2>

        <?php if ($evento['vagas_restantes'] > 0): ?>
            <form method="POST" action="evento-detalhe.php?id=<?= $evento['id'] ?>" style="max-width: 500px; display: flex; flex-direction: column; gap: 15px; margin-top: 15px;">
                <input type="hidden" name="acao" value="inscrever">

                <div class="form-group">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" name="nome" id="nome" required placeholder="Digite seu nome completo">
                </div>

                <div class="form-group">
                    <label for="email">E-mail Institucional ou Pessoal *</label>
                    <input type="email" name="email" id="email" required placeholder="seuemail@exemplo.com">
                </div>

                <div class="form-group">
                    <label for="matricula">Matrícula ou CPF (Opcional)</label>
                    <input type="text" name="matricula" id="matricula" placeholder="Ex: 202601234">
                </div>

                <button type="submit" class="btn">Confirmar Inscrição</button>
            </form>
        <?php else: ?>
            <p style="color: #dc2626; font-weight: bold;">As inscrições para este evento estão encerradas (vagas esgotadas).</p>
        <?php endif; ?>
    </section>
</article>

<?php include 'includes/footer.php'; ?>
