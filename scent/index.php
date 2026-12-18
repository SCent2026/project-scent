<?php
require_once __DIR__ . '/includes/functions.php';
if (utente_corrente()) {
    header('Location: home.php');
    exit;
}
$titolo = 'Benvenuto';
$minimo = true;
$abbinamenti = [
    ['lino', '#C9C3AE', 'Lino', 'foglia di fico'],
    ['lana', '#8A8070', 'Lana', 'cardamomo'],
    ['seta', '#D8B7B0', 'Seta', 'gelsomino'],
    ['pelle', '#4A3A30', 'Pelle', 'betulla'],
    ['velluto', '#5B2A3B', 'Velluto', 'ambra'],
    ['denim', '#34496B', 'Denim', 'vetiver'],
];
require __DIR__ . '/includes/header.php';
?>
<section class="benvenuto">
  <div class="benvenuto__testo">
    <h1 class="grande">SCent</h1>
    <p class="sottotitolo">Vestiti e profumi scelti insieme: ogni tessuto ha le sue note.</p>

    <ul class="scelte">
      <li>
        <a href="login.php">
          <strong>Accedi</strong>
          <span>Ho già un account.</span>
        </a>
      </li>
      <li>
        <a href="registrati.php">
          <strong>Registrati</strong>
          <span>Crea un account per salvare il carrello.</span>
        </a>
      </li>
      <li>
        <a href="home.php">
          <strong>Entra nel negozio</strong>
          <span>Esplora i capi senza iscriverti.</span>
        </a>
      </li>
    </ul>
  </div>

  <aside class="benvenuto__abbinamenti" aria-label="Esempi di abbinamento tra materiale e nota">
    <ul class="coppie">
      <?php foreach ($abbinamenti as [$mat, $tinta, $nome, $nota]): ?>
        <li>
          <span class="campione campione--piccolo mat-<?= e($mat) ?>" style="--tinta: <?= e($tinta) ?>"></span>
          <span><?= e($nome) ?> con <em><?= e($nota) ?></em></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </aside>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
