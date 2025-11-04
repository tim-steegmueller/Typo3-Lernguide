<?php
namespace Imp\ImpFce\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

class FeatureChecklistFlexFormProcessor implements DataProcessorInterface
{
    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $fieldName = $processorConfiguration['fieldName'] ?? 'pi_flexform';
        $targetName = $processorConfiguration['as'] ?? 'flexform';

        if (!isset($processedData['data'][$fieldName])) {
            return $processedData;
        }

        $xml = simplexml_load_string($processedData['data'][$fieldName]);
        if (!$xml) {
            return $processedData;
        }

        $flexformData = [];
        $sheet = $xml->data->sheet;

        if ($sheet) {
            $language = $sheet->language;
            if ($language) {
                foreach ($language->field as $field) {
                    $fieldIndex = (string)$field['index'];
                    if ($fieldIndex === 'features') {
                        $flexformData[$fieldIndex] = $this->parseRepeatedSection($field);
                    } else {
                        $flexformData[$fieldIndex] = (string)$field->value;
                    }
                }
            }
        }

        $processedData[$targetName] = $flexformData;
        return $processedData;
    }

    protected function parseRepeatedSection(\SimpleXMLElement $field): array
    {
        $items = [];
        $el = $field->el;
        if (!$el) {
            return $items;
        }

        foreach ($el->field as $itemField) {
            $itemData = [];
            $itemValue = null;

            foreach ($itemField->value as $value) {
                if ((string)$value['index'] === 'item') {
                    $itemValue = $value;
                    break;
                }
            }

            if ($itemValue && isset($itemValue->el)) {
                foreach ($itemValue->el->field as $subField) {
                    $fieldName = (string)$subField['index'];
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
