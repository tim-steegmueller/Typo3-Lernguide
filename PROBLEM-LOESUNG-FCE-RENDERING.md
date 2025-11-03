# Problem & Lösung: FCE Rendering in TYPO3 11.5

## Das Problem

**Symptom:** FCE-Content-Elemente (Flexible Content Elements wie LernBox, CodeBox, ExampleBox) wurden im Frontend nicht gerendert, obwohl sie im Backend angelegt wurden.

### Fehlermeldungen
1. `Fluid parse error: The ViewHelper "<f:gettype>" could not be resolved`
2. `InvalidTemplateResourceException: The Fluid template files [.../StudyGuide/Section.html] could not be loaded`
3. Content-Elemente erschienen nicht im Frontend (nur Standard-Überschriften)

---

## Die Ursachen

### 1. **Falsche Template-Struktur**
- ❌ Templates lagen direkt in `Resources/Private/Frontend/Templates/`
- ✅ **Lösung:** Templates müssen in Unterordner `Resources/Private/Frontend/Templates/FCE/`

### 2. **Falscher TypoScript templateName**
- ❌ `templateName = ExampleBox`
- ✅ **Lösung:** `templateName = FCE/ExampleBox` (mit Unterordner-Pfad)

### 3. **Fehlender Wrapper im Layout**
- ❌ Layout hatte nur `<f:render section="Main"/>`
- ✅ **Lösung:** Layout braucht Wrapper-DIV mit Content-Element-ID:
```html
<div id="c{data.uid}" class="frame...">
    <f:render section="Main"/>
</div>
```

### 4. **Falsche TypoScript-Variable für Content**
- ❌ Manuelle `CONTENT` Definition mit `renderObj =< tt_content`
- ✅ **Lösung:** `contentMain < styles.content.get` nutzen (vordefiniert aus `fluid_styled_content`)

### 5. **Fehlende lib.contentElement Pfade**
- ❌ Pfade wurden in jedem FCE einzeln definiert
- ✅ **Lösung:** Zentral in `lib.contentElement` definieren:
```typoscript
lib.contentElement {
    templateRootPaths.10 = EXT:imp_fce/Resources/Private/Frontend/Templates/
    layoutRootPaths.10 = EXT:imp_fce/Resources/Private/Frontend/Layouts/
    partialRootPaths.10 = EXT:imp_fce/Resources/Private/Frontend/Partials/
}
```

### 6. **Falscher Fluid ViewHelper für RTE-Felder**
- ❌ `{data.bodytext -> f:format.raw()}`
- ✅ **Lösung:** `<f:format.html>{data.bodytext}</f:format.html>` (für Rich Text Editor)

### 7. **Veraltete Partials-Referenzen**
- ❌ `StudyGuide.html` referenzierte nicht existierende Partials `StudyGuide/Section`
- ✅ **Lösung:** Template vereinfachen und nur Backend-Content ausgeben

---

## Die komplette Lösung

### Dateistruktur
```
packages/imp_fce/
├── Configuration/
│   ├── TCA/Overrides/
│   │   └── 201_fce.php              # FCE-Registrierung
│   └── TypoScript/
│       ├── setup.typoscript          # Haupt-Import
│       └── Setup/
│           └── fce.typoscript        # FCE-Definitionen
├── Resources/
│   └── Private/
│       └── Frontend/
│           ├── Layouts/
│           │   └── FCEDefault.html   # Layout mit Wrapper
│           └── Templates/
│               └── FCE/              # ⚠️ Wichtig: Unterordner!
│                   ├── ExampleBox.html
│                   ├── LernBox.html
│                   ├── CodeBox.html
│                   └── ...
```

### 1. TypoScript Setup (`fce.typoscript`)
```typoscript
# Zentrale Pfade für alle FCEs
lib.contentElement {
    templateRootPaths.10 = EXT:imp_fce/Resources/Private/Frontend/Templates/
    layoutRootPaths.10 = EXT:imp_fce/Resources/Private/Frontend/Layouts/
    partialRootPaths.10 = EXT:imp_fce/Resources/Private/Frontend/Partials/
}

tt_content {
    # Example Box
    fce_examplebox =< lib.contentElement
    fce_examplebox {
        templateName = FCE/ExampleBox    # ⚠️ Mit FCE/ Prefix!
    }

    # Lern Box
    fce_lernbox =< lib.contentElement
    fce_lernbox {
        templateName = FCE/LernBox

        dataProcessing {
            1 = Imp\ImpFce\DataProcessing\FlexFormProcessor
            1 {
                options {
                    if.isTrue.field = pi_flexform
                    fieldName = pi_flexform
                }
            }
        }
    }

    # Code Box
    fce_codebox =< lib.contentElement
    fce_codebox {
        templateName = FCE/CodeBox

        dataProcessing {
            1 = Imp\ImpFce\DataProcessing\FlexFormProcessor
            1 {
                options {
                    if.isTrue.field = pi_flexform
                    fieldName = pi_flexform
                }
            }
        }
    }
}
```

### 2. Layout (`FCEDefault.html`)
```html
<html xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers" data-namespace-typo3-fluid="true">
<div id="c{data.uid}"
     class="frame{f:if(condition: data.space_before_class, then: ' frame-space-before-{data.space_before_class}')}{f:if(condition: data.space_after_class, then: ' frame-space-after-{data.space_after_class}')}">
    <f:render section="Main"/>
</div>
</html>
```

### 3. Template Beispiel (`FCE/LernBox.html`)
```html
<html
    xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers"
    f:schemaLocation="https://fluidtypo3.org/schemas/fluid-master.xsd"
    data-namespace-typo3-fluid="true">

<f:layout name="FCEDefault"/>
<f:section name="Main">
    <f:variable name="boxType">{flexform.General.type}</f:variable>
    <div class="lern-box glass-card mb-4" data-type="{boxType}">
        <div class="lern-box-header">
            <f:if condition="{boxType} == 'info'">
                <i class="bi bi-info-circle-fill text-info"></i>
                <span class="lern-box-title">Info</span>
            </f:if>
            <!-- ... weitere Typen ... -->
            <f:if condition="{data.header}">
                <span class="ms-2">{data.header}</span>
            </f:if>
        </div>
        <div class="lern-box-body">
            <f:format.html>{data.bodytext}</f:format.html>
        </div>
    </div>
</f:section>
</html>
```

### 4. Page TypoScript (`page.typoscript`)
```typoscript
page.10 {
    variables {
        # ✅ Nutze vordefiniertes Objekt von fluid_styled_content
        contentMain < styles.content.get
        contentMain.select.where = {#colPos}=0

        col1 < styles.content.get
        col1.select.where = {#colPos}=0

        col2 < styles.content.get
        col2.select.where = {#colPos}=1
    }
}
```

### 5. Template Ausgabe (`StudyGuide.html`)
```html
<html xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers" data-namespace-typo3-fluid="true">
<f:layout name="Default"/>

<f:section name="Content">
    <div class="study-guide-wrapper">
        <div class="container">
            <h1>TYPO3 Study Guide</h1>
            <p class="lead">Dein kompletter Spickzettel für TYPO3 11.5 LTS</p>

            <!-- Backend-Content mit FCEs -->
            <div class="content-wrapper mt-5">
                {contentMain -> f:format.raw()}
            </div>
        </div>
    </div>
</f:section>
</html>
```

---

## Wichtige Erkenntnisse

### ✅ DO's
1. **Templates in `/FCE/` Unterordner** legen
2. **`templateName` mit Unterordner-Pfad** verwenden (`FCE/ExampleBox`)
3. **`lib.contentElement` zentral konfigurieren** (Pfade nur einmal definieren)
4. **`styles.content.get` für Content-Variablen** nutzen (nicht manuell CONTENT-Objekt bauen)
5. **`<f:format.html>`** für RTE-Felder verwenden
6. **Layout mit Wrapper-DIV** (`id="c{data.uid}"`) verwenden
7. **Custom FlexFormProcessor** für FlexForm-Daten verwenden

### ❌ DON'Ts
1. ~~Templates direkt in `Templates/` Ordner legen~~
2. ~~`templateName` ohne Unterordner angeben~~
3. ~~`renderObj =< tt_content` manuell definieren~~
4. ~~`f:format.raw()` für RTE-Felder verwenden~~
5. ~~ViewHelper `f:gettype()` verwenden (existiert nicht)~~
6. ~~Pfade in jedem FCE einzeln definieren~~
7. ~~Nicht existierende Partials referenzieren~~

---

## Debugging-Tipps

### Problem: "FCE wird nicht gerendert"
1. **Cache leeren:** TYPO3 Backend → Blitz-Symbol → "Flush all caches"
2. **Template-Pfad prüfen:** Liegt Template in `Templates/FCE/` Unterordner?
3. **templateName prüfen:** Enthält `FCE/` Prefix?
4. **TypoScript laden:** Ist `@import 'EXT:imp_fce/...'` in `setup.typoscript`?

### Problem: "Content ist leer"
1. **ViewHelper prüfen:** `<f:format.html>` für RTE, `<f:format.raw>` für Code
2. **colPos prüfen:** Stimmt `where = {#colPos}=0` mit Backend-Layout überein?
3. **Backend-Layout:** Hat Seite das richtige Backend-Layout zugewiesen?

### Problem: "Template nicht gefunden"
1. **Dateiname prüfen:** Groß-/Kleinschreibung beachten!
2. **Pfade prüfen:** `lib.contentElement.templateRootPaths.10` definiert?
3. **Import prüfen:** `@import` in `setup.typoscript` vorhanden?

---

## Vergleich: Vorher vs. Nachher

### ❌ Vorher (funktionierte NICHT)
```typoscript
contentMain = CONTENT
contentMain {
    table = tt_content
    select {
        pidInList = this
        orderBy = sorting
        where = {#colPos}=0
    }
    renderObj =< tt_content  # ❌ Funktioniert nicht richtig
}
```

### ✅ Nachher (funktioniert!)
```typoscript
contentMain < styles.content.get  # ✅ Nutzt vordefiniertes Objekt
contentMain.select.where = {#colPos}=0
```

---

## Zusammenfassung

**Das Kernproblem war eine Kombination aus:**
1. Falscher Template-Struktur (kein `/FCE/` Unterordner)
2. Falschem TypoScript (`renderObj =< tt_content` statt `< styles.content.get`)
3. Fehlenden zentralen `lib.contentElement` Pfaden
4. Falschen Fluid ViewHelpern für RTE-Felder

**Die Lösung:** Orientierung am funktionierenden Akvardar-Projekt und Übernahme der bewährten Struktur.

---

**Erstellt am:** 3. November 2025
**TYPO3 Version:** 11.5 LTS
**Projekt:** Tim Steegmüllers TYPO3 Lernguide

