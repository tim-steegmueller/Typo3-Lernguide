<?php

namespace Imp\ImpFce\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Custom DataProcessor für QuickRefBox FlexForm mit repeatable rows
 * Parst die XML FlexForm-Struktur in ein nutzbares Array
 */
class QuickRefBoxFlexFormProcessor implements DataProcessorInterface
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

        // Parse XML FlexForm data
        $xml = simplexml_load_string($flexformXml);
        if (!$xml) {
            return $processedData;
        }

        $flexformData = [];

        // Navigate through the XML structure: data -> sheet -> language -> field
        $sheet = $xml->data->sheet;
        if ($sheet) {
            $language = $sheet->language;
            if ($language) {
                foreach ($language->field as $field) {
                    $fieldIndex = (string)$field['index'];

                    // Parse repeatable sections (rows)
                    if ($fieldIndex === 'rows') {
                        $flexformData[$fieldIndex] = $this->parseRepeatedSection($field);
                    } else {
                        // Simple field values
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
     * Parse repeatable sections (rows) with nested value[@index="row"] structure
     * Struktur: field -> el -> field -> value[@index="row"] -> el -> field -> value[@index="vDEF"]
     */
    protected function parseRepeatedSection(\SimpleXMLElement $field): array
    {
        $items = [];

        // Get the el container with all rows
        $el = $field->el;
        if (!$el) {
            return $items;
        }

        // Iterate through each row field in the repeatable section
        foreach ($el->field as $rowField) {
            $rowData = [];

            // Find the value element with index="row"
            $rowValue = null;
            foreach ($rowField->value as $value) {
                if ((string)$value['index'] === 'row') {
                    $rowValue = $value;
                    break;
                }
            }

            // If we found the row value, extract the fields (col1, col2, col3, col4)
            if ($rowValue && isset($rowValue->el)) {
                foreach ($rowValue->el->field as $colField) {
                    $fieldName = (string)$colField['index'];

                    // Get the vDEF value
                    $value = null;
                    foreach ($colField->value as $val) {
                        if ((string)$val['index'] === 'vDEF') {
                            $value = (string)$val;
                            break;
                        }
                    }

                    if ($value !== null) {
                        $rowData[$fieldName] = $value;
                    }
                }
            }

            if (!empty($rowData)) {
                $items[] = $rowData;
            }
        }

        return $items;
    }
}
