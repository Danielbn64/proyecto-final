<?php
function controllers_autoload($classname)
{
	$directories = [
		'controllers/',
		'services/',
		'repository/',
		'entity/',
	];

	foreach ($directories as $directory) {
		$file = $directory . ucfirst($classname) . '.php';
		if (file_exists($file)){
			require_once $file;
			return;
		}
	}
}

spl_autoload_register('controllers_autoload');
