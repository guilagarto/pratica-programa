<?php
require_once 'config/conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: eventos.php");
    exit;
}

$inscricaoId = (int)$_GET['id'];

// Busca os dados da inscrição cruzando com os dados do evento (INNER JOIN)
$sql = "SELECT i.*, e.titulo AS evento_titulo, e.universidade, e.data_evento, e.horario, e.local_evento 
        FROM inscricoes i 
        INNER JOIN eventos e ON i.evento_id = e.id 
        WHERE i.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$inscricaoId]);
$dados = $stmt->fetch();

if (!$dados) {
    die("Comprovante não encontrado.");
}

// Gera um código único de validação visual
$codigoAutenticacao = strtoupper(substr(md5($dados['id'] . $dados['email_participante']), 0, 10));

include 'includes/header.php';
?>

<style>
    @media print {
        .navbar, .footer, .no-print { display: none !important; }
        body { background: white; }
        .detail-box { box-shadow: none; border: 2px solid #000; }
    }
</style>

<div class="no-print" style="margin-bottom: 15px; display: flex; justify-content: space-between;">
    <a href="eventos.php" class="btn btn-outline">&larr; Voltar para Eventos</a>
    <button onclick="window.print()" class="btn">Imprimir / Salvar PDF</button>
</div>

<article class="detail-box" style="max-width: 750px; margin: 0 auto; border-top: 6px solid #1e3a8a;">
    <div style="text-align: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 25px;">
        <span class="badge">Documento Oficial de Participação</span>
        <h1>Comprovante de Inscrição</h1>
        <p style="color: #64748b;">Código de Autenticação: <strong>#<?= $codigoAutenticacao ?></strong></p>
    </div>

    <h3>Dados do Participante</h3>
    <div style="background: #f8fafc; padding: 15px; border-radius: 6px; margin-bottom: 25px; line-height: 1.8;">
        <strong>Nome:</strong> <?= htmlspecialchars($dados['nome_participante']) ?><br>
        <strong>E-mail:</strong> <?= htmlspecialchars($dados['email_participante']) ?><br>
        <strong>Matrícula / Documento:</strong> <?= !empty($dados['matricula']) ? htmlspecialchars($dados['matricula']) : 'Não informado' ?><br>
        <strong>Data da Inscrição:</strong> <?= date('d/m/Y \à\s H:i', strtotime($dados['data_inscricao'])) ?>
    </div>

    <h3>Dados do Evento</h3>
    <div style="background: #f8fafc; padding: 15px; border-radius: 6px; margin-bottom: 25px; line-height: 1.8;">
        <strong>Evento:</strong> <?= htmlspecialchars($dados['evento_titulo']) ?><br>
        <strong>Instituição:</strong> <?= htmlspecialchars($dados['universidade']) ?><br>
        <strong>Data e Horário:</strong> <?= date('d/m/Y', strtotime($dados['data_evento'])) ?> às <?= date('H:i', strtotime($dados['horario'])) ?><br>
        <strong>Local:</strong> <?= htmlspecialchars($dados['local_evento']) ?>
    </div>

    <p style="font-size: 0.85rem; color: #64748b; text-align: center;">
        Apresente este comprovante (impresso ou na tela do celular) no credenciamento do evento.
    </p>
</article>

<?php include 'includes/footer.php'; ?>
