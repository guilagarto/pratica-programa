<?php
require_once 'config/conexao.php';

// 1. Configuração da Paginação
$itensPorPagina = 6;
$paginaAtual = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($paginaAtual < 1) $paginaAtual = 1;
$offset = ($paginaAtual - 1) * $itensPorPagina;

// 2. Filtro de busca por palavra-chave
$busca = trim($_GET['busca'] ?? '');
$whereSQL = '';
$parametros = [];

if ($busca !== '') {
    $whereSQL = "WHERE titulo LIKE ? OR resumo LIKE ? OR conteudo LIKE ?";
    $parametros = ["%$busca%", "%$busca%", "%$busca%"];
}

// 3. Conta o total de notícias para calcular as páginas
$stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM noticias $whereSQL");
$stmtTotal->execute($parametros);
$totalRegistros = $stmtTotal->fetchColumn();
$totalPaginas = ceil($totalRegistros / $itensPorPagina);

// 4. Busca as notícias da página atual ordenadas da mais recente para a mais antiga
$sqlNoticias = "SELECT * FROM noticias $whereSQL ORDER BY data_publicacao DESC LIMIT $itensPorPagina OFFSET $offset";
$stmtNoticias = $pdo->prepare($sqlNoticias);
$stmtNoticias->execute($parametros);
$noticias = $stmtNoticias->fetchAll();

include 'includes/header.php';
?>

<h1>Portal de Notícias e Avisos Acadêmicos</h1>

<!-- Barra de Busca de Notícias 
<section class="filter-box">
    <form action="noticias.php" method="GET" class="filter-form">
        <div class="form-group" style="grid-column: span 2;">
            <label for="busca">Pesquisar matérias ou avisos</label>
            <input type="text" name="busca" id="busca" placeholder="Digite um assunto, edital ou palavra-chave..." value="<?= htmlspecialchars($busca) ?>">
        </div>

        <div class="form-group" style="display: flex; gap: 8px;">
            <button type="submit" class="btn" style="flex: 1;">Buscar</button>
            <?php if ($busca !== ''): ?>
                <a href="noticias.php" class="btn btn-outline">Limpar</a>
            <?php endif; ?>
        </div>
    </form>
</section>

-->

<!-- Lista de Notícias -->
<?php if (count($noticias) > 0): ?>
    <div class="grid">
        <?php foreach ($noticias as $noticia): ?>
            <article class="card">
                <div>
                    <span class="badge">Notícia Acadêmica</span>
                    <h3><?= htmlspecialchars($noticia['titulo']) ?></h3>
                    <p><?= htmlspecialchars($noticia['resumo']) ?></p>
                    <div class="card-meta">
                        Publicado em <?= date('d/m/Y \à\s H:i', strtotime($noticia['data_publicacao'])) ?><br>
                        Por <strong><?= htmlspecialchars($noticia['autor']) ?></strong>
                    </div>
                </div>
                <a href="noticia-detalhe.php?id=<?= $noticia['id'] ?>" class="btn">Ler Matéria Completa</a>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Paginação -->
    <?php if ($totalPaginas > 1): ?>
        <nav class="pagination">
            <?php
            $queryParams = $_GET;
            for ($i = 1; $i <= $totalPaginas; $i++):
                $queryParams['pagina'] = $i;
                $urlPagina = 'noticias.php?' . http_build_query($queryParams);
            ?>
                <a href="<?= htmlspecialchars($urlPagina) ?>" class="<?= $i === $paginaAtual ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>

<?php else: ?>
    <div class="detail-box" style="text-align: center;">
        <p>Nenhuma notícia encontrada.</p>
        <br>
        <a href="noticias.php" class="btn">Ver todas as notícias</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
