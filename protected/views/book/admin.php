<?php
/* @var $this BookController */
/* @var $model Book */

$this->breadcrumbs = [
	'Books' => ['index'],
	'Manage',
];

$this->menu = [
	['label' => 'List Book', 'url' => ['index']],
	['label' => 'Create Book', 'url' => ['create']],
];

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$('#book-grid').yiiGridView('update', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Books</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?= CHtml::link('Advanced Search','#', ['class' => 'search-button']); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search', ['model' => $model]); ?>
</div><!-- search-form -->

<?php $this->widget('zii.widgets.grid.CGridView', [
	'id' => 'book-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'columns' => [
		'id',
		'title',
		'year',
		'isbn',
		['class'=>'CButtonColumn']
	],
]); ?>
