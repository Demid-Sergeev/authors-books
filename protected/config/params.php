<?php

// Application-level parameters accessible via Yii::app()->params['paramName'].
// Local overrides go in params-local.php (not committed to git).
$params = [
	'adminEmail' => 'webmaster@example.com',
	'smsPilotApiKey' => 'YOUR_SMS_PILOT_API_KEY',
];

$localFile = dirname(__FILE__) . '/params-local.php';

if (file_exists($localFile)) {
	$params = CMap::mergeArray($params, require($localFile));
}

return $params;
