<?php
require_once __DIR__ . '/includes/functions.php';
if (utente_corrente()) {
    header('Location: home.php');
    exit;
}
$errore = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controlla();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $utente = trova_utente($email);
    // Verifica sempre un hash, anche se l'utente non esiste, per non rivelare quali email sono registrate.
    $hash = $utente['password'] ?? password_hash('non-esiste', PASSWORD_DEFAULT);
    $valido = password_verify($password, $hash);
    if ($utente && $valido) {
        accedi($utente);
        header('Location: home.php');
        exit;
    }
    $errore = 'Email o password non corrette. Controlla i dati e riprova.';
}
$titolo = 'Accedi';
require __DIR__ . '/includes/header.php';
?>
<section class="modulo">
  <h1>Accedi</h1>
  <?php if ($errore): ?><p class="errore" role="alert"><?= e($errore) ?></p><?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_campo() ?>
    <label>Email
      <input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
    </label>
    <label>Password
      <input type="password" name="password" autocomplete="current-password" required>
    </label>
    <button type="submit" class="bottone">Accedi</button>
  </form>
  <p>Non hai un account? <a href="registrati.php">Registrati</a>. Oppure <a href="home.php">entra nel negozio senza iscriverti</a>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
