<?php
require_once __DIR__ . '/includes/functions.php';
$titolo = 'Home';
$voce = 'home';
$evidenza = array_slice(catalogo(), 0, 4);
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1>Ogni tessuto ha il suo profumo.</h1>
  <div class="hero__testo">
    <p>SCent è un negozio di abbigliamento e profumi che parte da una domanda semplice: perché un profumo sta bene su un capo e male su un altro?</p>
    <p>La risposta sta nei materiali. Il lino è asciutto e vegetale, la lana trattiene e scalda, la seta è luminosa, la pelle è scura e animale. Su ogni capo ti diciamo quali note di testa, di cuore e di fondo funzionano meglio con il suo tessuto, e ti proponiamo il profumo che le contiene.</p>
  </div>
</section>

<section class="sezione">
  <h2>Come funziona</h2>
  <ol class="passi">
    <li><strong>Scegli un capo.</strong> Sfoglia per uomo, donna, parti superiori o parti inferiori.</li>
    <li><strong>Leggi le note consigliate.</strong> Ogni pagina spiega perché quel materiale si abbina a certe note.</li>
    <li><strong>Aggiungi il profumo.</strong> Se ti convince l'abbinamento, lo metti nel carrello insieme al capo.</li>
  </ol>
</section>

<section class="sezione">
  <h2>Le categorie</h2>
  <ul class="categorie">
    <?php foreach (CATEGORIE as $k => $c): ?>
      <li>
        <a href="categoria.php?c=<?= e($k) ?>">
          <strong><?= e($c['titolo']) ?></strong>
          <span><?= e($c['testo']) ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section class="sezione">
  <h2>Capi da cui iniziare</h2>
  <?php $elenco = $evidenza; require __DIR__ . '/includes/griglia.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
