<?php

$dictionary = array(
	'WATCHFOLDERS_TITLE_COMMENTS' => 'TITLE/COMMENTS:',
	'WATCHFOLDERS_CHECK' => 'Check',
	'WATCHFOLDERS_SCRIPT_TYPE_0' => 'Never',
	'WATCHFOLDERS_SCRIPT_TYPE_1' => 'For every new file',
	'WATCHFOLDERS_SCRIPT_TYPE_2' => 'Once (if any files were changed)',
	'WATCHFOLDERS_LOG_RUNNING' => 'running %s',
	'WATCHFOLDERS_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
