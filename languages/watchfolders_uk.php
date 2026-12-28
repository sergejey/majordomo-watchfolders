<?php

$dictionary = array(
	'WATCHFOLDERS_TITLE_COMMENTS' => 'НАЗВА/КОМЕНТАРІ:',
	'WATCHFOLDERS_CHECK' => 'Перевірити',
	'WATCHFOLDERS_SCRIPT_TYPE_0' => 'Ніколи',
	'WATCHFOLDERS_SCRIPT_TYPE_1' => 'Для кожного нового файлу',
	'WATCHFOLDERS_SCRIPT_TYPE_2' => 'Один раз (якщо файли змінилися)',
	'WATCHFOLDERS_LOG_RUNNING' => 'запущено %s',
	'WATCHFOLDERS_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
