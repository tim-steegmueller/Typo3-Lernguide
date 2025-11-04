# 🔧 FCE Troubleshooting Guide - TYPO3 11.5

Komplette Checkliste zum Debuggen von Custom Content Elements (FCEs)

---

## 🚨 Problem: FCE wird NICHT angezeigt

### ✅ **Checkliste 1: Ist das FCE überhaupt registriert?**

#### Backend prüfen:
1. **Content-Element-Wizard öffnen** (+ Button im Seitenmodul)
2. **Suche dein FCE** unter "FCE" Kategorie
3. ❌ **Nicht sichtbar?** → Gehe zu Checkliste 2

#### Code prüfen:
```php
// packages/imp_fce/Configuration/TCA/Overrides/201_fce.php
$fces = [
    'fce_deinname' => [
        'description' => 'Dein FCE Name',
        'icon' => 'dein-icon',
        // ...
    ]
];
```

✅ **Ist dein FCE im Array?**

---

### ✅ **Checkliste 2: PageTS Wizard-Eintrag vorhanden?**

```typoscript
// packages/imp_fce/Configuration/PageTS/fce.tsconfig
mod.wizards.newContentElement.wizardItems.fce {
  elements {
    fce_deinname {
      iconIdentifier = dein-icon
      title = Dein FCE Name
      description = Beschreibung
      tt_content_defValues {
        CType = fce_deinname
      }
    }
  }
  show := addToList(fce_deinname)  // ← WICHTIG!
}
```

❌ **Fehlt der Eintrag?** → Hinzufügen!  
❌ **Nicht in `show := addToList(...)`?** → Ergänzen!

**Nach Änderung:**
```bash
ddev exec ./vendor/bin/typo3 cache:flush
```

---

### ✅ **Checkliste 3: TypoScript-Rendering konfiguriert?**

```typoscript
// packages/imp_fce/Configuration/TypoScript/Setup/fce.typoscript
tt_content {
    fce_deinname =< lib.contentElement
    fce_deinname.templateName = DeinName
}
```

✅ **Ist dein FCE registriert?**  
✅ **Stimmt der `templateName` mit der Datei überein?** (Case-sensitive!)

---

### ✅ **Checkliste 4: Template-Datei existiert?**

```bash
# Pfad prüfen:
packages/imp_fce/Resources/Private/Frontend/Templates/FCE/DeinName.html
```

✅ **Datei existiert?**  
✅ **Name stimmt EXAKT mit templateName überein?** (Groß-/Kleinschreibung!)

---

## 🎨 Problem: FCE wird angezeigt aber OHNE Styling

### ✅ **Checkliste 5: CSS-Klassen im Template?**

```html
<!-- Template prüfen -->
<div class="dein-fce-box glass-card mb-4">
  <!-- Inhalt -->
</div>
```

✅ **CSS-Klasse vorhanden?**

---

### ✅ **Checkliste 6: Styles im SCSS definiert?**

```scss
// packages/imp_base/Resources/Private/Scss/studyguide.scss
.dein-fce-box {
  background: #f8f9fa;
  padding: 2rem;
  border-radius: 12px;
}
```

✅ **Styles vorhanden?**

**Dann kompilieren:**
```bash
npm run build
# oder
yarn build
```

---

### ✅ **Checkliste 7: CSS korrekt geladen?**

**Im Browser:**
1. **F12** → DevTools öffnen
2. **Elements/Inspector** Tab
3. Dein FCE-Element suchen
4. **Computed Styles** checken

❌ **Styles nicht da?** → CSS nicht geladen oder falsch kompiliert

**Lösung:**
```bash
# SCSS neu kompilieren
npm run build

# Cache leeren
ddev exec ./vendor/bin/typo3 cache:flush

# Browser Hard-Refresh
Cmd+Shift+R (Mac) oder Ctrl+Shift+R (Windows)
```

---

## 📝 Problem: FlexForm-Daten werden NICHT angezeigt

### ✅ **Checkliste 8: FlexFormProcessor konfiguriert?**

```typoscript
// TypoScript prüfen
tt_content.fce_deinname {
    dataProcessing {
        10 = TYPO3\CMS\Frontend\DataProcessing\FlexFormProcessor
        10 {
            fieldName = pi_flexform
            as = flexform
        }
    }
}
```

❌ **Fehlt der Processor?** → Hinzufügen!

---

### ✅ **Checkliste 9: FlexForm korrekt registriert?**

```php
// TCA prüfen (201_fce.php)
'fce_deinname' => [
    'flexform' => 'FILE:EXT:imp_fce/Configuration/FlexForms/deinname.xml',
    // ...
]
```

✅ **FlexForm-Pfad korrekt?**  
✅ **XML-Datei existiert?**

**Dann TCA neu laden:**
```bash
ddev exec ./vendor/bin/typo3 cache:flush
```

---

### ✅ **Checkliste 10: FlexForm-Daten im Template richtig abgerufen?**

```html
<!-- RICHTIG (nach FlexFormProcessor): -->
{flexform.deinFeld}
{flexform.items}

<!-- FALSCH: -->
{flexForm.deinFeld}  ← Großbuchstabe!
{data.pi_flexform}   ← Rohdaten, nicht verarbeitet
```

**FlexForm-Struktur prüfen:**
```xml
<!-- FlexForm XML -->
<el>
  <deinFeld>  ← Genau dieser Name!
    <label>Dein Feld</label>
    <config>...</config>
  </deinFeld>
</el>
```

**Im Template dann:**
```html
{flexform.deinFeld}
```

---

## 🖼️ Problem: Bilder werden NICHT angezeigt

### ✅ **Checkliste 11: FilesProcessor konfiguriert?**

```typoscript
tt_content.fce_deinname {
    dataProcessing {
        20 = TYPO3\CMS\Frontend\DataProcessing\FilesProcessor
        20 {
            references.fieldName = image  // oder 'assets'
            as = images
        }
    }
}
```

❌ **Fehlt?** → Hinzufügen!

---

### ✅ **Checkliste 12: Bild-Feld in TCA konfiguriert?**

```php
// TCA
'items' => '
    --div--;Allgemein,
        image;Bild,  // ← Bild-Feld aktiviert?
'
```

---

### ✅ **Checkliste 13: Richtige Fluid-Syntax für Bilder?**

```html
<!-- RICHTIG (nach FilesProcessor): -->
<f:if condition="{images}">
  <f:for each="{images}" as="image">
    <f:image image="{image}" maxWidth="1200" alt="{image.properties.alternative}" />
  </f:for>
</f:if>

<!-- FALSCH: -->
<img src="{f:uri.image(image:data.image)}" />  ← data.image ist nur eine UID!
```

---

## 🎯 Problem: Accordion/Sections zeigen keine Einträge

### ✅ **Checkliste 14: Section-Tag im FlexForm?**

```xml
<items>
  <title>Accordion Items</title>
  <type>array</type>
  <section>1</section>  ← WICHTIG!
  <el>
    <item>
      <!-- Felder -->
    </item>
  </el>
</items>
```

✅ **`<section>1</section>` vorhanden?**

---

### ✅ **Checkliste 15: Template nutzt {flexform.items}?**

```html
<f:if condition="{flexform.items}">
  <f:for each="{flexform.items}" as="item">
    {item.title}
    {item.content}
  </f:for>
</f:if>
```

---

## 📋 Problem: Backend-Vorschau fehlt oder ist leer

### ✅ **Checkliste 16: PreviewRenderer registriert?**

```php
// TCA
'fce_deinname' => [
    'previewRenderer' => \Imp\ImpFce\Preview\DeinNamePreviewRenderer::class,
    // ...
]
```

---

### ✅ **Checkliste 17: PreviewRenderer-Klasse existiert?**

```php
// packages/imp_fce/Classes/Preview/DeinNamePreviewRenderer.php
<?php
namespace Imp\ImpFce\Preview;

use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;

class DeinNamePreviewRenderer extends StandardContentPreviewRenderer
{
    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $record = $item->getRecord();
        // Preview-HTML zurückgeben
        return '<div>Preview</div>';
    }
}
```

**Nach Änderung:**
```bash
ddev exec ./vendor/bin/typo3 cache:flush
# Backend neu laden (F5)
```

---

## ⚡ Problem: Fehler "Data structure identifier must be set"

### ✅ **Checkliste 18: FlexForm-Registrierung korrekt?**

```php
// RICHTIG:
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
    'fce_deinname',  // ← CType verwenden!
    'FILE:EXT:imp_fce/Configuration/FlexForms/deinname.xml'
);

// FALSCH:
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
    '*',  // ← Nicht '*' verwenden!
    'FILE:EXT:imp_fce/Configuration/FlexForms/deinname.xml',
    'fce_deinname'
);
```

---

## 🎨 Problem: Container/Grid-Layout funktioniert nicht

### ✅ **Checkliste 19: Container Extension installiert?**

```bash
ddev exec composer show | grep container
```

✅ **`b13/container` vorhanden?**

---

### ✅ **Checkliste 20: ContainerProcessor konfiguriert?**

```typoscript
tt_content.ce_cols_2 {
    dataProcessing {
        100 = B13\Container\DataProcessing\ContainerProcessor
    }
}
```

---

## 🔍 Allgemeine Debug-Tipps

### **1. Cache immer leeren!**
```bash
ddev exec ./vendor/bin/typo3 cache:flush
```

### **2. Browser-Cache leeren!**
```
Cmd+Shift+R (Mac)
Ctrl+Shift+R (Windows)
```

### **3. TYPO3 Debug-Modus aktivieren:**
```php
// public/typo3conf/LocalConfiguration.php
'BE' => [
    'debug' => true,
],
'FE' => [
    'debug' => true,
],
```

### **4. Fluid-Variablen ausgeben:**
```html
<!-- Im Template debuggen -->
<f:debug>{_all}</f:debug>
<f:debug>{flexform}</f:debug>
<f:debug>{data}</f:debug>
```

### **5. Browser DevTools nutzen:**
```
F12 → Console Tab
→ Schau nach JavaScript-Fehlern
→ Network Tab → CSS geladen?
```

---

## 📚 Häufige Fehlerquellen - Quick Reference

| Symptom | Wahrscheinliche Ursache | Lösung |
|---------|------------------------|--------|
| FCE nicht im Wizard | PageTS fehlt | `fce.tsconfig` prüfen |
| FCE zeigt nur Platzhalter | TypoScript fehlt | `fce.typoscript` prüfen |
| FlexForm-Daten leer | Kein Processor | FlexFormProcessor hinzufügen |
| Bilder zeigen Fehler | Kein FilesProcessor | FilesProcessor hinzufügen |
| Styles fehlen | CSS nicht kompiliert | `npm run build` |
| FlexForm-Fehler | Falsche Registrierung | `addPiFlexFormValue` Parameter prüfen |
| Backend-Vorschau leer | Kein PreviewRenderer | PreviewRenderer registrieren |
| Container leer | Kein ContainerProcessor | ContainerProcessor hinzufügen |

---

## 🎯 Die goldene Regel: 4-Stufen-Check

Jedes FCE braucht **alle 4 Stufen**:

```
1. TCA (Konfiguration)          ✅ packages/imp_fce/Configuration/TCA/Overrides/201_fce.php
   ↓
2. PageTS (Backend-Wizard)      ✅ packages/imp_fce/Configuration/PageTS/fce.tsconfig
   ↓
3. TypoScript (Rendering)       ✅ packages/imp_fce/Configuration/TypoScript/Setup/fce.typoscript
   ↓
4. Template (HTML-Ausgabe)      ✅ packages/imp_fce/Resources/Private/Frontend/Templates/FCE/
```

**Fehlt EINE Stufe?** → FCE funktioniert nicht!

---

## 🛠️ Komplette FCE-Checkliste (Copy & Paste)

**Wenn du ein neues FCE erstellst, checke ab:**

- [ ] TCA-Eintrag in `201_fce.php` vorhanden
- [ ] PageTS-Eintrag in `fce.tsconfig` vorhanden
- [ ] PageTS: FCE in `show := addToList(...)` eingetragen
- [ ] TypoScript-Rendering in `fce.typoscript` vorhanden
- [ ] Template-Datei existiert (exakter Name!)
- [ ] FlexForm (falls nötig) erstellt
- [ ] FlexFormProcessor (falls FlexForm) im TypoScript
- [ ] FilesProcessor (falls Bilder) im TypoScript
- [ ] SCSS-Styles definiert
- [ ] CSS kompiliert (`npm run build`)
- [ ] Cache geleert (`cache:flush`)
- [ ] PreviewRenderer (optional) registriert

---

## 🔥 Schnelle Fixes für häufige Probleme

### **Problem: "Kein Inhalt wird angezeigt"**
```bash
# 1. Cache leeren
ddev exec ./vendor/bin/typo3 cache:flush

# 2. CSS neu kompilieren
npm run build

# 3. Browser Hard-Reload
Cmd+Shift+R
```

---

### **Problem: FlexForm-Daten fehlen**
```typoscript
# In fce.typoscript hinzufügen:
fce_deinname {
    dataProcessing {
        10 = TYPO3\CMS\Frontend\DataProcessing\FlexFormProcessor
        10 {
            fieldName = pi_flexform
            as = flexform
        }
    }
}
```

---

### **Problem: Bild-Fehler "integer given"**
```typoscript
# FilesProcessor hinzufügen:
fce_deinname {
    dataProcessing {
        20 = TYPO3\CMS\Frontend\DataProcessing\FilesProcessor
        20 {
            references.fieldName = image
            as = images
        }
    }
}
```

**Template dann:**
```html
<f:for each="{images}" as="image">
  <f:image image="{image}" maxWidth="1200" />
</f:for>
```

---

## 🎓 Pro-Tipps

### **Tipp 1: Immer mit einfachem FCE starten**
```html
<!-- Minimales Test-Template -->
<div class="test-box">
  <h3>TEST: {data.header}</h3>
  <div>{data.bodytext -> f:format.raw()}</div>
</div>
```

Funktioniert das? → Dann Schritt für Schritt erweitern!

---

### **Tipp 2: Debug-Output nutzen**
```html
<!-- Alle Variablen anzeigen -->
<f:debug>{_all}</f:debug>

<!-- Specific Variable -->
<f:debug title="FlexForm Data">{flexform}</f:debug>
```

---

### **Tipp 3: TYPO3 Extension-Namen sind case-sensitive!**
```
✅ EXT:imp_fce/...
❌ EXT:Imp_Fce/...
❌ EXT:IMP_FCE/...
```

---

### **Tipp 4: Nach JEDER Änderung:**
```bash
# Immer ausführen:
ddev exec ./vendor/bin/typo3 cache:flush
```

TYPO3 cached **ALLES** aggressiv!

---

## 📞 Wenn nichts hilft...

### **Letzte Rettung: Complete Reset**
```bash
# 1. Alle Caches löschen
rm -rf var/cache/*
ddev exec ./vendor/bin/typo3 cache:flush

# 2. CSS komplett neu
rm -rf packages/imp_base/Resources/Public/Css/*
npm run build

# 3. TYPO3 neu starten
ddev restart

# 4. Browser komplett neu starten
```

---

## ✅ Erfolgs-Checklist

**Dein FCE funktioniert wenn:**
- ✅ Im Backend-Wizard sichtbar
- ✅ Kann angelegt werden (kein Fehler)
- ✅ Zeigt Preview im Backend
- ✅ Wird im Frontend gerendert
- ✅ Styles werden angewendet
- ✅ FlexForm-Daten erscheinen
- ✅ Bilder werden angezeigt (falls vorhanden)

---

## 📚 Nützliche Commands

```bash
# Cache leeren
ddev exec ./vendor/bin/typo3 cache:flush

# CSS kompilieren
npm run build
yarn build

# CSS live-watch
npm run watch
yarn watch

# Extension-Liste
ddev exec composer show

# TCA neu laden (nach TCA-Änderungen)
ddev exec ./vendor/bin/typo3 cache:flush --group=system

# Container neu starten
ddev restart
```

---

**💡 Merke:** Die meisten FCE-Probleme entstehen durch **vergessene DataProcessors** oder **nicht geleerten Cache**!

**Happy Debugging!** 🚀

