# Page loader per Live Helper Chat

## Installazione
1. Copia la cartella `pageloader` in `lhc_web/extension/`.
2. In `lhc_web/settings/settings.ini.php` aggiungi il nome a `extensions`, senza togliere quelle già presenti:

       'extensions' => array(
           0 => 'pageloader',
       ),

3. Svuota la cache (Configurazione di sistema > Pulisci cache).
4. Apri `index.php/site_admin/pageloader/settings`.

Gli utenti non amministratori hanno bisogno del permesso `lhpageloader / configure` per cambiare le impostazioni.

## Disinstallazione
Togli `pageloader` da `extensions` e svuota la cache.
