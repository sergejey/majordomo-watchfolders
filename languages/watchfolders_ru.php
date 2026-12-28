<?php

$dictionary = array(
	'WATCHFOLDERS_TITLE_COMMENTS' => 'НАЗВАНИЕ/КОММЕНТАРИИ:',
	'WATCHFOLDERS_CHECK' => 'Проверить',
	'WATCHFOLDERS_SCRIPT_TYPE_0' => 'Никогда',
	'WATCHFOLDERS_SCRIPT_TYPE_1' => 'Для каждого нового файла',
	'WATCHFOLDERS_SCRIPT_TYPE_2' => 'Один раз (если файлы изменились)',
	'WATCHFOLDERS_LOG_RUNNING' => 'запущен %s',
	'WATCHFOLDERS_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
