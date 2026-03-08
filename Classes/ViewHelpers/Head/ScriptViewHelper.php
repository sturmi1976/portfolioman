<?php

namespace Lanius\Portfolioman\ViewHelpers\Head;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class ScriptViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function render(): string
{
    $pageRenderer = GeneralUtility::makeInstance(PageRenderer::class);

    $content = trim((string)$this->renderChildren());

    if ($content !== '') {
        $pageRenderer->addHeaderData($content);
    }

    return '';
}
}