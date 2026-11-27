
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/conexao.php';

// Lógica de DELETE para Eventos
if (isset($_GET['excluir_evento']) && is_numeric($_GET['excluir_evento'])) {
    $stmt = $pdo->prepare("DELETE FROM eventos WHERE id = ?");
    $stmt->execute([(int)$_GET['excluir_evento']]);
    header("Location: index.php?msg=evento_excluido");
    exit;
}

// Lógica de DELETE para Notícias
if (isset($_GET['excluir_noticia']) && is_numeric($_GET['excluir_noticia'])) {
    $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ?");
    $stmt->execute([(int)$_GET['excluir_noticia']]);
    header("Location: index.php?msg=noticia_excluida");
    exit;
}

// Busca todos os eventos e notícias (READ)
$eventos = $pdo->query("SELECT * FROM eventos ORDER BY data_evento DESC")->fetchAll();
$noticias = $pdo->query("SELECT * FROM noticias ORDER BY data_publicacao DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Eventos Acadêmicos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #1e293b; color: white; }
        .btn-sm { padding: 6px 12px; font-size: 0.85rem; }
        .btn-danger { background-color: #dc2626; }
        .btn-danger:hover { background-color: #b91c1c; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="index.php" class="logo">Painel<span>Admin</span></a>
        <nav>
            <ul class="nav-links">
                <li><a href="../index.php">Ver Site Público</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container main-content">

    <!-- Gerenciar Eventos -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>Gerenciar Eventos</h2>
        <a href="evento-form.php" class="btn">+ Novo Evento</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Universidade</th>
                <th>Data</th>
                <th>Vagas</th>
                <th>Destaque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($eventos as $ev): ?>
            <tr>
                <td><?= $ev['id'] ?></td>
                <td><?= htmlspecialchars($ev['titulo']) ?></td>
                <td><?= htmlspecialchars($ev['universidade']) ?></td>
                <td><?= date('d/m/Y', strtotime($ev['data_evento'])) ?></td>
                <td><?= $ev['vagas_restantes'] ?> / <?= $ev['vagas_totais'] ?></td>
                <td><?= $ev['destaque'] ? 'Sim' : 'Não' ?></td>
                <td>
                    <a href="evento-form.php?id=<?= $ev['id'] ?>" class="btn btn-sm">Editar</a>
                    <a href="index.php?excluir_evento=<?= $ev['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este evento?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Gerenciar Notícias -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; margin-top: 40px;">
        <h2>Gerenciar Notícias</h2>
        <a href="noticia-form.php" class="btn">+ Nova Notícia</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Publicação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($noticias as $not): ?>
            <tr>
                <td><?= $not['id'] ?></td>
                <td><?= htmlspecialchars($not['titulo']) ?></td>
                <td><?= htmlspecialchars($not['autor']) ?></td>
                <td><?= date('d/m/Y', strtotime($not['data_publicacao'])) ?></td>
                <td>
                    <a href="noticia-form.php?id=<?= $not['id'] ?>" class="btn btn-sm">Editar</a>
                    <a href="index.php?excluir_noticia=<?= $not['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir esta notícia?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>
</body>
</html>
