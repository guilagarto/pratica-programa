<?php
require_once 'config/conexao.php';

// 1. Busca os eventos marcados como destaque (destaque = 1)
$stmtEventos = $pdo->query("SELECT * FROM eventos WHERE destaque = 1 ORDER BY data_evento ASC LIMIT 3");
$eventosDestaque = $stmtEventos->fetchAll();

// 2. Busca as 3 notícias mais recentes
$stmtNoticias = $pdo->query("SELECT * FROM noticias ORDER BY data_publicacao DESC LIMIT 3");
$noticiasRecentes = $stmtNoticias->fetchAll();

// 3. Busca universidades e áreas distintas para preencher os filtros da barra de busca
$universidades = $pdo->query("SELECT DISTINCT universidade FROM eventos ORDER BY universidade ASC")->fetchAll(PDO::FETCH_COLUMN);
$areas = $pdo->query("SELECT DISTINCT area FROM eventos ORDER BY area ASC")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<!-- Barra de Busca com Filtros (envia os dados via GET para eventos.php) 
<section class="filter-box">
    <h2>Encontre Eventos Acadêmicos</h2>
    <form action="eventos.php" method="GET" class="filter-form">
        <div class="form-group">
            <label for="universidade">Universidade</label>
            <select name="universidade" id="universidade">
                <option value="">Todas as universidades</option>
                <?php foreach ($universidades as $uni): ?>
                    <option value="<?= htmlspecialchars($uni) ?>"><?= htmlspecialchars($uni) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="area">Área Temática</label>
            <select name="area" id="area">
                <option value="">Todas as áreas</option>
                <?php foreach ($areas as $area): ?>
                    <option value="<?= htmlspecialchars($area) ?>"><?= htmlspecialchars($area) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="data">Data do Evento</label>
            <input type="date" name="data" id="data">
        </div>

        <div class="form-group">
            <button type="submit" class="btn" style="width: 100%;">Buscar Eventos</button>
        </div>
    </form>
</section>

-->

<!-- Seção: Eventos em Destaque -->
<section>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>Eventos em Destaque</h2>
        <a href="eventos.php" class="btn btn-outline">Ver todos os eventos</a>
    </div>

    <?php if (count($eventosDestaque) > 0): ?>
        <div class="grid">
            <?php foreach ($eventosDestaque as $evento): ?>
                <article class="card">
                    <div>
                        <span class="badge"><?= htmlspecialchars($evento['area']) ?> • <?= htmlspecialchars($evento['universidade']) ?></span>
                        <h3><?= htmlspecialchars($evento['titulo']) ?></h3>
                        <p><?= htmlspecialchars(substr($evento['descricao'], 0, 110)) ?>...</p>
                        <div class="card-meta">
                            <strong>Data:</strong> <?= date('d/m/Y', strtotime($evento['data_evento'])) ?> às <?= date('H:i', strtotime($evento['horario'])) ?><br>
                            <strong>Local:</strong> <?= htmlspecialchars($evento['local_evento']) ?><br>
                            <strong>Vagas restantes:</strong> <?= $evento['vagas_restantes'] ?>
                        </div>
                    </div>
                    <a href="evento-detalhe.php?id=<?= $evento['id'] ?>" class="btn">Ver Detalhes</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Nenhum evento em destaque no momento.</p>
    <?php endif; ?>
</section>

<!-- Seção: Notícias Mais Recentes -->
<section style="margin-top: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2>Notícias Mais Recentes</h2>
        <a href="noticias.php" class="btn btn-outline">Portal de Notícias</a>
    </div>

    <?php if (count($noticiasRecentes) > 0): ?>
        <div class="grid">
            <?php foreach ($noticiasRecentes as $noticia): ?>
                <article class="card">
                    <div>
                        <span class="badge">Aviso Acadêmico</span>
                        <h3><?= htmlspecialchars($noticia['titulo']) ?></h3>
                        <p><?= htmlspecialchars($noticia['resumo']) ?></p>
                        <div class="card-meta">
                            Publicado em <?= date('d/m/Y', strtotime($noticia['data_publicacao'])) ?> por <strong><?= htmlspecialchars($noticia['autor']) ?></strong>
                        </div>
                    </div>
                    <a href="noticia-detalhe.php?id=<?= $noticia['id'] ?>" class="btn btn-outline">Ler Matéria Completa</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Nenhuma notícia publicada recentemente.</p>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
