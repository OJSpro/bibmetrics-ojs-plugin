<?php

/**
 * @file plugins/generic/bibmetricsfree/BibmetricsfreePlugin.php
 *
 * Shows an article's views and downloads, from OJS's own usage statistics, on its page. OJS 3.4 and 3.5.
 * (OJS 3.3 loads BibmetricsfreePlugin.inc.php through index.php.)
 */

namespace APP\plugins\generic\bibmetricsfree;

use APP\core\Application;
use APP\core\Services;
use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;
use PKP\plugins\PluginRegistry;

class BibmetricsfreePlugin extends GenericPlugin
{
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && !Application::isUnderMaintenance() && $this->getEnabled($mainContextId)) {
            Hook::add('Templates::Article::Details', [$this, 'showFigures']);
        }
        return $success;
    }

    public function getDisplayName()
    {
        return $this->text('displayName', 'BibMetrics (free)');
    }

    public function getDescription()
    {
        return $this->text('description', 'Shows views and downloads on every article page, from the usage statistics of OJS.');
    }

    public function showFigures(string $hookName, array $args): bool
    {
        $article = $args[1]->getTemplateVars('article');
        $pro = PluginRegistry::getPlugin('generic', 'bibmetricsplugin'); // BibMetrics Pro shows its own badge
        if (!$article || ($pro && $pro->getEnabled())) {
            return false;
        }
        $service = app()->bound('publicationStats') ? app()->get('publicationStats') : Services::get('publicationStats');
        $n = $service->getTotalsByType($article->getId(), $article->getData('contextId'), null, null);
        $args[2] .= (require __DIR__ . '/figures.php')($n['abstract'], $n['pdf'] + $n['html'] + $n['other'], [
            'views' => $this->text('views', 'Views'),
            'downloads' => $this->text('downloads', 'Downloads'),
            'link' => $this->text('link', 'Article metrics by BibMetrics'),
        ]);
        return false;
    }

    /** A journal language without a translation gets the English words, never "##key##". */
    private function text(string $key, string $english): string
    {
        $text = (string) __('plugins.generic.bibmetricsfree.' . $key);
        return $text === '' || str_contains($text, 'bibmetricsfree.') ? $english : $text;
    }
}
