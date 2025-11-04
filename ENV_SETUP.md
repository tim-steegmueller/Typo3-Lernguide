# Umgebungsvariablen Setup für TYPO3

## Übersicht
Die sensiblen Konfigurationsdaten (Datenbank-Credentials, Encryption Keys etc.) wurden aus der `LocalConfiguration.php` in Umgebungsvariablen ausgelagert.

## Implementierte Änderungen

### 1. Umgebungsvariablen-Loader (`config/env-loader.php`)
Eine PHP-Datei, die die `.env` Datei einliest und die Variablen als Umgebungsvariablen verfügbar macht.

### 2. `.env` Datei (Root-Verzeichnis)
Enthält alle sensiblen Konfigurationswerte:
- Datenbank-Zugangsdaten (Host, Port, Name, User, Password)
- TYPO3 Encryption Key
- Mail-Konfiguration (optional)
- Environment-Variable

**⚠️ WICHTIG:** Die `.env` Datei ist bereits in `.gitignore` eingetragen und wird **nicht** ins Repository commited!

### 3. `.env.example` (Template)
Ein Template für andere Entwickler, das zeigt, welche Umgebungsvariablen benötigt werden.
Bei neuen Projekten/Installationen:
```bash
cp .env.example .env
# Dann die Werte in .env anpassen
```

### 4. Angepasste `LocalConfiguration.php`
Die Konfigurationsdatei lädt jetzt die Umgebungsvariablen und verwendet diese statt hardcodierter Werte:

```php
'host' => getenv('DB_HOST') ?: 'db',
'dbname' => getenv('DB_NAME') ?: 'db',
'user' => getenv('DB_USER') ?: 'db',
'password' => getenv('DB_PASSWORD') ?: 'db',
```

## Verwendete Umgebungsvariablen

| Variable | Beschreibung | Default |
|----------|--------------|---------|
| `DB_HOST` | Datenbank-Host | db |
| `DB_PORT` | Datenbank-Port | 3306 |
| `DB_NAME` | Datenbankname | db |
| `DB_USER` | Datenbank-Benutzer | db |
| `DB_PASSWORD` | Datenbank-Passwort | db |
| `DB_CHARSET` | Zeichensatz | utf8mb4 |
| `TYPO3_ENCRYPTION_KEY` | TYPO3 Encryption Key | (siehe .env) |
| `APP_ENV` | Umgebung (dev/prod) | development |

## Vorteile

✅ **Sicherheit**: Keine sensiblen Daten im Repository
✅ **Flexibilität**: Unterschiedliche Konfigurationen für verschiedene Umgebungen (Dev/Staging/Prod)
✅ **Best Practice**: Industry-Standard für Konfigurationsmanagement
✅ **Team-freundlich**: Jeder Entwickler kann eigene lokale Werte verwenden

## Container neu starten

Nach Änderungen an der `.env` Datei:
```bash
ddev restart
```

## Deployment-Hinweise

Für Production-Umgebungen:
1. Erstelle eine `.env` Datei mit Production-Werten
2. Setze starke, eindeutige Passwörter
3. Generiere einen neuen `TYPO3_ENCRYPTION_KEY`
4. Setze `APP_ENV=production`
5. Stelle sicher, dass die `.env` Datei nicht öffentlich zugänglich ist

## Troubleshooting

**Problem**: TYPO3 kann nicht auf die Datenbank zugreifen
**Lösung**: Prüfe ob die `.env` Datei existiert und die richtigen Werte enthält, dann `ddev restart`

**Problem**: Änderungen werden nicht übernommen
**Lösung**: Cache leeren und Container neu starten: `ddev exec typo3 cache:flush && ddev restart`



