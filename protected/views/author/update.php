<?php
/* @var $this AuthorController */
/* @var $model Author */

$this->breadcrumbs = [
	'Authors' => ['index'],
	$model->id => ['view','id' => $model->id],
	'Update'
];

$this->menu = [
	['label' => 'List Author', 'url' => ['index']],
	['label' => 'Create Author', 'url' => ['create']],
	['label' => 'View Author', 'url' => ['view', 'id' => $model->id]],
	['label' => 'Manage Author', 'url' => ['admin']]
];
?>

<h1>Update Author <?= $model->id; ?></h1>

<?php $this->renderPartial('_form', ['model' => $model]); ?>