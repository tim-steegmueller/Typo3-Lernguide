<?php

declare(strict_types=1);

namespace Imp\ImpFce\Preview;

use TYPO3\CMS\Backend\Preview\StandardContentPreviewRenderer;
use TYPO3\CMS\Backend\View\BackendLayout\Grid\GridColumnItem;
use TYPO3\CMS\Core\Resource\FileReference;
use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Preview renderer for the Explainer Box content element
 */
class ExplainerBoxPreviewRenderer extends StandardContentPreviewRenderer
{
    /**
     * @param GridColumnItem $item
     */
    public function renderPageModulePreviewContent(GridColumnItem $item): string
    {
        $record = $item->getRecord();
        $out = [];

        // Build preview
        $out[] = '<div style="border-left: 4px solid #667eea; padding: 10px; background: #f8f9fa; margin: 5px 0;">';
        $out[] = '<strong style="color: #667eea;">📝 Explainer Box</strong>';

        // Show header if available
        if (!empty($record['header'])) {
            $out[] = '<div style="margin-top: 5px; font-weight: bold; font-size: 1.1em;">';
            $out[] = htmlspecialchars($record['header']);
            $out[] = '</div>';
        }

        // Show subheader if available
        if (!empty($record['subheader'])) {
            $out[] = '<div style="margin-top: 5px; font-style: italic; color: #888;">';
            $out[] = htmlspecialchars($record['subheader']);
            $out[] = '</div>';
        }

        // Show bodytext preview if available
        if (!empty($record['bodytext'])) {
            $preview = strip_tags($record['bodytext']);
            if (strlen($preview) > 150) {
                $preview = substr($preview, 0, 150) . '...';
            }
            $out[] = '<div style="margin-top: 8px; color: #666; line-height: 1.5;">';
            $out[] = nl2br(htmlspecialchars($preview));
            $out[] = '</div>';
        }

        // Show image preview if available
        if (!empty($record['image'])) {
            $fileRepository = GeneralUtility::makeInstance(FileRepository::class);
            try {
                $fileObjects = $fileRepository->findByRelation('tt_content', 'image', $record['uid']);
                if (!empty($fileObjects)) {
                    /** @var FileReference $fileObject */
                    $fileObject = $fileObjects[0];
                    $publicUrl = $fileObject->getPublicUrl();

                    $out[] = '<div style="margin-top: 10px; border-top: 1px solid #ddd; padding-top: 10px;">';
                    $out[] = '<div style="font-size: 0.9em; color: #888; margin-bottom: 5px;">🖼️ Bild:</div>';
                    $out[] = '<img src="' . htmlspecialchars($publicUrl) . '" alt="" style="max-width: 300px; max-height: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">';

                    if (!empty($record['imagecaption'])) {
                        $out[] = '<div style="margin-top: 5px; font-size: 0.85em; color: #888; font-style: italic;">';
                        $out[] = htmlspecialchars($record['imagecaption']);
                        $out[] = '</div>';
                    }
                    $out[] = '</div>';
                }
            } catch (\Exception $e) {
                // Silently fail if image cannot be loaded
            }
        }

        $out[] = '</div>';

        return implode('', $out);
    }
}

