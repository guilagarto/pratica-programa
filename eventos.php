<?php
require_once 'config/conexao.php';

// 1. Configuração da Paginação
$itensPorPagina = 6;
$paginaAtual = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($paginaAtual < 1) $paginaAtual = 1;
$offset = ($paginaAtual - 1) * $itensPorPagina;

// 2. Captura dos Filtros enviados via GET
$busca        = trim($_GET['busca'] ?? '');
$universidade = trim($_GET['universidade'] ?? '');
$area         = trim($_GET['area'] ?? '');
$data         = trim($_GET['data'] ?? '');

// 3. Construção dinâmica da cláusula WHERE
$condicoes = [];
$parametros = [];

if ($busca !== '') {
    $condicoes[] = "(titulo LIKE ? OR descricao LIKE ?)";
    $parametros[] = "%$busca%";
    $parametros[] = "%$busca%";
}

if ($universidade !== '') {
    $condicoes[] = "universidade = ?";
    $parametros[] = $universidade;
}

if ($area !== '') {
    $condicoes[] = "area = ?";
    $parametros[] = $area;
}

if ($data !== '') {
    $condicoes[] = "data_evento = ?";
    $parametros[] = $data;
}

$whereSQL = count($condicoes) > 0 ? "WHERE " . implode(" AND ", $condicoes) : "";

// 4. Conta o total de registros filtrados para calcular as páginas
$stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM eventos $whereSQL");
$stmtTotal->execute($parametros);
$totalRegistros = $stmtTotal->fetchColumn();
$totalPaginas = ceil($totalRegistros / $itensPorPagina);

// 5. Busca os eventos da página atual
$sqlEventos = "SELECT * FROM eventos $whereSQL ORDER BY data_evento ASC LIMIT $itensPorPagina OFFSET $offset";
$stmtEventos = $pdo->prepare($sqlEventos);
$stmtEventos->execute($parametros);
$eventos = $stmtEventos->fetchAll();

// 6. Busca opções para os selects de filtro
$universidades = $pdo->query("SELECT DISTINCT universidade FROM eventos ORDER BY universidade ASC")->fetchAll(PDO::FETCH_COLUMN);
$areas = $pdo->query("SELECT DISTINCT area FROM eventos ORDER BY area ASC")->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<h1>Catálogo de Eventos Acadêmicos</h1>

<!-- Barra de Filtragem Avançada 
<section class="filter-box">
    <form action="eventos.php" method="GET" class="filter-form">
        <div class="form-group">
            <label for="busca">Palavra-chave</label>
            <input type="text" name="busca" id="busca" placeholder="Título ou tema..." value="<?= htmlspecialchars($busca) ?>">
        </div>

        <div class="form-group">
            <label for="universidade">Universidade</label>
            <select name="universidade" id="universidade">
                <option value="">Todas</option>
                <?php foreach ($universidades as $uni): ?>
                    <option value="<?= htmlspecialchars($uni) ?>" <?= $universidade === $uni ? 'selected' : '' ?>>
                        <?= htmlspecialchars($uni) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="area">Área Temática</label>
            <select name="area" id="area">
                <option value="">Todas</option>
                <?php foreach ($areas as $a): ?>
                    <option value="<?= htmlspecialchars($a) ?>" <?= $area === $a ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="data">Data</label>
            <input type="date" name="data" id="data" value="<?= htmlspecialchars($data) ?>">
        </div>

        <div class="form-group" style="display: flex; gap: 8px;">
            <button type="submit" class="btn" style="flex: 1;">Filtrar</button>
            <a href="eventos.php" class="btn btn-outline">Limpar</a>
        </div>
    </form>
</section>
-->

<!-- Contador de Resultados -->
<p style="margin-bottom: 20px; color: #64748b;">
    Exibindo <strong><?= count($eventos) ?></strong> de <strong><?= $totalRegistros ?></strong> evento(s) encontrado(s).
</p>

<!-- Grid de Eventos -->
<?php if (count($eventos) > 0): ?>
    <div class="grid">
        <?php foreach ($eventos as $evento): ?>
            <article class="card">
                <div>
                    <span class="badge"><?= htmlspecialchars($evento['area']) ?> • <?= htmlspecialchars($evento['universidade']) ?></span>
                    <h3><?= htmlspecialchars($evento['titulo']) ?></h3>
                    <p><?= htmlspecialchars(substr($evento['descricao'], 0, 120)) ?>...</p>
                    <div class="card-meta">
                        <strong>Data:</strong> <?= date('d/m/Y', strtotime($evento['data_evento'])) ?> às <?= date('H:i', strtotime($evento['horario'])) ?><br>
                        <strong>Local:</strong> <?= htmlspecialchars($evento['local_evento']) ?><br>
                        <strong>Vagas:</strong> <?= $evento['vagas_restantes'] ?> / <?= $evento['vagas_totais'] ?>
                    </div>
                </div>
                <a href="evento-detalhe.php?id=<?= $evento['id'] ?>" class="btn">Ver Detalhes e Inscrever</a>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Links de Paginação (mantendo os filtros ativos na URL) -->
    <?php if ($totalPaginas > 1): ?>
        <nav class="pagination">
            <?php
            $queryParams = $_GET;
            for ($i = 1; $i <= $totalPaginas; $i++):
                $queryParams['pagina'] = $i;
                $urlPagina = 'eventos.php?' . http_build_query($queryParams);
            ?>
                <a href="<?= htmlspecialchars($urlPagina) ?>" class="<?= $i === $paginaAtual ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>

<?php else: ?>
    <div class="detail-box" style="text-align: center;">
        <p>Nenhum evento encontrado com os filtros selecionados.</p>
        <br>
        <a href="eventos.php" class="btn">Mostrar todos os eventos</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
