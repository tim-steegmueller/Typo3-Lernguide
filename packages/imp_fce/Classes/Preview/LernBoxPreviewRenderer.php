<?php

declare(strict_types=1);

namespace Imp\ImpFce\Preview;

use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;
use TYPO3\CMS\Core\Service\FlexFormService;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Preview renderer for the Lern Box content element
 */
class LernBoxPreviewRenderer extends StandardContentPreviewRenderer
{
    /**
     * @param GridColumnItem $item
     */
    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $record = $item->getRecord();
        $out = [];

        // Get FlexForm data
        $flexFormService = GeneralUtility::makeInstance(FlexFormService::class);
        $flexFormData = $flexFormService->convertFlexFormContentToArray($record['pi_flexform'] ?? '');

        // Get box type
        $type = $flexFormData['type'] ?? 'info';
        $typeLabels = [
            'info' => '📘 Info',
            'tip' => '💡 Tipp',
            'warning' => '⚠️ Achtung',
            'success' => '✅ Best Practice'
        ];
        $typeLabel = $typeLabels[$type] ?? $type;

        // Build preview
        $out[] = '<div style="border-left: 4px solid #0078e6; padding: 10px; background: #f8f9fa; margin: 5px 0;">';
        $out[] = '<strong style="color: #0078e6;">' . htmlspecialchars($typeLabel) . '</strong>';

        // Show header if available
        if (!empty($record['header'])) {
            $out[] = '<div style="margin-top: 5px; font-weight: bold;">';
            $out[] = htmlspecialchars($record['header']);
            $out[] = '</div>';
        }

        // Show bodytext preview if available
        if (!empty($record['bodytext'])) {
            $preview = strip_tags($record['bodytext']);
            if (strlen($preview) > 200) {
                $preview = substr($preview, 0, 200) . '...';
            }
            $out[] = '<div style="margin-top: 5px; color: #666;">';
            $out[] = nl2br(htmlspecialchars($preview));
            $out[] = '</div>';
        } else {
            $out[] = '<div style="margin-top: 5px; color: #999; font-style: italic;">';
            $out[] = 'Kein Inhalt vorhanden';
            $out[] = '</div>';
        }

        $out[] = '</div>';

        return implode('', $out);
    }
}



















