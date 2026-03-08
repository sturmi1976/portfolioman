<?php

declare(strict_types=1);

namespace Lanius\Portfolioman\Backend\Form;

use TYPO3\CMS\Backend\Form\Element\AbstractFormElement;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\StringUtility;

class MetaDescriptionCounterElement extends AbstractFormElement
{
    public function render(): array
    {
        $result = $this->initializeResultArray();

        $pageRenderer = GeneralUtility::makeInstance(PageRenderer::class);

        
        $pageRenderer->loadJavaScriptModule(
            '@lanius/portfolioman/counter/'
        );

        $parameterArray = $this->data['parameterArray'];
        $row = $this->data['databaseRow'];

        $fieldId = StringUtility::getUniqueId('meta-counter-');

        $itemValue = $parameterArray['itemFormElValue'];

        $fieldInformationResult = $this->renderFieldInformation();
$fieldInformationHtml = $fieldInformationResult['html'];

$result = $this->initializeResultArray();
$result = $this->mergeChildReturnIntoExistingResult($result, $fieldInformationResult, false);

$parameterArray = $this->data['parameterArray'];

$fieldId = $parameterArray['itemFormElName'];
$labelHtml = $this->renderLabel($fieldId);

        $html = [];

        $html = [];

$html[] = $labelHtml;

$html[] = '<div class="formengine-field-item">';
$html[] = $fieldInformationHtml;

        $html[] = '<textarea';
        $html[] = ' id="' . $fieldId . '"';
        $html[] = ' data-formengine-input-name="' . htmlspecialchars($parameterArray['itemFormElName']) . '"';
        $html[] = ' class="form-control t3js-formengine-textarea"';
        $html[] = ' maxlength="160"';
        $html[] = '>' . htmlspecialchars($itemValue) . '</textarea>';

        $result['html'] = implode('', $html);

        return $result;
    }
}