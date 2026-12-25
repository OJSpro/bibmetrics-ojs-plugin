<?php

/**
 * @file plugins/generic/bibmetricslite/index.php
 * OJS 3.3 starts the plugin here. OJS 3.4 and later find BibmetricslitePlugin.php by its name.
 */

require_once __DIR__ . '/BibmetricslitePlugin.inc.php';
return new BibmetricslitePlugin();
