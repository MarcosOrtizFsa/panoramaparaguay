<?php

defined('HOST') || define('HOST', getenv('PANORAMA_DB_HOST') ?: 'localhost');
defined('USU') || define('USU', getenv('PANORAMA_DB_USER') ?: 'root');
defined('CLA') || define('CLA', getenv('PANORAMA_DB_PASSWORD') !== false ? getenv('PANORAMA_DB_PASSWORD') : '');
defined('BD') || define('BD', getenv('PANORAMA_DB_NAME') ?: 'panoramaparaguay');


?>
