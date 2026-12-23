# 🔄 lhc-pageloader

**Loader di pagina per [Live Helper Chat](https://livehelperchat.com/)**

Un'estensione leggera e personalizzabile che mostra un overlay animato durante il caricamento del pannello amministrativo di Live Helper Chat. Migliora l'esperienza utente nascondendo il contenuto della pagina finché l'applicazione non è completamente pronta.

![Versione](https://img.shields.io/badge/version-1.0.0-blue)
![Licenza](https://img.shields.io/badge/license-GPLv3-green)
![LHC](https://img.shields.io/badge/Live%20Helper%20Chat-extension-orange)

---

## ✨ Caratteristiche

- 🎨 **4 stili di animazione** a scelta: anello rotante, tre punti, barra di avanzamento, cerchio pulsante
- 🎨 **Colore personalizzabile** tramite color picker
- 🔆 **Opacità dello sfondo** regolabile (10–95%)
- ⏱️ **Timer di chiusura automatica** configurabile (5–600 secondi)
- 💬 **Messaggio personalizzato** (max 100 caratteri)
- 🌐 **Supporto multilingua** (italiano / inglese automatico)
- ⚡ **Nessuna dipendenza esterna**: tutto il CSS e JS è inline
- 🔒 **Sicuro**: validazione CSRF, sanitizzazione input, escaping output

---

## 📋 Requisiti

- Live Helper Chat (qualsiasi versione recente)
- PHP 7.4 o superiore
- Permessi di scrittura sulla cartella `lhc_web/extension/`

---

## 📦 Installazione

### 1. Scarica l'estensione

Scarica l'ultima versione dal [sezione Releases](../../releases) e decomprimi il file `lhc-pageloader-X.Y.Z.zip`.

In alternativa, clona il repository direttamente nella cartella delle estensioni:

```bash
cd /percorso/di/lhc_web/extension/
git clone https://github.com/PeopleInside/lhc-pageloader.git
```

### 2. Copia la cartella

Assicurati che la cartella `pageloader` sia presente in:

```
lhc_web/extension/pageloader/
```

> ⚠️ **Importante**: la cartella da copiare è `pageloader`, **non** l'intero repository.

### 3. Registra l'estensione

Apri il file `lhc_web/settings/settings.ini.php` e aggiungi `pageloader` all'array `extensions`, **senza rimuovere** quelle già presenti:

```php
'extensions' => array(
    0 => 'nomi_altre_estensioni',
    1 => 'pageloader',
),
```

### 4. Svuota la cache

Dal pannello amministrativo di LHC:

**Sistema → Configurazione → Pulisci cache**

### 5. Configura l'estensione

Apri nel browser:

```
https://iltuosito.it/index.php/site_admin/pageloader/settings
```

Oppure naviga in **Sistema → Configurazione** e seleziona la scheda **"Loader di pagina"**.

---

## ⚙️ Opzioni di configurazione

| Opzione | Descrizione | Valori |
|---------|-------------|--------|
| **Mostra il loader** | Attiva o disattiva l'overlay | ✓ / ✗ |
| **Tipo di loader** | Stile dell'animazione | `spinner` · `dots` · `bar` · `pulse` |
| **Colore** | Colore principale dell'animazione | Qualsiasi colore hex (es. `#2f80ed`) |
| **Opacità sfondo** | Trasparenza dell'overlay | 10 – 95 (%) |
| **Mostra "Chiudi" dopo** | Tempo prima che appaia il pulsante di chiusura | 5 – 600 (secondi) |
| **Messaggio** | Testo mostrato sotto l'animazione | Max 100 caratteri |

> 💡 Usa il pulsante **"Anteprima"** per testare le impostazioni prima di salvarle.

---

## 🔐 Permessi utente

Gli utenti **non amministratori** che devono poter configurare il loader richiedono il permesso:

```
lhpageloader / configure
```

Da assegnare in: **Utenti e gruppi → Gruppi → Permessi**.

---

## 🗑️ Disinstallazione

1. Apri `lhc_web/settings/settings.ini.php`
2. Rimuovi `pageloader` dall'array `extensions`
3. Svuota la cache di LHC
4. (Opzionale) Elimina la cartella `lhc_web/extension/pageloader/`

---

## 🛠️ Sviluppo

Struttura dell'estensione:

```
pageloader/
├── bootstrap/
│   └── bootstrap.php           # Inizializzazione estensione
├── classes/
│   └── pageloadersettings.php  # Gestione configurazione
├── design/
│   └── pageloadertheme/
│       └── tpl/                # Template e hook UI
└── modules/
    └── lhpageloader/
        ├── module.php          # Definizione rotte
        └── settings.php        # Endpoint impostazioni
```

---

## 📄 Licenza

Questo progetto è distribuito sotto licenza [GNU GPLv3](LICENSE).

```

Copyright (C) 2026 PeopleInside

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.
```

---

## 🤝 Contributi

Segnalazioni bug, suggerimenti e pull request sono benvenuti! Apri una [issue](../../issues) o invia una PR.

---

<p align="center">
  <strong>Fatto con ❤️ per la community di Live Helper Chat</strong>
</p>
