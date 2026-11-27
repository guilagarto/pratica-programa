<?php
require_once '../config/conexao.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
$noticia = ['titulo' => '', 'resumo' => '', 'conteudo' => '', 'autor' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ?");
    $stmt->execute([$id]);
    $dados = $stmt->fetch();
    if ($dados) $noticia = $dados;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $resumo = $_POST['resumo'];
    $conteudo = $_POST['conteudo'];
    $autor = $_POST['autor'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE noticias SET titulo=?, resumo=?, conteudo=?, autor=? WHERE id=?");
        $stmt->execute([$titulo, $resumo, $conteudo, $autor, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO noticias (titulo, resumo, conteudo, autor) VALUES (?, ?, ?, ?)");
        $stmt->execute([$titulo, $resumo, $conteudo, $autor]);
    }

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar' : 'Nova' ?> Notícia</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container main-content">
    <div class="detail-box" style="max-width: 700px; margin: 0 auto;">
        <h1><?= $id ? 'Editar Notícia' : 'Publicar Nova Notícia' ?></h1>
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <div class="form-group">
                <label>Título da Notícia *</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($noticia['titulo']) ?>" required>
            </div>
            <div class="form-group">
                <label>Autor / Setor *</label>
                <input type="text" name="autor" value="<?= htmlspecialchars($noticia['autor']) ?>" required>
            </div>
            <div class="form-group">
                <label>Resumo (aparece nos cards) *</label>
                <textarea name="resumo" rows="2" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px;" required><?= htmlspecialchars($noticia['resumo']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Conteúdo Completo *</label>
                <textarea name="conteudo" rows="6" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px;" required><?= htmlspecialchars($noticia['conteudo']) ?></textarea>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Salvar Notícia</button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
