# SCent

Sito in HTML e PHP (7.4 o superiore, consigliato PHP 8.1+): un negozio di abbigliamento e profumi in cui ogni capo spiega
quali note di naso stanno meglio con il suo materiale.

## Come provarlo in locale
1. Installa PHP.
2. Apri il terminale nella cartella `scent` e lancia: `php -S localhost:8000`
3. Apri http://localhost:8000 nel browser.

## Struttura
- `index.php`: pagina di benvenuto (accedi, registrati, entra nel negozio)
- `home.php`: descrizione del progetto, categorie, capi in evidenza
- `categoria.php?c=uomo|donna|superiori|inferiori`: elenco dei capi
- `articolo.php?id=...`: pagina del capo con note consigliate e profumo abbinato
- `login.php`, `registrati.php`, `logout.php`: account
- `carrello.php`: carrello (salvato in sessione)
- `includes/catalogo.php`: **qui aggiungi o modifichi i prodotti**
- `assets/style.css`: grafica

## Note importanti
- Gli utenti sono salvati in `data/users.json` (password con hash). Va bene per provare; per un sito vero usa un database (MySQL/SQLite).
- Su Apache `data/.htaccess` blocca l'accesso diretto al file. Su altri server sposta `data/` fuori dalla cartella pubblica e aggiorna `FILE_UTENTI` in `includes/functions.php`.
- Il pagamento non è implementato.
- Il sito usa HTTPS? In produzione attivalo e imposta `'secure' => true` nei parametri del cookie di sessione.
