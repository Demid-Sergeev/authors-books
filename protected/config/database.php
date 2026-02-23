<?php

// This is the database connection configuration.
// Local overrides go in database-local.php (not committed to git).
$config = [
	'connectionString' => 'mysql:host=localhost;dbname=testdrive',
	'emulatePrepare' => true,
	'username' => 'root',
	'password' => '',
	'charset' => 'utf8',
];

$localFile = dirname(__FILE__) . '/database-local.php';

if (file_exists($localFile)) {
	$config = CMap::mergeArray($config, require($localFile));
}

return $config;
