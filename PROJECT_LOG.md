# PROJECT LOG – Gestionale Produzione Piastrine

## 2026-03-03
### Inizializzazione progetto
- Creato progetto Laravel con Docker (Laravel Sail)
- Ambiente sviluppo: macOS + Docker
- Database: PostgreSQL (container)
- Server destinazione: Windows Server 2019 (LAN only)

Stato: ambiente funzionante

## 2026-03-03
### Implementazione sistema ruoli base
- Aggiunto campo "ruolo" nella tabella users
- Aggiunto campo "codice_operaio"
Ruoli previsti:
- admin
- ufficio
- operaio (default)

### Registrazione RoleMiddleware (Laravel 12)
- Middleware registrato in bootstrap/app.php
- Alias: 'role'
- Compatibile con nuova architettura Laravel

## Consolidamento sistema utenti
- Registrazione pubblica disattivata
- Solo admin può creare utenti
- Ruoli definitivi: admin / operaio
- Middleware admin consolidato
