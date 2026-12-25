<?php

/**
 * @file plugins/generic/bibmetricsfree/index.php
 * OJS 3.3 starts the plugin here. OJS 3.4 and later find BibmetricsfreePlugin.php by its name.
 */

require_once __DIR__ . '/BibmetricsfreePlugin.inc.php';
return new BibmetricsfreePlugin();
