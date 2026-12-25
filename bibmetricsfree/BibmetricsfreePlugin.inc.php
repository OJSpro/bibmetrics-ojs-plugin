<?php

/**
 * @file plugins/generic/bibmetricsfree/BibmetricsfreePlugin.inc.php
 *
 * The same plugin for OJS 3.3, which has other class names and another statistics table.
 */

import('lib.pkp.classes.plugins.GenericPlugin');

class BibmetricsfreePlugin extends GenericPlugin
{
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && !defined('RUNNING_UPGRADE') && Config::getVar('general', 'installed') && $this->getEnabled($mainContextId)) {
            HookRegistry::register('Templates::Article::Details', [$this, 'showFigures']);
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

    public function showFigures($hookName, $args)
    {
        $article = $args[1]->getTemplateVars('article');
        if (!$article) {
            return false;
        }
        import('classes.statistics.StatisticsHelper');
        $rows = DAORegistry::getDAO('MetricsDAO')->getMetrics(METRIC_TYPE_COUNTER, [STATISTICS_DIMENSION_ASSOC_TYPE], [
            STATISTICS_DIMENSION_CONTEXT_ID => $article->getData('contextId'),
            STATISTICS_DIMENSION_SUBMISSION_ID => $article->getId(),
            STATISTICS_DIMENSION_ASSOC_TYPE => [ASSOC_TYPE_SUBMISSION, ASSOC_TYPE_SUBMISSION_FILE],
        ]);
        $n = array_column((array) $rows, 'metric', 'assoc_type');
        $args[2] .= (require __DIR__ . '/figures.php')((int) ($n[ASSOC_TYPE_SUBMISSION] ?? 0), (int) ($n[ASSOC_TYPE_SUBMISSION_FILE] ?? 0), [
            'views' => $this->text('views', 'Views'),
            'downloads' => $this->text('downloads', 'Downloads'),
            'link' => $this->text('link', 'Article metrics by BibMetrics'),
        ]);
        return false;
    }

    /** A journal language without a translation gets the English words, never "##key##". */
    private function text($key, $english)
    {
        $text = (string) __('plugins.generic.bibmetricsfree.' . $key);
        return $text === '' || strpos($text, 'bibmetricsfree.') !== false ? $english : $text;
    }
}
