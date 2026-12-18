<?php
require_once __DIR__ . '/includes/functions.php';
if (utente_corrente()) {
    header('Location: home.php');
    exit;
}
$errori = [];
$nome = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_controlla();
    $nome = trim((string)($_POST['nome'] ?? ''));
    $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $conferma = (string)($_POST['conferma'] ?? '');

    if ($nome === '' || mb_strlen($nome) > 60) {
        $errori[] = 'Inserisci un nome di massimo 60 caratteri.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        $errori[] = 'Inserisci un indirizzo email valido.';
    }
    if (strlen($password) < 8) {
        $errori[] = 'La password deve avere almeno 8 caratteri.';
    }
    if ($password !== $conferma) {
        $errori[] = 'Le due password non coincidono.';
    }
    if (!$errori) {
        $nuovo = [
            'nome' => $nome,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'creato' => date('c'),
        ];
        if (aggiungi_utente($nuovo)) {
            accedi($nuovo);
            header('Location: home.php');
            exit;
        }
        $errori[] = 'Esiste già un account con questa email. Prova ad accedere.';
    }
}
$titolo = 'Registrati';
require __DIR__ . '/includes/header.php';
?>
<section class="modulo">
  <h1>Crea il tuo account</h1>
  <?php if ($errori): ?>
    <div class="errore" role="alert">
      <ul><?php foreach ($errori as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_campo() ?>
    <label>Nome
      <input type="text" name="nome" value="<?= e($nome) ?>" autocomplete="given-name" required>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
    </label>
    <label>Password (almeno 8 caratteri)
      <input type="password" name="password" autocomplete="new-password" required>
    </label>
    <label>Ripeti la password
      <input type="password" name="conferma" autocomplete="new-password" required>
    </label>
    <button type="submit" class="bottone">Registrati</button>
  </form>
  <p>Hai già un account? <a href="login.php">Accedi</a>. Oppure <a href="home.php">entra nel negozio senza iscriverti</a>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
