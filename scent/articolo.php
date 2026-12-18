<?php
require_once __DIR__ . '/includes/functions.php';
$a = trova_articolo((string)($_GET['id'] ?? ''));
if (!$a) {
    http_response_code(404);
    $titolo = 'Capo non trovato';
    require __DIR__ . '/includes/header.php';
    echo '<section class="sezione"><h1>Capo non trovato</h1><p><a href="home.php">Torna alla home</a></p></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$titolo = $a['nome'];
$voce = $a['genere'];
$livelli = [
    'testa' => ['Testa', 'Le prime note, si sentono subito'],
    'cuore' => ['Cuore', 'Emergono dopo e durano di più'],
    'fondo' => ['Fondo', 'Restano a lungo sul tessuto'],
];
$altri = array_slice(array_values(array_filter(
    articoli_per_categoria($a['parte']),
    static fn(array $x): bool => $x['id'] !== $a['id']
)), 0, 4);
require __DIR__ . '/includes/header.php';
?>
<article class="articolo">
  <div class="articolo__immagine">
    <span class="campione campione--grande mat-<?= e($a['mat']) ?>" style="--tinta: <?= e($a['tinta']) ?>"></span>
    <p class="didascalia">Campione del tessuto: <?= e($a['materiale']) ?></p>
  </div>

  <div class="articolo__corpo" style="--tinta: <?= e($a['tinta']) ?>">
    <p class="percorso"><a href="categoria.php?c=<?= e($a['genere']) ?>"><?= e(CATEGORIE[$a['genere']]['titolo']) ?></a> / <a href="categoria.php?c=<?= e($a['parte']) ?>"><?= e(CATEGORIE[$a['parte']]['titolo']) ?></a></p>
    <h1><?= e($a['nome']) ?></h1>
    <p class="prezzo"><?= euro($a['prezzo']) ?></p>

    <h2>Quali note stanno bene con questo capo</h2>
    <p class="introduzione"><?= e($a['intro']) ?></p>

    <ol class="piramide">
      <?php foreach ($livelli as $k => [$nome, $spiegazione]): ?>
        <li class="livello livello--<?= e($k) ?>">
          <div class="livello__nome"><strong><?= e($nome) ?></strong><span><?= e($spiegazione) ?></span></div>
          <div class="livello__note"><?= e(implode(', ', $a['note'][$k])) ?></div>
        </li>
      <?php endforeach; ?>
    </ol>

    <p><?= e($a['perche']) ?></p>

    <form method="post" action="carrello.php" class="acquisto">
      <?= csrf_campo() ?>
      <input type="hidden" name="azione" value="aggiungi">
      <input type="hidden" name="id" value="<?= e($a['id']) ?>">
      <label class="spunta">
        <input type="checkbox" name="con_profumo" value="1" checked>
        <span>Aggiungi anche <strong><?= e($a['profumo']['nome']) ?></strong>, <?= e($a['profumo']['formato']) ?> (<?= euro($a['profumo']['prezzo']) ?>)</span>
      </label>
      <button type="submit" class="bottone">Aggiungi al carrello</button>
    </form>
  </div>
</article>

<?php if ($altri): ?>
<section class="sezione">
  <h2>Altri capi in <?= e(mb_strtolower(CATEGORIE[$a['parte']]['titolo'])) ?></h2>
  <?php $elenco = $altri; require __DIR__ . '/includes/griglia.php'; ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
