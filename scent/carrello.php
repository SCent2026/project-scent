<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controlla();
    $azione = (string)($_POST['azione'] ?? '');
    $id = (string)($_POST['id'] ?? '');
    $_SESSION['carrello'] = $_SESSION['carrello'] ?? [];

    if ($azione === 'aggiungi' && trova_articolo($id)) {
        $_SESSION['carrello']['capo:' . $id] = ($_SESSION['carrello']['capo:' . $id] ?? 0) + 1;
        if (!empty($_POST['con_profumo'])) {
            $_SESSION['carrello']['profumo:' . $id] = ($_SESSION['carrello']['profumo:' . $id] ?? 0) + 1;
        }
    } elseif ($azione === 'rimuovi') {
        unset($_SESSION['carrello'][(string)($_POST['chiave'] ?? '')]);
    } elseif ($azione === 'svuota') {
        $_SESSION['carrello'] = [];
    }
    header('Location: carrello.php');
    exit;
}

$righe = [];
$totale = 0.0;
foreach ($_SESSION['carrello'] ?? [] as $chiave => $qta) {
    [$tipo, $id] = array_pad(explode(':', (string)$chiave, 2), 2, '');
    $a = trova_articolo($id);
    if (!$a || !in_array($tipo, ['capo', 'profumo'], true)) {
        continue;
    }
    $nome   = $tipo === 'capo' ? $a['nome'] : $a['profumo']['nome'] . ' (' . $a['profumo']['formato'] . ')';
    $prezzo = $tipo === 'capo' ? $a['prezzo'] : $a['profumo']['prezzo'];
    $righe[] = ['chiave' => $chiave, 'nome' => $nome, 'qta' => (int)$qta, 'prezzo' => $prezzo, 'id' => $id];
    $totale += $prezzo * (int)$qta;
}

$titolo = 'Carrello';
require __DIR__ . '/includes/header.php';
?>
<section class="sezione">
  <h1>Carrello</h1>
  <?php if (!$righe): ?>
    <p>Il carrello è vuoto. <a href="home.php">Scegli un capo</a> e leggi quali note gli stanno meglio.</p>
  <?php else: ?>
    <table class="tabella">
      <thead><tr><th>Articolo</th><th>Quantità</th><th>Prezzo</th><th><span class="solo-lettore">Azioni</span></th></tr></thead>
      <tbody>
        <?php foreach ($righe as $r): ?>
          <tr>
            <td><a href="articolo.php?id=<?= e($r['id']) ?>"><?= e($r['nome']) ?></a></td>
            <td><?= $r['qta'] ?></td>
            <td><?= euro($r['prezzo'] * $r['qta']) ?></td>
            <td>
              <form method="post" class="inline">
                <?= csrf_campo() ?>
                <input type="hidden" name="azione" value="rimuovi">
                <input type="hidden" name="chiave" value="<?= e($r['chiave']) ?>">
                <button type="submit" class="testo-link">Rimuovi</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot><tr><th colspan="2">Totale</th><th><?= euro($totale) ?></th><th></th></tr></tfoot>
    </table>
    <div class="azioni">
      <form method="post" class="inline">
        <?= csrf_campo() ?>
        <input type="hidden" name="azione" value="svuota">
        <button type="submit" class="bottone bottone--secondario">Svuota il carrello</button>
      </form>
      <button type="button" class="bottone" disabled>Il pagamento non è ancora attivo</button>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
