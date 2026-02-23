<?php
/* @var $this BookController */
/* @var $model Book */

$this->breadcrumbs = [
	'Books' => ['index'],
	'Create',
];

$this->menu = [
	['label' => 'List Book', 'url' => ['index']],
	['label' => 'Manage Book', 'url' => ['admin']],
];
?>

<h1>Create Book</h1>

<?php $this->renderPartial('_form', ['model'=>$model]); ?>
