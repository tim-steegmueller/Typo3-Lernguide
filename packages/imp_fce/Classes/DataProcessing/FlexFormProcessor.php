<?php

declare(strict_types=1);

namespace Imp\ImpFce\DataProcessing;

use TYPO3\CMS\Frontend\DataProcessing\FlexFormProcessor as CoreFlexFormProcessor;

/**
 * Legacy alias to TYPO3's FlexForm processor to keep existing TypoScript configuration working.
 */
final class FlexFormProcessor extends CoreFlexFormProcessor
{
}
