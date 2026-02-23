<?php

// This is the configuration for yiic console application.
// Any writable CConsoleApplication properties can be configured here.
$config = [
	'basePath' => dirname(__FILE__).DIRECTORY_SEPARATOR.'..',
	'name' => 'My Console Application',

	// autoloading model and component classes
	'import' => [
		'application.models.*',
		'application.components.*',
		'application.repositories.*',
	],

	// preloading 'log' component
	'preload' => ['log'],

	// application components
	'components' => [
		// database settings are configured in database.php
		'db' => require(dirname(__FILE__) . '/database.php'),

		'log' => [
			'class' => 'CLogRouter',
			'routes' => [
				['class'=>'CFileLogRoute', 'levels'=>'error, warning, info'],
			],
		],

	],
];

// Apply local overrides (not committed to git).
$localFile = dirname(__FILE__) . '/console-local.php';

if (file_exists($localFile)) {
	$config = CMap::mergeArray($config, require($localFile));
}

return $config;
