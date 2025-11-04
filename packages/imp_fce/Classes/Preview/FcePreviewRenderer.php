<?php

declare(strict_types=1);

namespace Imp\ImpFce\Preview;

use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;

/**
 * Generic PreviewRenderer for FCEs with a colored left border and compact info
 */
class FcePreviewRenderer extends StandardContentPreviewRenderer
{
    /**
     * Render a compact colored preview for common FCEs (no image handling here)
     */
    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $record = $item->getRecord();
        $cType = (string)($record['CType'] ?? '');

        // Map CTypes to label and color
        $map = [
            'fce_quickrefbox'   => ['label' => '📚 Quick Reference',   'color' => '#7c3aed'], // violet
            'fce_comparisonbox' => ['label' => '⚖️ Comparison',        'color' => '#14b8a6'], // teal
            'fce_stepbystepbox' => ['label' => '🧭 Step by Step',       'color' => '#f59e0b'], // amber
            'fce_zitatelement'  => ['label' => '❝ Zitat',              'color' => '#22c55e'], // green
            'fce_accordion'     => ['label' => '▾ Accordion',          'color' => '#6366f1'], // indigo
            'fce_commandbox'    => ['label' => '⌘ Commands',           'color' => '#64748b'], // slate
            'fce_codebox'       => ['label' => '⌁ Code',               'color' => '#94a3b8'], // light slate
            'fce_examplebox'    => ['label' => '🧪 Example',           'color' => '#3b82f6'], // blue
            'fce_sectionheading'=> ['label' => '§ Section Heading',     'color' => '#0ea5e9'], // sky
        ];

        $label = $map[$cType]['label'] ?? 'FCE';
        $color = $map[$cType]['color'] ?? '#0ea5e9';

        $out = [];
        $out[] = '<div style="border-left: 4px solid ' . htmlspecialchars($color) . '; padding: 10px; background: #f8f9fa; margin: 5px 0;">';
        $out[] = '<strong style="color: ' . htmlspecialchars($color) . ';">' . htmlspecialchars($label) . '</strong>';

        // Intentionally do not re-render the record header here since TYPO3 already
        // shows the element title in the Page Module header row. Rendering it again
        // causes confusing duplication, especially for elements like Zitat.

        if (!empty($record['bodytext'])) {
            $text = strip_tags((string)$record['bodytext']);
            if (mb_strlen($text) > 140) {
                $text = mb_substr($text, 0, 140) . '…';
            }
            $out[] = '<div style="margin-top: 6px; color: #667085; line-height: 1.4;">' . nl2br(htmlspecialchars($text)) . '</div>';
        }

        $out[] = '</div>';
        return implode('', $out);
    }
}


