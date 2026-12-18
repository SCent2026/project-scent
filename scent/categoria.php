<?php
require_once __DIR__ . '/includes/functions.php';
$cat = (string)($_GET['c'] ?? '');
if (!isset(CATEGORIE[$cat])) {
    http_response_code(404);
    $titolo = 'Categoria non trovata';
    require __DIR__ . '/includes/header.php';
    echo '<section class="sezione"><h1>Categoria non trovata</h1><p><a href="home.php">Torna alla home</a></p></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$titolo = CATEGORIE[$cat]['titolo'];
$voce = $cat;
$elenco = articoli_per_categoria($cat);
require __DIR__ . '/includes/header.php';
?>
<section class="sezione">
  <h1><?= e(CATEGORIE[$cat]['titolo']) ?></h1>
  <p class="introduzione"><?= e(CATEGORIE[$cat]['testo']) ?></p>
  <?php if ($elenco): require __DIR__ . '/includes/griglia.php'; else: ?>
    <p>Per ora qui non ci sono capi.</p>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
