# 🚀 TYPO3 Study Guide - Backend Anleitung

## ⚡ Quick Start Checklist

- [ ] `yarn watch` läuft
- [ ] Cache geleert
- [ ] Seite "TYPO3 Study Guide" angelegt
- [ ] Backend Layout zugewiesen
- [ ] Content-Elemente eingefügt

---

## 📋 Schritt 1: Vorbereitung

### 1.1 Development Server starten

```bash
cd /Users/tim/Sites/typo3
yarn watch
```

**Wichtig:** `yarn watch` muss laufen, damit CSS/JS-Änderungen kompiliert werden!

---

### 1.2 Cache leeren

**Nach jeder Änderung an TypoScript, TCA oder Templates:**

**Variante 1: Im Backend (empfohlen)**
1. Im TYPO3 Backend oben rechts auf das **⚡ Blitz-Symbol** klicken
2. **"Flush all caches"** wählen

**Variante 2: Per DDEV CLI**
```bash
ddev exec vendor/bin/typo3 cache:flush
```

**Variante 3: Install Tool**
- `https://typo3.ddev.site/typo3/install.php`
- **Important Actions > Clear all cache**

---

## 📄 Schritt 2: Seite anlegen

### 2.1 Neue Seite erstellen

1. Im Backend: **Web > Seite** Modul öffnen
2. **Rechtsklick** auf "New TYPO3 site" (Root-Seite)
3. **"Seite > Nach"** wählen
4. **Seitentitel eingeben:** `TYPO3 Study Guide`
5. **Speichern**

---

### 2.2 Backend Layout zuweisen

1. Die neu erstellte Seite **"TYPO3 Study Guide"** anklicken
2. Auf **"Seite bearbeiten"** klicken (Stift-Symbol)
3. Zum Tab **"Erscheinungsbild"** wechseln
4. **Backend Layout:** `TYPO3 Study Guide` auswählen
5. **Backend Layout (Unterseiten):** `TYPO3 Study Guide` auswählen
6. **Speichern und schließen**

---

## 🎨 Schritt 3: Content-Elemente erstellen

Jetzt fügst du Inhalte über die **neuen Content-Elemente (FCEs)** ein - **kein HTML-Code mehr nötig!**

### Wo finde ich die Content-Elemente?

1. Seite "TYPO3 Study Guide" öffnen
2. **"+ Inhalt"** Button klicken
3. Im Wizard unter **"FCE"** Tab findest du:
   - **Section Heading** (Überschriften mit Navigation)
   - **Code Box** (Code-Blöcke)
   - **Lern Box** (Info/Tipp/Warnung)
   - **Beispiel Box** (Strukturierte Beispiele)

---

### 3.1 Section Heading (Überschrift mit Anker)

**Wofür:** Hauptüberschriften für Kapitel (erscheinen automatisch in der Sidebar-Navigation)

#### So verwendest du es:

1. **"+ Inhalt"** klicken
2. **FCE > Section Heading** wählen
3. Felder ausfüllen:
   - **Überschrift:** `Basics & Installation`
   - **Anker-ID:** `section-1` (für Navigation)
4. **Speichern**

#### Beispiel-Struktur für deine Study Guide:

```
Section Heading: "Basics & Installation" → Anker-ID: section-1
Section Heading: "Backend Übersicht" → Anker-ID: section-2
Section Heading: "TypoScript Basics" → Anker-ID: section-3
Section Heading: "Fluid Templates" → Anker-ID: section-4
```

**Tipp:** Die Anker-IDs müssen zu den Links in der Navigation passen!

---

### 3.2 Code Box (Code-Blöcke mit Syntax-Highlighting)

**Wofür:** Code-Beispiele mit optionalem Titel und Syntax-Highlighting

#### Felder:

- **Header:** Titel der Code-Box (z.B. "TYPO3 Installation")
- **Bodytext:** Dein Code (wird automatisch formatiert)
- **Sprache:** Auswahl (bash, php, typoscript, html, css, javascript)

#### Beispiel 1: TYPO3 Installation

```
Header: "TYPO3 11.5 Installation"
Sprache: bash
Bodytext:
composer create-project typo3/cms-base-distribution:^11 mein-projekt
cd mein-projekt
# Setup: http://deine-domain.local
```

#### Beispiel 2: TypoScript Code

```
Header: "Basis Syntax"
Sprache: typoscript
Bodytext:
# Kommentar
page = PAGE
page {
    typeNum = 0
    meta.viewport = width=device-width
}
```

---

### 3.3 Lern Box (Info/Tipp/Warnung)

**Wofür:** Hinweise, Tipps, Warnungen visuell hervorheben

#### Felder:

- **Header:** Titel der Box (z.B. "Wichtig")
- **Bodytext:** Dein Hinweis-Text
- **Typ:** Auswahl zwischen:
  - `info` - Blaue Info-Box
  - `success` - Grüne Erfolgs-Box
  - `warning` - Gelbe Warn-Box
  - `danger` - Rote Fehler-Box

#### Beispiel: Info-Box

```
Header: "Wichtig"
Typ: info
Bodytext:
TypoScript ist KEINE Programmiersprache - nur Konfiguration!
```

#### Beispiel: Warn-Box

```
Header: "Vorsicht"
Typ: warning
Bodytext:
Cache muss nach TypoScript-Änderungen geleert werden!
```

---

### 3.4 Beispiel Box (Strukturierte Beispiele)

**Wofür:** Ordnerstrukturen, Konfigurationen übersichtlich darstellen

#### Felder:

- **Header:** Titel (z.B. "Ordnerstruktur")
- **Bodytext:** Dein Beispiel-Inhalt (kann auch pre-formatiert sein)

#### Beispiel: TYPO3 Ordnerstruktur

```
Header: "TYPO3 Ordnerstruktur"
Bodytext:
mein-projekt/
├── config/sites/       # Site Config
├── packages/           # Extensions
├── public/            # Web-Root!
├── var/               # Cache, Logs
└── vendor/            # Composer
```

---

### 3.5 Standard Text & Medien Element

**Für normalen Text** kannst du weiterhin das Standard-Element **"Text & Medien"** verwenden.

1. **"+ Inhalt"** klicken
2. **Typischer Seiteninhalt > Text & Medien**
3. Text eingeben (RTE unterstützt: fett, kursiv, Listen, Links)
4. **Speichern**

---

## 🗂️ Schritt 4: Seitenbaum aufbauen

### Empfohlene Struktur für dein TYPO3-Projekt

```
New TYPO3 site (Root)
├── 📚 TYPO3 Study Guide → Backend Layout: "TYPO3 Study Guide"
│   └── (Alle Study Guide Inhalte hier mit Section Headings)
│
├── 🏠 Startseite → Backend Layout: "Startseite" (Hero + Features)
├── 👥 Über uns → Backend Layout: "1 Spalte"
├── 📧 Kontakt → Backend Layout: "Kontakt"
└── 📝 Blog → Backend Layout: "Blog Post"
```

### Welche Seite bekommt welches Backend Layout?

| Seite | Backend Layout | Zweck |
|---|---|---|
| **TYPO3 Study Guide** | `TYPO3 Study Guide` | Lange Scroll-Seite mit Sidebar-Navigation |
| **Startseite** | `Startseite` | Hero + mehrere Content-Bereiche |
| **Über uns / Team** | `1 Spalte` | Standard Content-Seite |
| **Kontakt** | `Kontakt` oder `1 Spalte` | Kontaktformular |
| **Blog Posts** | `Blog Post` oder `1 Spalte` | Blog-Artikel |

### So weist du Backend Layouts zu:

1. **Seite öffnen** (z.B. "TYPO3 Study Guide")
2. **"Seite bearbeiten"** klicken
3. Tab **"Erscheinungsbild"** öffnen
4. **Backend Layout:** Passendes Layout wählen
5. **Backend Layout (Unterseiten):** Gleiches oder anderes Layout für Unterseiten
6. **Speichern**

---

## 📚 Schritt 5: Beispiel-Inhaltsstruktur

So könnte deine Study Guide Seite aufgebaut sein:

```
1. Section Heading: "Basics & Installation" (section-1)
   ├── Text & Medien: "TYPO3 ist ein professionelles..."
   ├── Code Box: "TYPO3 Installation" (composer Befehle)
   └── Beispiel Box: "Ordnerstruktur"

2. Section Heading: "Backend Übersicht" (section-2)
   ├── Text & Medien: "Das Backend ist in Module unterteilt"
   └── Lern Box: "Wichtigste Module" (info)

3. Section Heading: "TypoScript Basics" (section-3)
   ├── Text & Medien: "TypoScript ist die Konfigurations-Sprache..."
   ├── Lern Box: "Wichtig" (warning)
   └── Code Box: "Basis Syntax" (typoscript)

4. Section Heading: "Fluid Templates" (section-4)
   ├── Text & Medien: "Fluid ist das Template-System..."
   └── Code Box: "ViewHelpers" (html)
```

---

## 🎯 Best Practices

### Content-Struktur

- **Section Heading** für jedes Haupt-Kapitel verwenden
- **Anker-IDs durchnummerieren:** `section-1`, `section-2`, `section-3`, etc.
- **Code Boxen** für alle Code-Beispiele nutzen (bessere Lesbarkeit)
- **Lern Boxen** für wichtige Hinweise verwenden

### Backend Layout

- **Nur eine Spalte:** Das Study Guide Layout hat nur `colPos=0` (Hauptinhalt)
- **Reihenfolge:** Elemente werden von oben nach unten gerendert
- **Verschieben:** Per Drag & Drop sortieren

### Navigation

- Die **Sidebar-Navigation** wird automatisch aus den **Section Heading** Elementen generiert
- Wenn du eine **Anker-ID** vergibst, wird diese verwendet
- Ohne Anker-ID nutzt TYPO3 automatisch `section-{uid}`

---

## 🔧 Troubleshooting

### Problem: "FontAwesome icon name 'box' is not defined"

**Lösung:**
1. Cache komplett leeren (⚡ Blitz-Symbol > Flush all caches)
2. Falls das nicht hilft: Install Tool > Important Actions > Clear all cache

### Problem: Content-Elemente werden nicht angezeigt

**Lösung:**
1. `yarn watch` läuft?
2. Cache geleert?
3. Backend Layout "TYPO3 Study Guide" zugewiesen?

### Problem: Navigation zeigt keine Einträge

**Lösung:**
- Mindestens ein **Section Heading** Element erstellt?
- Cache geleert nach dem Erstellen?

### Problem: Code Box zeigt keinen Syntax-Highlight

**Lösung:**
- Sprache korrekt ausgewählt?
- `yarn watch` läuft und hat die Assets gebaut?

---

## 🚀 Nächste Schritte

1. **Inhalte erstellen:** Füge deine Study Guide Inhalte ein
2. **Testen:** Seite im Frontend aufrufen
3. **Iterieren:** Weitere Sections hinzufügen
4. **Erweitern:** Mehr Code-Beispiele, Lern-Boxen etc.

---

## 📖 Weitere Informationen

### TypoScript Dateien

- `packages/imp_base/Configuration/TypoScript/Setup/page.typoscript` - Page Config
- `packages/imp_fce/Configuration/TypoScript/Setup/fce.typoscript` - FCE Rendering

### Templates

- `packages/imp_base/Resources/Private/Frontend/Templates/StudyGuide.html` - Haupt-Template
- `packages/imp_fce/Resources/Private/Frontend/Templates/` - FCE Templates
  - `SectionHeading.html`
  - `CodeBox.html`
  - `LernBox.html`
  - `ExampleBox.html`

### Backend Konfiguration

- `packages/imp_fce/Configuration/PageTS/fce.tsconfig` - Content-Element Wizard
- `packages/imp_fce/Configuration/TCA/Overrides/201_fce.php` - TCA Definitionen
- `packages/imp_fce/Configuration/FlexForms/` - Formular-Definitionen

---

**✨ Viel Erfolg mit deinem TYPO3 Study Guide!**
