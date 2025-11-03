# TYPO3 Study Guide - Backend Anleitung

## Übersicht: Verfügbare Content-Elemente

### 📦 Flexible Content Elements (FCEs)

1. **Lern Box** - Info, Tipps, Warnungen, Best Practices
2. **Code Box** - Code-Snippets mit Syntax Highlighting
3. **Example Box** - Beispiele mit gestricheltem Rahmen
4. **Command Box** - Terminal-Befehle im Terminal-Style
5. **Quick Reference Box** - Schnelle Referenztabellen
6. **Step by Step Box** - Nummerierte Anleitungen
7. **Comparison Box** - Vorher/Nachher Vergleiche
8. **Section Heading** - H2 mit Anker-ID

---

## 📝 So fügst du Content-Elemente hinzu

### Schritt 1: Backend öffnen
1. TYPO3 Backend aufrufen: `http://localhost/typo3`
2. Zu **"Study Guide"** Seite navigieren (im Seitenbaum)
3. Seite auswählen (z.B. "1. Einführung")

### Schritt 2: Neues Element erstellen
1. Im Bereich **"Study Guide Content"** auf **"+ Inhalt"** klicken
2. Element-Typ auswählen (siehe unten für Details)
3. Felder ausfüllen
4. **Speichern** klicken
5. **Cache leeren** (Blitz-Symbol oben rechts)
6. Frontend ansehen (Cmd+Shift+R für Hard-Refresh)

---

## 🎨 Element-Typen & Verwendung

### 1. 💡 Lern Box

**Wann verwenden?**
- Wichtige Infos hervorheben
- Tipps & Tricks
- Warnungen vor Fehlern
- Best Practices

**Backend-Felder:**
- **Typ:** Lern Box
- **Titel:** z.B. "Wichtiger Hinweis"
- **Inhalt:** Dein Text (mit RTE-Formatierung)

**Beispiel-Inhalt:**
```
Titel: TYPO3 Cache leeren

Inhalt:
Nach jeder TypoScript-Änderung musst du den Cache leeren:
- Im Backend: Blitz-Symbol → "Flush all caches"
- Per CLI: vendor/bin/typo3 cache:flush
```

**FlexForm-Optionen:**
- **Type:** `info`, `tip`, `warning`, `success`
  - Info = blaues Icon
  - Tip = gelbes Glühbirnen-Icon
  - Warning = rotes Warndreieck
  - Success = grüner Haken

---

### 2. 💻 Code Box

**Wann verwenden?**
- TypoScript-Code
- PHP-Code
- HTML/Fluid-Templates
- JavaScript

**Backend-Felder:**
- **Typ:** Code Box
- **Titel:** z.B. "Page TypoScript"
- **Inhalt:** Dein Code (OHNE RTE!)

**Beispiel-Inhalt:**
```
Titel: Content-Variable definieren

Inhalt:
contentMain < styles.content.get
contentMain.select.where = {#colPos}=0
```

**FlexForm-Optionen:**
- **Language:** `typoscript`, `php`, `html`, `javascript`
  - Für Syntax-Highlighting (optional)

---

### 3. 📦 Example Box

**Wann verwenden?**
- Konkrete Beispiele zeigen
- Use-Cases demonstrieren
- Praxis-Anwendungen

**Backend-Felder:**
- **Typ:** Beispiel Box
- **Titel:** z.B. "Beispiel: Backend-Layout"
- **Inhalt:** Dein Beispiel-Text

**Beispiel-Inhalt:**
```
Titel: Backend-Layout erstellen

Inhalt:
1. Datei erstellen: Configuration/PageTS/backendLayout.tsconfig
2. Backend-Layout definieren mit colPos = 0
3. PageTS einbinden in ext_localconf.php
```

---

### 4. 🖥️ Command Box

**Wann verwenden?**
- Terminal-Befehle zeigen
- CLI-Commands dokumentieren
- Shell-Scripts

**Backend-Felder:**
- **Typ:** Command Box
- **Titel:** z.B. "Installation"
- **Inhalt:** Terminal-Befehle (OHNE RTE!)

**Beispiel-Inhalt:**
```
Titel: Composer Install

Inhalt:
composer require typo3/cms-core:^11.5
composer install
vendor/bin/typo3 setup
```

**Style:** Wird automatisch als Terminal-Fenster mit grünem Text dargestellt!

---

### 5. 📊 Quick Reference Box

**Wann verwenden?**
- Schnelle Nachschlagetabellen
- Übersichten mit Parametern
- Cheat Sheets

**Backend-Felder:**
- **Typ:** Quick Reference Box
- **Titel:** z.B. "TypoScript Operatoren"
- **Inhalt:** Tabelle (mit RTE)

**Beispiel-Inhalt als Tabelle:**
```
Titel: TypoScript Operatoren

Inhalt: (Als Tabelle im RTE erstellen!)
┌──────────┬───────────────────────┐
│ Operator │ Bedeutung             │
├──────────┼───────────────────────┤
│ =        │ Wert zuweisen         │
│ <        │ Kopieren (Referenz)   │
│ :=       │ Funktionen ausführen  │
│ >        │ Leeren               │
└──────────┴───────────────────────┘
```

**Tipp:** Nutze die Tabellen-Funktion im RTE!

---

### 6. 🔢 Step by Step Box

**Wann verwenden?**
- Schritt-für-Schritt Anleitungen
- Tutorials
- Setup-Prozesse

**Backend-Felder:**
- **Typ:** Step by Step Box
- **Titel:** z.B. "Extension installieren"
- **Inhalt:** Nummerierte Liste (mit RTE)

**Beispiel-Inhalt:**
```
Titel: TYPO3 Extension installieren

Inhalt: (Als nummerierte Liste im RTE!)
1. Extension Manager öffnen
2. "Get Extensions" klicken
3. Nach Extension suchen (z.B. "news")
4. Extension installieren
5. Cache leeren
6. Extension konfigurieren
```

**Style:** Jeder Schritt bekommt automatisch eine stylische Nummer im Kreis!

---

### 7. ⚖️ Comparison Box

**Wann verwenden?**
- Vorher/Nachher zeigen
- Richtig vs. Falsch
- Alt vs. Neu

**Backend-Felder:**
- **Typ:** Comparison Box
- **Titel:** z.B. "TypoScript Vergleich"
- **Inhalt:** "Vorher"-Seite

**Beispiel-Inhalt:**
```
Titel: Content-Variable: Alt vs. Neu

Inhalt (Vorher/Falsch):
contentMain = CONTENT
contentMain {
    table = tt_content
    renderObj =< tt_content
}
❌ Funktioniert nicht!
```

**Hinweis:** Die "Nachher"-Seite müsste man per FlexForm hinzufügen (aktuell nur Platzhalter).

---

### 8. 🏷️ Section Heading

**Wann verwenden?**
- Große Abschnitte trennen
- Sprungmarken setzen
- Inhaltsverzeichnis-Punkte

**Backend-Felder:**
- **Typ:** Section Heading
- **Titel:** z.B. "Installation & Setup"

**FlexForm-Optionen:**
- **Anker-ID:** z.B. `installation` → Erreichbar via `#installation`

---

## 🎯 Empfohlene Content-Struktur

### Beispiel: "1. Einführung" Seite

```
1. [Section Heading] TYPO3 Basics
   ↓
2. [Lern Box - Info] Was ist TYPO3?
   Content: TYPO3 ist ein Enterprise CMS...
   ↓
3. [Step by Step Box] Installation
   Content:
   1. Composer installieren
   2. TYPO3 herunterladen
   3. Setup ausführen
   ↓
4. [Command Box] Installation
   Content:
   composer create-project typo3/cms-base-distribution my-project
   ↓
5. [Quick Reference Box] System-Anforderungen
   Content: [Tabelle mit PHP-Version, MySQL, etc.]
   ↓
6. [Lern Box - Tip] Tipp für Anfänger
   Content: Nutze Docker für lokale Entwicklung!
```

---

## 🔄 Workflow

### Neue Seite im Study Guide erstellen

1. **Backend:** Neue Seite unter "Study Guide" erstellen
2. **Backend-Layout:** "TYPO3 Study Guide" auswählen
3. **Content hinzufügen:**
   - Section Heading für Hauptüberschrift
   - Mix aus Lern Box, Code Box, Step by Step
   - Command Box für CLI-Befehle
   - Quick Reference für Tabellen

### Content bearbeiten

1. Content-Element anklicken
2. **Bearbeiten** (Stift-Icon)
3. Felder ändern
4. **Speichern**
5. **Cache leeren**
6. Frontend prüfen

### Content sortieren

- **Drag & Drop:** Einfach Content-Elemente ziehen
- **Pfeile:** Hoch/Runter verschieben

---

## 💡 Best Practices

### ✅ DO's

1. **Konsistente Struktur:** Jede Seite mit Section Heading beginnen
2. **Mix verwenden:** Abwechslung zwischen Text, Code, Beispielen
3. **Lern Boxen sparsam:** Nur für wirklich wichtige Infos
4. **Code Box für Code:** Kein Code in normalen Textboxen
5. **Kurze Texte:** Lieber mehrere kleine Boxen als eine große

### ❌ DON'Ts

1. **Zu viele Farben:** Nicht jede Box als "Warning" (rot)
2. **Zu lange Code-Blöcke:** Code aufteilen in kleinere Snippets
3. **RTE bei Code:** Command Box & Code Box OHNE RTE nutzen
4. **Zu verschachtelt:** Keine Container in Containern (noch nicht verfügbar)

---

## 🎨 Verfügbare Styles

### Lern Box Typen
- **Info (blau):** Allgemeine Informationen
- **Tip (gelb):** Hilfreiche Tipps
- **Warning (rot):** Warnungen vor Fehlern
- **Success (grün):** Best Practices, Erfolge

### Icons (Bootstrap Icons)
Alle Boxen haben passende Icons automatisch:
- 💡 Lern Box: Glühbirne, Info-Circle, etc.
- 💻 Code Box: Code-Symbol
- 📦 Example Box: Box-Symbol
- 🖥️ Command Box: Terminal-Symbol
- 📊 Quick Ref: Tabellen-Symbol
- 🔢 Step by Step: Nummerierte Liste
- ⚖️ Comparison: Pfeile

---

## 🚀 Schnellstart-Beispiel

### Komplette Beispiel-Seite erstellen

**Seite:** "2. TypoScript Basics"

```markdown
1. Section Heading: "TypoScript Grundlagen"

2. Lern Box (Info):
   Titel: Was ist TypoScript?
   Inhalt: TypoScript ist die Konfigurations-Sprache von TYPO3...

3. Code Box:
   Titel: Einfaches Beispiel
   Inhalt:
   page = PAGE
   page.10 = TEXT
   page.10.value = Hello World

4. Step by Step Box:
   Titel: Erstes TypoScript erstellen
   Inhalt:
   1. Template erstellen
   2. Setup-Feld öffnen
   3. Code eingeben
   4. Speichern & Cache leeren

5. Quick Reference Box:
   Titel: Wichtige Operatoren
   Inhalt: [Tabelle mit =, <, :=, >]

6. Lern Box (Tip):
   Titel: Profi-Tipp
   Inhalt: Nutze @import statt lange Setup-Felder!

7. Command Box:
   Titel: TypoScript debuggen
   Inhalt:
   config.contentObjectExceptionHandler = 0
```

---

## 📋 Checkliste für neue Seite

- [ ] Section Heading erstellt
- [ ] Mindestens 1 Lern Box (Info/Tip)
- [ ] Code-Beispiele als Code Box
- [ ] Befehle als Command Box
- [ ] Schritt-für-Schritt als Step by Step Box
- [ ] Referenzen als Quick Reference Box
- [ ] Cache geleert
- [ ] Frontend getestet
- [ ] Mobile-Ansicht geprüft

---

**Erstellt am:** 3. November 2025
**TYPO3 Version:** 11.5 LTS
**Projekt:** Tim Steegmüllers TYPO3 Lernguide

---

## 🆘 Troubleshooting

**Problem:** Element wird nicht angezeigt
- ✅ Cache geleert?
- ✅ Element nicht versteckt?
- ✅ Richtiges Backend-Layout?
- ✅ Element in "Study Guide Content" Spalte?

**Problem:** Code wird nicht richtig dargestellt
- ✅ RTE ausgeschaltet bei Code Box / Command Box?
- ✅ HTML-Entities escaped?

**Problem:** Styles fehlen
- ✅ `yarn watch` läuft?
- ✅ CSS neu kompiliert (`npm run build`)?
- ✅ Browser-Cache geleert?

