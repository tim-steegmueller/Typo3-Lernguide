# 🎯 TYPO3 Spickzettel - Backend Anleitung

## 📋 Was du tun musst:

Du fügst **Content-Elemente** im Backend ein - ich habe dir **ALLE Texte** hier fertig vorbereitet zum Copy&Paste!

---

## 🚀 Schritt 1: Vorbereitung

### A) DDEV & Yarn prüfen

```bash
# Sollte bereits laufen, prüfe:
cd /Users/tim/Sites/typo3
ddev describe

# Yarn watch sollte auch laufen (für SCSS)
# Falls nicht: ddev yarn watch
```

### B) Backend öffnen

Geh zu: `https://typo3.ddev.site/typo3`

### C) Cache leeren

Oben rechts: ⚡ **"Flush all caches"**

---

## 📄 Schritt 2: Study Guide Seite öffnen

1. **Web > Seite**
2. Seite **"Study Guide"** im Seitenbaum anklicken
3. Seite sollte leer sein (nur das fancy Design)

---

## ✏️ Schritt 3: Content-Elemente einfügen

Jetzt fügst du **nacheinander** die Content-Elemente ein. Ich habe sie **kompakt** für einen Spickzettel gemacht!

### 🎨 Wie füge ich Content ein?

1. **"+Inhalt"** Button klicken (oben in der Seite)
2. **"HTML"** Element wählen (damit du die vorgefertigten HTML-Boxen einfügen kannst)
3. Text aus dieser Anleitung kopieren und in das HTML-Feld einfügen
4. **Speichern**
5. Nächstes Element einfügen

---

## 📚 CONTENT ELEMENT 1: TypoScript Basics

**Element-Typ:** HTML

**HTML-Code zum Einfügen:**

```html
<section id="typoscript" class="study-section cheat-section" data-section="typoscript">
    <div class="section-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="section-title"><i class="bi bi-code-slash"></i> TypoScript Basics</h2>
            <div class="form-check form-switch">
                <input class="form-check-input progress-check" type="checkbox" id="check-typoscript" data-section="typoscript">
                <label class="form-check-label" for="check-typoscript">Gelernt</label>
            </div>
        </div>
    </div>

    <div class="cheat-grid">
        <!-- Syntax -->
        <div class="cheat-card">
            <h4><i class="bi bi-code"></i> Syntax</h4>
            <pre class="code-mini"><code># Zuweisung
page = PAGE
page.10 = TEXT
page.10.value = Hello

# Kopieren <
page.20 < lib.menu

# Ref =<
page.30 =< lib.header</code></pre>
        </div>

        <!-- PAGE Object -->
        <div class="cheat-card">
            <h4><i class="bi bi-file-code"></i> PAGE Object</h4>
            <pre class="code-mini"><code>page = PAGE
page {
  typeNum = 0
  10 = FLUIDTEMPLATE
  10 {
    templateRootPaths.10 = EXT:...
    variables {
      content < styles.content.get
    }
  }
}</code></pre>
        </div>

        <!-- includeCSS/JS -->
        <div class="cheat-card">
            <h4><i class="bi bi-filetype-css"></i> CSS/JS</h4>
            <pre class="code-mini"><code>page.includeCSS {
  main = EXT:ext/Css/main.css
}

page.includeJSFooter {
  main = EXT:ext/Js/main.js
}</code></pre>
        </div>

        <!-- CONTENT Object -->
        <div class="cheat-card">
            <h4><i class="bi bi-layout-text-window"></i> CONTENT</h4>
            <pre class="code-mini"><code>lib.content = CONTENT
lib.content {
  table = tt_content
  select {
    orderBy = sorting
    where = {#colPos}=0
  }
}</code></pre>
        </div>

        <!-- Conditions -->
        <div class="cheat-card">
            <h4><i class="bi bi-question-circle"></i> Conditions</h4>
            <pre class="code-mini"><code>[page["uid"] == 1]
  page.10.value = Startseite
[END]

[applicationContext == "Development"]
  config.debug = 1
[END]</code></pre>
        </div>

        <!-- DataProcessing -->
        <div class="cheat-card">
            <h4><i class="bi bi-cpu"></i> DataProcessing</h4>
            <pre class="code-mini"><code>dataProcessing {
  10 = MenuProcessor
  10 {
    levels = 2
    as = mainMenu
  }

  20 = FilesProcessor
  20 {
    references.fieldName = media
    as = images
  }
}</code></pre>
        </div>
    </div>
</section>
```

---

## 📚 CONTENT ELEMENT 2: Fluid ViewHelpers

**Element-Typ:** HTML

**HTML-Code zum Einfügen:**

```html
<section id="fluid" class="study-section cheat-section" data-section="fluid">
    <div class="section-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="section-title"><i class="bi bi-droplet"></i> Fluid ViewHelpers</h2>
            <div class="form-check form-switch">
                <input class="form-check-input progress-check" type="checkbox" id="check-fluid" data-section="fluid">
                <label class="form-check-label" for="check-fluid">Gelernt</label>
            </div>
        </div>
    </div>

    <div class="cheat-grid">
        <!-- if -->
        <div class="cheat-card">
            <h4><i class="bi bi-diagram-3"></i> f:if</h4>
            <pre class="code-mini"><code>&lt;f:if condition="{var}"&gt;
  &lt;f:then&gt;TRUE&lt;/f:then&gt;
  &lt;f:else&gt;FALSE&lt;/f:else&gt;
&lt;/f:if&gt;

{f:if(condition:var, then:'yes', else:'no')}</code></pre>
        </div>

        <!-- for -->
        <div class="cheat-card">
            <h4><i class="bi bi-arrow-repeat"></i> f:for</h4>
            <pre class="code-mini"><code>&lt;f:for each="{items}" as="item"&gt;
  {item.title}
&lt;/f:for&gt;

&lt;f:for each="{items}" as="item"
       iteration="i"&gt;
  {i.index}. {item.title}
&lt;/f:for&gt;</code></pre>
        </div>

        <!-- format -->
        <div class="cheat-card">
            <h4><i class="bi bi-type"></i> f:format.*</h4>
            <pre class="code-mini"><code>{content -> f:format.raw()}
{text -> f:format.nl2br()}
{text -> f:format.crop(max:100)}
{date -> f:format.date(format:'d.m.Y')}
{num -> f:format.number(decimals:2)}</code></pre>
        </div>

        <!-- link -->
        <div class="cheat-card">
            <h4><i class="bi bi-link-45deg"></i> f:link.*</h4>
            <pre class="code-mini"><code>&lt;f:link.page pageUid="123"&gt;
  Link
&lt;/f:link.page&gt;

&lt;f:link.typolink parameter="{link}"&gt;
  Link
&lt;/f:link.typolink&gt;</code></pre>
        </div>

        <!-- image -->
        <div class="cheat-card">
            <h4><i class="bi bi-image"></i> f:image</h4>
            <pre class="code-mini"><code>&lt;f:image
  src="{image.uid}"
  alt="{image.alt}"
  width="800c"
  height="600c" /&gt;</code></pre>
        </div>

        <!-- render -->
        <div class="cheat-card">
            <h4><i class="bi bi-layout-text-window-reverse"></i> f:render</h4>
            <pre class="code-mini"><code>&lt;f:render partial="Header"
  arguments="{_all}" /&gt;

&lt;f:render section="Content" /&gt;</code></pre>
        </div>
    </div>
</section>
```

---

## 📚 CONTENT ELEMENT 3: TCA Basics

**Element-Typ:** HTML

**HTML-Code zum Einfügen:**

```html
<section id="tca" class="study-section cheat-section" data-section="tca">
    <div class="section-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="section-title"><i class="bi bi-database"></i> TCA (Table Configuration Array)</h2>
            <div class="form-check form-switch">
                <input class="form-check-input progress-check" type="checkbox" id="check-tca" data-section="tca">
                <label class="form-check-label" for="check-tca">Gelernt</label>
            </div>
        </div>
    </div>

    <div class="cheat-grid">
        <!-- ctrl -->
        <div class="cheat-card">
            <h4><i class="bi bi-gear"></i> ctrl</h4>
            <pre class="code-mini"><code>'ctrl' => [
  'title' => 'Book',
  'label' => 'title',
  'tstamp' => 'tstamp',
  'crdate' => 'crdate',
  'delete' => 'deleted',
  'enablecolumns' => [
    'disabled' => 'hidden',
  ],
]</code></pre>
        </div>

        <!-- input -->
        <div class="cheat-card">
            <h4><i class="bi bi-input-cursor-text"></i> input</h4>
            <pre class="code-mini"><code>'title' => [
  'label' => 'Titel',
  'config' => [
    'type' => 'input',
    'size' => 30,
    'eval' => 'trim,required',
  ],
]</code></pre>
        </div>

        <!-- text -->
        <div class="cheat-card">
            <h4><i class="bi bi-text-paragraph"></i> text</h4>
            <pre class="code-mini"><code>'description' => [
  'config' => [
    'type' => 'text',
    'enableRichtext' => true,
    'cols' => 40,
    'rows' => 15,
  ],
]</code></pre>
        </div>

        <!-- select -->
        <div class="cheat-card">
            <h4><i class="bi bi-list-check"></i> select</h4>
            <pre class="code-mini"><code>'category' => [
  'config' => [
    'type' => 'select',
    'renderType' => 'selectSingle',
    'items' => [
      ['Label', 'value'],
    ],
  ],
]</code></pre>
        </div>

        <!-- inline/FAL -->
        <div class="cheat-card">
            <h4><i class="bi bi-image"></i> inline (FAL)</h4>
            <pre class="code-mini"><code>'image' => [
  'config' => [
    'type' => 'inline',
    'foreign_table' => 'sys_file_reference',
    'foreign_field' => 'uid_foreign',
    'maxitems' => 1,
  ],
]</code></pre>
        </div>

        <!-- slug -->
        <div class="cheat-card">
            <h4><i class="bi bi-link"></i> slug</h4>
            <pre class="code-mini"><code>'slug' => [
  'config' => [
    'type' => 'slug',
    'generatorOptions' => [
      'fields' => ['title'],
    ],
  ],
]</code></pre>
        </div>
    </div>
</section>
```

---

## 📚 CONTENT ELEMENT 4: CLI Commands

**Element-Typ:** HTML

**HTML-Code zum Einfügen:**

```html
<section id="cli" class="study-section cheat-section" data-section="cli">
    <div class="section-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="section-title"><i class="bi bi-terminal"></i> TYPO3 CLI Commands</h2>
            <div class="form-check form-switch">
                <input class="form-check-input progress-check" type="checkbox" id="check-cli" data-section="cli">
                <label class="form-check-label" for="check-cli">Gelernt</label>
            </div>
        </div>
    </div>

    <div class="cheat-grid">
        <!-- Cache -->
        <div class="cheat-card">
            <h4><i class="bi bi-arrow-clockwise"></i> Cache</h4>
            <pre class="code-mini"><code># Cache leeren
ddev exec vendor/bin/typo3 cache:flush

# Warmup
ddev exec vendor/bin/typo3 cache:warmup</code></pre>
        </div>

        <!-- Extension -->
        <div class="cheat-card">
            <h4><i class="bi bi-puzzle"></i> Extensions</h4>
            <pre class="code-mini"><code># Setup
ddev exec vendor/bin/typo3 extension:setup

# Aktivieren
ddev exec vendor/bin/typo3 extension:activate news</code></pre>
        </div>

        <!-- Database -->
        <div class="cheat-card">
            <h4><i class="bi bi-database"></i> Database</h4>
            <pre class="code-mini"><code># Schema Update
ddev exec vendor/bin/typo3 database:updateschema

# Export
ddev export-db > backup.sql.gz</code></pre>
        </div>

        <!-- Composer -->
        <div class="cheat-card">
            <h4><i class="bi bi-box-seam"></i> Composer</h4>
            <pre class="code-mini"><code># Extension installieren
ddev composer require georgringer/news

# Update
ddev composer update</code></pre>
        </div>

        <!-- DDEV -->
        <div class="cheat-card">
            <h4><i class="bi bi-gear-wide-connected"></i> DDEV</h4>
            <pre class="code-mini"><code># Start/Stop
ddev start
ddev stop

# SSH
ddev ssh

# Logs
ddev logs</code></pre>
        </div>

        <!-- Scheduler -->
        <div class="cheat-card">
            <h4><i class="bi bi-clock"></i> Scheduler</h4>
            <pre class="code-mini"><code># Scheduler Tasks ausführen
ddev exec vendor/bin/typo3 scheduler:run</code></pre>
        </div>
    </div>
</section>
```

---

## 📚 CONTENT ELEMENT 5: File Structure

**Element-Typ:** HTML

**HTML-Code zum Einfügen:**

```html
<section id="structure" class="study-section cheat-section" data-section="structure">
    <div class="section-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="section-title"><i class="bi bi-folder2-open"></i> File Structure</h2>
            <div class="form-check form-switch">
                <input class="form-check-input progress-check" type="checkbox" id="check-structure" data-section="structure">
                <label class="form-check-label" for="check-structure">Gelernt</label>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="cheat-card">
                <h4><i class="bi bi-folder"></i> Extension Structure</h4>
                <pre class="code-mini"><code>packages/meine_ext/
├── Classes/
│   ├── Controller/
│   ├── Domain/
│   │   ├── Model/
│   │   └── Repository/
│   └── ViewHelpers/
├── Configuration/
│   ├── TCA/
│   ├── TypoScript/
│   └── PageTS/
├── Resources/
│   ├── Private/
│   │   ├── Templates/
│   │   ├── Partials/
│   │   └── Layouts/
│   └── Public/
│       ├── Css/
│       ├── Js/
│       └── Icons/
├── composer.json
├── ext_emconf.php
├── ext_localconf.php
└── ext_tables.php</code></pre>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cheat-card">
                <h4><i class="bi bi-gear"></i> Wichtige Dateien</h4>
                <table class="table table-sm table-bordered">
                    <tr>
                        <th>Datei</th>
                        <th>Zweck</th>
                    </tr>
                    <tr>
                        <td><code>composer.json</code></td>
                        <td>Dependencies</td>
                    </tr>
                    <tr>
                        <td><code>ext_emconf.php</code></td>
                        <td>Extension Meta</td>
                    </tr>
                    <tr>
                        <td><code>ext_localconf.php</code></td>
                        <td>Runtime Config</td>
                    </tr>
                    <tr>
                        <td><code>ext_tables.php</code></td>
                        <td>Backend Config</td>
                    </tr>
                    <tr>
                        <td><code>ext_tables.sql</code></td>
                        <td>Database Schema</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</section>
```

---

## 📚 CONTENT ELEMENT 6: Quick Reference

**Element-Typ:** HTML

**HTML-Code zum Einfügen:**

```html
<section id="reference" class="study-section cheat-section" data-section="reference">
    <div class="section-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="section-title"><i class="bi bi-bookmark-star"></i> Quick Reference</h2>
            <div class="form-check form-switch">
                <input class="form-check-input progress-check" type="checkbox" id="check-reference" data-section="reference">
                <label class="form-check-label" for="check-reference">Gelernt</label>
            </div>
        </div>
    </div>

    <div class="cheat-grid">
        <!-- Backend Shortcuts -->
        <div class="cheat-card">
            <h4><i class="bi bi-keyboard"></i> Backend Shortcuts</h4>
            <table class="table table-sm table-borderless m-0">
                <tr><td><kbd>Ctrl+S</kbd></td><td>Speichern</td></tr>
                <tr><td><kbd>Ctrl+Shift+S</kbd></td><td>Speichern & Schließen</td></tr>
                <tr><td><kbd>Esc</kbd></td><td>Schließen</td></tr>
                <tr><td><kbd>Ctrl+K</kbd></td><td>Schnellsuche</td></tr>
                <tr><td><kbd>Ctrl+Shift+F</kbd></td><td>Cache leeren</td></tr>
            </table>
        </div>

        <!-- Backend URLs -->
        <div class="cheat-card">
            <h4><i class="bi bi-link"></i> Backend URLs</h4>
            <pre class="code-mini"><code>/typo3          - Backend
/typo3/install  - Install Tool
/typo3/setup    - User Settings</code></pre>
        </div>

        <!-- Debugging -->
        <div class="cheat-card">
            <h4><i class="bi bi-bug"></i> Debugging</h4>
            <pre class="code-mini"><code># Debug Output
&lt;f:debug&gt;{variable}&lt;/f:debug&gt;

# PHP
\TYPO3\CMS\Core\Utility\DebugUtility::debug($var);

# SQL Queries logging
$GLOBALS['TYPO3_CONF_VARS']['SYS']['sqlDebug'] = 1;</code></pre>
        </div>

        <!-- System Info -->
        <div class="cheat-card">
            <h4><i class="bi bi-info-circle"></i> System Infos</h4>
            <pre class="code-mini"><code># TYPO3 Version
Admin Tools > Environment > PHP Info

# Site Config
config/sites/*/config.yaml

# DB Config
public/typo3conf/LocalConfiguration.php</code></pre>
        </div>

        <!-- Permissions -->
        <div class="cheat-card">
            <h4><i class="bi bi-shield-lock"></i> File Permissions</h4>
            <pre class="code-mini"><code># Ordner
chmod 755 public/typo3temp/
chmod 755 public/fileadmin/
chmod 755 var/

# Dateien
chmod 644 *.php</code></pre>
        </div>

        <!-- Important Paths -->
        <div class="cheat-card">
            <h4><i class="bi bi-signpost"></i> Wichtige Pfade</h4>
            <pre class="code-mini"><code>EXT:          - Extension Pfad
FILE:         - fileadmin Pfad
{#colPos}     - colPos in SQL
{field:uid}   - Feld-Wert</code></pre>
        </div>
    </div>
</section>
```

---

## ✅ Fertig! Was du jetzt hast:

- 🎨 **Fancy Gradient Hero** mit Buttons
- 📊 **Progress Tracker** (speichert deinen Fortschritt)
- 🌓 **Dark/Light Mode Toggle**
- 📋 **6 Spickzettel-Sections** mit kompakten Infos
- 🔍 **Suchfunktion** (funktioniert automatisch)
- 🖨️ **Druckfunktion**

---

## 🎯 Nächste Schritte:

1. Cache leeren: ⚡ **"Flush all caches"**
2. Frontend aufrufen: `https://typo3.ddev.site/study-guide`
3. Sollte jetzt **mega nice** aussehen! 🎉

**Falls was nicht passt, sag mir Bescheid!** 🚀

