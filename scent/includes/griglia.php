<?php /* Richiede $elenco: array di articoli */ ?>
<ul class="griglia">
  <?php foreach ($elenco as $a): ?>
    <li>
      <a class="capo" href="articolo.php?id=<?= e($a['id']) ?>">
        <span class="campione mat-<?= e($a['mat']) ?>" style="--tinta: <?= e($a['tinta']) ?>"></span>
        <span class="capo__nome"><?= e($a['nome']) ?></span>
        <span class="capo__meta"><?= e($a['materiale']) ?>. Note: <?= e(implode(', ', array_merge(array_slice($a['note']['testa'], 0, 1), array_slice($a['note']['cuore'], 0, 1)))) ?></span>
        <span class="capo__prezzo"><?= euro($a['prezzo']) ?></span>
      </a>
    </li>
  <?php endforeach; ?>
</ul>
