<?php
require_once __DIR__ . '/functions.php';
$utente = utente_corrente();
$titolo = $titolo ?? 'SCent';
$voce   = $voce ?? '';
$minimo = $minimo ?? false;
$voci = ['home' => ['home.php', 'Home']];
foreach (CATEGORIE as $k => $c) {
    $voci[$k] = ['categoria.php?c=' . $k, $c['titolo']];
}
?><!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titolo) ?> · SCent</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php if (!$minimo): ?>
<header class="testata">
  <div class="contenitore testata__riga">
    <a class="marchio" href="home.php">SCent</a>
    <nav class="menu" aria-label="Principale">
      <?php foreach ($voci as $k => [$href, $etichetta]): ?>
        <a href="<?= e($href) ?>"<?= $voce === $k ? ' aria-current="page"' : '' ?>><?= e($etichetta) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="utente">
      <?php if ($utente): ?>
        <span>Ciao, <?= e($utente['nome']) ?></span>
        <form method="post" action="logout.php" class="inline">
          <?= csrf_campo() ?>
          <button type="submit" class="testo-link">Esci</button>
        </form>
      <?php else: ?>
        <a href="login.php">Accedi</a>
        <a href="registrati.php">Registrati</a>
      <?php endif; ?>
      <a href="carrello.php" class="carrello">Carrello (<?= conta_carrello() ?>)</a>
    </div>
  </div>
</header>
<?php endif; ?>
<main class="contenitore">
