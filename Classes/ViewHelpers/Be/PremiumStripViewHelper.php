<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\ViewHelpers\Be;

use Nitsan\NsGoogleMap\Backend\PremiumStrip;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Service\FlexFormService;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Renders the premium strip in the Page module preview of the Google Map plugin,
 * followed by a warning when the plugin has neither selected addresses nor a
 * storage folder, because it then shows every address of the site.
 */
final class PremiumStripViewHelper extends AbstractViewHelper
{
    private const LANGUAGE_FILE = 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang.xlf:';

    protected $escapeOutput = false;

    public function render(): string
    {
        $strip = GeneralUtility::makeInstance(PremiumStrip::class)->render();
        if ($strip !== '') {
            GeneralUtility::makeInstance(PageRenderer::class)->addCssFile(PremiumStrip::STYLESHEET);
        }

        return $strip . $this->renderStorageWarning();
    }

    private function renderStorageWarning(): string
    {
        $uid = $this->resolveRecordUid();
        if ($uid <= 0) {
            return '';
        }

        $row = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tt_content')
            ->select(['pages', 'pi_flexform'], 'tt_content', ['uid' => $uid])
            ->fetchAssociative();
        if ($row === false || $this->hasStorageFolder($row) || $this->hasSelectedAddresses($row)) {
            return '';
        }

        return '<div class="alert alert-warning" role="alert">'
            . '<strong>' . $this->translate('storage.warning.headline') . '</strong><br>'
            . $this->translate('storage.warning.description')
            . '</div>';
    }

    private function resolveRecordUid(): int
    {
        $variables = $this->renderingContext->getVariableProvider();

        $record = $variables->get('record');
        if (is_object($record) && method_exists($record, 'getUid')) {
            return (int)$record->getUid();
        }

        foreach (['data', 'row'] as $name) {
            $data = $variables->get($name);
            if (is_array($data) && isset($data['uid'])) {
                return (int)$data['uid'];
            }
        }

        return (int)$variables->get('uid');
    }

    /**
     * @param array<string, mixed> $row
     */
    private function hasStorageFolder(array $row): bool
    {
        return array_sum(GeneralUtility::intExplode(',', (string)($row['pages'] ?? ''), true)) > 0;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function hasSelectedAddresses(array $row): bool
    {
        $flexForm = trim((string)($row['pi_flexform'] ?? ''));
        if ($flexForm === '') {
            return false;
        }

        $settings = GeneralUtility::makeInstance(FlexFormService::class)->convertFlexFormContentToArray($flexForm);
        $addresses = trim((string)($settings['settings']['address'] ?? ''));

        return $addresses !== '' && $addresses !== '0';
    }

    private function translate(string $key): string
    {
        $languageService = $GLOBALS['LANG'] ?? null;
        $label = $languageService instanceof LanguageService ? $languageService->sL(self::LANGUAGE_FILE . $key) : '';

        return htmlspecialchars($label);
    }
}
