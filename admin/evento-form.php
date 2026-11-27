<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/conexao.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;
$evento = [
    'titulo' => '', 'descricao' => '', 'cronograma' => '',
    'universidade' => '', 'area' => '', 'data_evento' => '',
    'horario' => '', 'local_evento' => '', 'vagas_totais' => 50,
    'vagas_restantes' => 50, 'destaque' => 0
];

// Se tiver ID, busca os dados para edição (UPDATE)
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM eventos WHERE id = ?");
    $stmt->execute([$id]);
    $dados = $stmt->fetch();
    if ($dados) $evento = $dados;
}

// Salva no banco ao enviar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $cronograma = $_POST['cronograma'];
    $universidade = $_POST['universidade'];
    $area = $_POST['area'];
    $data_evento = $_POST['data_evento'];
    $horario = $_POST['horario'];
    $local_evento = $_POST['local_evento'];
    $vagas_totais = (int)$_POST['vagas_totais'];
    $vagas_restantes = (int)$_POST['vagas_restantes'];
    $destaque = isset($_POST['destaque']) ? 1 : 0;

    if ($id) {
        $sql = "UPDATE eventos SET titulo=?, descricao=?, cronograma=?, universidade=?, area=?, data_evento=?, horario=?, local_evento=?, vagas_totais=?, vagas_restantes=?, destaque=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descricao, $cronograma, $universidade, $area, $data_evento, $horario, $local_evento, $vagas_totais, $vagas_restantes, $destaque, $id]);
    } else {
        $sql = "INSERT INTO eventos (titulo, descricao, cronograma, universidade, area, data_evento, horario, local_evento, vagas_totais, vagas_restantes, destaque) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descricao, $cronograma, $universidade, $area, $data_evento, $horario, $local_evento, $vagas_totais, $vagas_totais, $destaque]);
    }

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar' : 'Novo' ?> Evento</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container main-content">
    <div class="detail-box" style="max-width: 700px; margin: 0 auto;">
        <h1><?= $id ? 'Editar Evento' : 'Cadastrar Novo Evento' ?></h1>
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <div class="form-group">
                <label>Título do Evento *</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($evento['titulo']) ?>" required>
            </div>
            <div class="form-group">
                <label>Universidade *</label>
                <input type="text" name="universidade" value="<?= htmlspecialchars($evento['universidade']) ?>" required placeholder="Ex: UFG, USP, UEG">
            </div>
            <div class="form-group">
                <label>Área Temática *</label>
                <input type="text" name="area" value="<?= htmlspecialchars($evento['area']) ?>" required placeholder="Ex: Tecnologia, Saúde, Direito">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Data *</label>
                    <input type="date" name="data_evento" value="<?= $evento['data_evento'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Horário *</label>
                    <input type="time" name="horario" value="<?= $evento['horario'] ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Local *</label>
                <input type="text" name="local_evento" value="<?= htmlspecialchars($evento['local_evento']) ?>" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Vagas Totais *</label>
                    <input type="number" name="vagas_totais" value="<?= $evento['vagas_totais'] ?>" required>
                </div>
                <?php if ($id): ?>
                <div class="form-group">
                    <label>Vagas Restantes *</label>
                    <input type="number" name="vagas_restantes" value="<?= $evento['vagas_restantes'] ?>" required>
                </div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Descrição *</label>
                <textarea name="descricao" rows="4" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px;" required><?= htmlspecialchars($evento['descricao']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Cronograma</label>
                <textarea name="cronograma" rows="4" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px;"><?= htmlspecialchars($evento['cronograma']) ?></textarea>
            </div>
            <div>
                <label><input type="checkbox" name="destaque" <?= $evento['destaque'] ? 'checked' : '' ?>> Exibir em destaque na página inicial</label>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn">Salvar Evento</button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
