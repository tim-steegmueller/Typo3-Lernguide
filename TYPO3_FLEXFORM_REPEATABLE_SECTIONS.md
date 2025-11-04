# TYPO3 11.5 FlexForm Repeatable Sections Problem & Lösung

## Das Problem

TYPO3 11.5 Standard `FlexFormProcessor` kann **komplexe repeatable sections NICHT korrekt parsen**.

### Symptome:
- Repeatable Section Daten sind in RAW XML vorhanden
- Aber die geparsten Daten sind leer/undefined
- Template erhält nur `{flexform.fieldname}` aber nicht `{flexform.items}` Array

### Root Cause:
Die Standard-Datenprozessoren können die verschachtelte XML-Struktur nicht korrekt navigieren.

## Die XML-Struktur (TYPO3 11.5)

```xml
<field index="items">              <!-- Section definition -->
  <el index="el">                 <!-- Items container -->
    <field index="6909eaa...">    <!-- Each repeated item gets unique ID -->
      <value index="item">        <!-- WICHTIG: nested value mit index="item" -->
        <el>                      <!-- Fields container -->
          <field index="itemTitle">
            <value index="vDEF">Test-Item</value>  <!-- WICHTIG: value[@index="vDEF"] -->
          </field>
          <field index="content">
            <value index="vDEF">&lt;p&gt;Inhalt&lt;/p&gt;</value>
          </field>
          <field index="icon">
            <value index="vDEF"></value>
          </field>
        </el>
      </value>
      <value index="_TOGGLE">0</value>
    </field>
  </el>
</field>
```

## Die Lösung

### 1. Custom DataProcessor erstellen

```php
// Classes/DataProcessing/AccordionFlexFormProcessor.php
namespace Imp\ImpFce\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

class AccordionFlexFormProcessor implements DataProcessorInterface
{
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        $fieldName = $processorConfiguration['fieldName'] ?? 'pi_flexform';
        $targetName = $processorConfiguration['as'] ?? 'flexform';

        if (!isset($processedData['data'][$fieldName])) {
            return $processedData;
        }

        $flexformXml = $processedData['data'][$fieldName];
        $xml = simplexml_load_string($flexformXml);
        if (!$xml) {
            return $processedData;
        }

        $flexformData = [];

        // Navigate: data -> sheet -> language -> field
        $sheet = $xml->data->sheet;
        if ($sheet) {
            $language = $sheet->language;
            if ($language) {
                foreach ($language->field as $field) {
                    $fieldIndex = (string)$field['index'];

                    // Repeatable sections special handling
                    if ($fieldIndex === 'items') {  // or whatever field name
                        $flexformData[$fieldIndex] = $this->parseRepeatedSection($field);
                    } else {
                        $value = $field->value;
                        $flexformData[$fieldIndex] = (string)$value;
                    }
                }
            }
        }

        $processedData[$targetName] = $flexformData;
        return $processedData;
    }

    /**
     * Parse repeatable sections with nested value[@index="item"] structure
     */
    protected function parseRepeatedSection(\SimpleXMLElement $field): array
    {
        $items = [];
        $el = $field->el;
        if (!$el) {
            return $items;
        }

        foreach ($el->field as $itemField) {
            $itemData = [];

            // Find value element with index="item"
            $itemValue = null;
            foreach ($itemField->value as $value) {
                if ((string)$value['index'] === 'item') {
                    $itemValue = $value;
                    break;
                }
            }

            // Extract fields from nested structure
            if ($itemValue && isset($itemValue->el)) {
                foreach ($itemValue->el->field as $subField) {
                    $fieldName = (string)$subField['index'];

                    // Get the vDEF value
                    $value = null;
                    foreach ($subField->value as $val) {
                        if ((string)$val['index'] === 'vDEF') {
                            $value = (string)$val;
                            break;
                        }
                    }

                    if ($value !== null) {
                        $itemData[$fieldName] = $value;
                    }
                }
            }

            if (!empty($itemData)) {
                $items[] = $itemData;
            }
        }

        return $items;
    }
}
```

### 2. In TypoScript registrieren

```typoscript
tt_content {
    fce_accordion =< lib.contentElement
    fce_accordion.templateName = Accordion
    fce_accordion.dataProcessing {
        10 = Imp\ImpFce\DataProcessing\AccordionFlexFormProcessor
        10 {
            fieldName = pi_flexform
            as = flexform
        }
    }
}
```

### 3. Template verwenden

```fluid
<f:if condition="{flexform.items}">
    <f:for each="{flexform.items}" as="item">
        {item.itemTitle}
        {item.content}
        {item.icon}
    </f:for>
</f:if>
```

## Wann braucht man das?

✅ **Repeatable Sections mit mehreren Feldern** (Accordion Items, Steps, Tiles, etc.)
❌ **Single Fields** - Standard FlexFormProcessor reicht aus
❌ **Select/Checkbox Felder ohne Subsections** - Standard FlexFormProcessor reicht aus

## Debugging Tipps

1. **RAW XML anzeigen**: `{data.pi_flexform}` im Template
2. **Geparste Daten anzeigen**: `<f:debug>{flexform}</f:debug>`
3. **Vergleichen**: Wenn RAW XML gefüllt ist aber geparste Daten leer → Processor-Problem
4. **Error Logs** checken: `var/log/typo3_*.log` für Fehler im Processor

## Zusammenfassung

Das Standard FlexFormProcessor in TYPO3 11.5 kann **keine repeatable sections mit verschachtelten Strukturen** parsen.

**Lösung**: Custom DataProcessor schreiben, der:
- Die XML-Struktur korrekt navigiert
- `value[@index="item"]` finds
- `value[@index="vDEF"]` extrahiert
- Array mit Items zurückgibt
