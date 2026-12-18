<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const FILE_UTENTI = __DIR__ . '/../data/users.json';

const CATEGORIE = [
    'uomo'      => ['titolo' => 'Uomo',            'testo' => 'Capi maschili e le note che li accompagnano meglio.'],
    'donna'     => ['titolo' => 'Donna',           'testo' => 'Capi femminili e le note che li accompagnano meglio.'],
    'superiori' => ['titolo' => 'Parti superiori', 'testo' => 'Camicie, maglie, giacche: i tessuti che stanno più vicini al naso.'],
    'inferiori' => ['titolo' => 'Parti inferiori', 'testo' => 'Pantaloni e gonne: tessuti che fanno da base al profumo.'],
];

/* ---------- utilità ---------- */

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euro(float $n): string
{
    return number_format($n, 2, ',', '.') . ' €';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_controlla(): void
{
    $inviato = (string)($_POST['csrf'] ?? '');
    if (!hash_equals($_SESSION['csrf'] ?? '', $inviato)) {
        http_response_code(400);
        exit('Richiesta non valida. Torna indietro, ricarica la pagina e riprova.');
    }
}

/* ---------- catalogo ---------- */

function catalogo(): array
{
    static $c = null;
    if ($c === null) {
        $c = require __DIR__ . '/catalogo.php';
    }
    return $c;
}

function trova_articolo(string $id): ?array
{
    foreach (catalogo() as $a) {
        if ($a['id'] === $id) {
            return $a;
        }
    }
    return null;
}

function articoli_per_categoria(string $cat): array
{
    return array_values(array_filter(catalogo(), static function (array $a) use ($cat): bool {
        return match ($cat) {
            'uomo', 'donna'         => $a['genere'] === $cat,
            'superiori', 'inferiori' => $a['parte'] === $cat,
            default                 => false,
        };
    }));
}

/* ---------- utenti (file JSON) ---------- */

function leggi_utenti(): array
{
    if (!is_file(FILE_UTENTI)) {
        return [];
    }
    $dati = json_decode((string)file_get_contents(FILE_UTENTI), true);
    return is_array($dati) ? $dati : [];
}

function trova_utente(string $email): ?array
{
    $email = mb_strtolower(trim($email));
    foreach (leggi_utenti() as $u) {
        if ($u['email'] === $email) {
            return $u;
        }
    }
    return null;
}

/** Aggiunge un utente in modo sicuro rispetto a richieste simultanee. Restituisce false se l'email esiste già. */
function aggiungi_utente(array $nuovo): bool
{
    $dir = dirname(FILE_UTENTI);
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
    $fh = fopen(FILE_UTENTI, 'c+');
    if (!$fh) {
        return false;
    }
    flock($fh, LOCK_EX);
    $utenti = json_decode((string)stream_get_contents($fh), true);
    $utenti = is_array($utenti) ? $utenti : [];
    foreach ($utenti as $u) {
        if ($u['email'] === $nuovo['email']) {
            flock($fh, LOCK_UN);
            fclose($fh);
            return false;
        }
    }
    $utenti[] = $nuovo;
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($utenti, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    return true;
}

function utente_corrente(): ?array
{
    return $_SESSION['utente'] ?? null;
}

function accedi(array $utente): void
{
    session_regenerate_id(true);
    $_SESSION['utente'] = ['nome' => $utente['nome'], 'email' => $utente['email']];
}

/* ---------- carrello ---------- */

function conta_carrello(): int
{
    return array_sum($_SESSION['carrello'] ?? []);
}
