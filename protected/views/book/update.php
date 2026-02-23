<?php
/* @var $this BookController */
/* @var $model Book */

$this->breadcrumbs = [
	'Books' => ['index'],
	$model->title => ['view', 'id' => $model->id],
	'Update'
];

$this->menu = [
	['label' => 'List Book', 'url' => ['index']],
	['label' => 'Create Book', 'url' => ['create']],
	['label' => 'View Book', 'url' => ['view', 'id' => $model->id]],
	['label' => 'Manage Book', 'url' => ['admin']],
];
?>

<h1>Update Book <?= $model->id; ?></h1>

<?php $this->renderPartial('_form', ['model' => $model]); ?>
