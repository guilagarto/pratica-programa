<?php
require_once 'config/conexao.php';

// 1. Verifica se o ID da notícia foi informado na URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: noticias.php");
    exit;
}

$id = (int)$_GET['id'];

// 2. Busca a notícia específica no banco de dados
$stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    die("Notícia não encontrada.");
}

include 'includes/header.php';
?>

<div style="margin-bottom: 15px;">
    <a href="noticias.php" class="btn btn-outline">&larr; Voltar para Notícias</a>
</div>

<article class="detail-box">
    <span class="badge">Portal Acadêmico</span>
    <h1 style="font-size: 2rem; margin-bottom: 10px;"><?= htmlspecialchars($noticia['titulo']) ?></h1>

    <div class="card-meta" style="border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 25px;">
        Publicado em <strong><?= date('d/m/Y \à\s H:i', strtotime($noticia['data_publicacao'])) ?></strong> • 
        Autor: <strong><?= htmlspecialchars($noticia['autor']) ?></strong>
    </div>

    <!-- Resumo em destaque -->
    <p style="font-size: 1.15rem; font-weight: 500; color: #475569; margin-bottom: 25px; line-height: 1.6;">
        <?= htmlspecialchars($noticia['resumo']) ?>
    </p>

    <!-- Conteúdo completo da matéria -->
    <div style="font-size: 1.05rem; line-height: 1.8; color: #1e293b;">
        <?= nl2br(htmlspecialchars($noticia['conteudo'])) ?>
    </div>
</article>

<?php include 'includes/footer.php'; ?>
