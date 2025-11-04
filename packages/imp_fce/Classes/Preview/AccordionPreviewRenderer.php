<?php

declare(strict_types=1);

namespace Imp\ImpFce\Preview;

use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\Routing\UriBuilder as BackendUriBuilder;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Service\FlexFormService;

/**
 * Preview renderer for Accordion FCE: lists item titles and provides edit link
 */
class AccordionPreviewRenderer extends StandardContentPreviewRenderer
{
    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $record = $item->getRecord();

        $out = [];
        $out[] = '<div style="border-left: 4px solid #6366f1; padding: 10px; background: #f8f9fa; margin: 5px 0;">';
        $out[] = '<strong style="color: #6366f1;">▾ Accordion</strong>';

        // Extract item titles from FlexForm
        $titles = [];
        $total = 0;
        $xml = (string)($record['pi_flexform'] ?? '');
        if ($xml !== '') {
            /** @var FlexFormService $flexService */
            $flexService = GeneralUtility::makeInstance(FlexFormService::class);
            $data = $flexService->convertFlexFormContentToArray($xml);
            $sections = $data['items'] ?? [];
            if (is_array($sections)) {
                foreach ($sections as $sectionKey => $sectionValue) {
                    // Section entries are arrays keyed by something like 'item'
                    if (is_array($sectionValue)) {
                        foreach ($sectionValue as $entry) {
                            $total++;
                            $title = trim((string)($entry['itemTitle'] ?? ''));
                            if ($title === '') {
                                $title = 'Item ' . $total;
                            }
                            if (count($titles) < 5) {
                                $titles[] = $title;
                            }
                        }
                    }
                }
            }
        }

        // Count
        $out[] = '<div style="margin-top: 6px; color: #667085;">' . htmlspecialchars((string)$total) . ' Item' . ($total === 1 ? '' : 's') . '</div>';

        // List up to 5 titles
        if (!empty($titles)) {
            $out[] = '<ul style="margin: 6px 0 0; padding-left: 18px; color: #475467;">';
            foreach ($titles as $t) {
                $out[] = '<li>' . htmlspecialchars($t) . '</li>';
            }
            if ($total > count($titles)) {
                $out[] = '<li style="list-style: none; color: #98a2b3;">… und ' . htmlspecialchars((string)($total - count($titles))) . ' weitere</li>';
            }
            $out[] = '</ul>';
        } else {
            $out[] = '<div style="margin-top: 6px; color: #98a2b3; font-style: italic;">Keine Items konfiguriert</div>';
        }

        // Edit button (TYPO3 v11: use Backend UriBuilder)
        /** @var BackendUriBuilder $uriBuilder */
        $uriBuilder = GeneralUtility::makeInstance(BackendUriBuilder::class);
        $returnUrl = (string)$uriBuilder->buildUriFromRoute('web_layout', ['id' => $record['pid']]);
        $editUrl = (string)$uriBuilder->buildUriFromRoute('record_edit', [
            'edit' => ['tt_content' => [$record['uid'] => 'edit']],
            'returnUrl' => $returnUrl,
        ]);
        $out[] = '<div style="margin-top: 8px;">'
            . '<a href="' . htmlspecialchars($editUrl) . '" '
            . 'class="btn btn-sm btn-primary" '
            . 'style="background:#6366f1;border-color:#6366f1;">Bearbeiten</a>'
            . '</div>';

        $out[] = '</div>';
        return implode('', $out);
    }
}


