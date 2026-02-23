<?php

// change the following paths if necessary
$yii=dirname(__FILE__).'/../yii/framework/yii.php';
$config=dirname(__FILE__).'/protected/config/main.php';

// debug settings: controlled via local config
// set YII_DEBUG and YII_TRACE_LEVEL in protected/config/env-local.php
$envFile=dirname(__FILE__).'/protected/config/env-local.php';
if(file_exists($envFile))
	require($envFile);

defined('YII_DEBUG') or define('YII_DEBUG',false);
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL',0);

if(YII_DEBUG)
{
	error_reporting(E_ALL);
	ini_set('display_errors','on');
}

require_once($yii);
Yii::createWebApplication($config)->run();
