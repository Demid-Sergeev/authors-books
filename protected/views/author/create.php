<?php
/* @var $this AuthorController */
/* @var $model Author */

$this->breadcrumbs = [
	'Authors' => ['index'],
	'Create'
];

$this->menu = [
	['label' => 'List Author', 'url' => ['index']],
	['label'=>'Manage Author', 'url' => ['admin']]
];
?>

<h1>Create Author</h1>

<?php $this->renderPartial('_form', ['model' => $model]); ?>
