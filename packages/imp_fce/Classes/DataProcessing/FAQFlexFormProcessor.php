<?php

namespace Imp\ImpFce\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Custom DataProcessor für FAQ FlexForm mit repeatable items
 * Parst die XML FlexForm-Struktur in ein nutzbares Array
 */
class FAQFlexFormProcessor implements DataProcessorInterface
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

                    // Parse repeatable sections (faqitems)
                    if ($fieldIndex === 'faqitems') {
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
     * Parse repeatable FAQ items with nested value[@index="item"] structure
     */
    protected function parseRepeatedSection(\SimpleXMLElement $field): array
    {
        $items = [];

        // Get the el container with all items
        $el = $field->el;
        if (!$el) {
            return $items;
        }

        // Iterate through each FAQ item
        foreach ($el->field as $itemField) {
            $itemData = [];

            // Find the value element with index="item"
            $itemValue = null;
            foreach ($itemField->value as $value) {
                if ((string)$value['index'] === 'item') {
                    $itemValue = $value;
                    break;
                }
            }

            // Extract question and answer fields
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
