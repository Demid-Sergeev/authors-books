<?php
/* @var $this BookController */
/* @var $model Book */

$this->breadcrumbs = [
	'Books' => ['index'],
	$model->title
];

$this->menu = !Yii::app()->user->isGuest ? [
	['label' => 'List Book', 'url' => ['index']],
	['label' => 'Create Book', 'url' => ['create']],
	['label' => 'Update Book', 'url' => ['update', 'id' => $model->id]],
	['label' => 'Delete Book', 'url' => '#', 'linkOptions' => ['submit' => ['delete', 'id' => $model->id], 'confirm' => 'Are you sure you want to delete this item?']],
	['label' => 'Manage Book', 'url' => ['admin']],
] : [];
?>

<h1>View Book #<?= $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', [
	'data' => $model,
	'attributes' => array_merge([
		'id',
		'title',
		[
			'label' => 'Авторы',
			'type' => 'raw',
			'value' => implode(', ', array_map(function($author) {
				return CHtml::encode($author->last_name . ' ' . $author->first_name . ($author->patronymic ? ' ' . $author->patronymic : ''));
			}, $model->authors)),
		],
		'year',
		'description',
		'isbn',
		[
			'name' => 'main_photo',
			'type' => 'raw',
			'value' => $model->main_photo
				? CHtml::image(Yii::app()->baseUrl . '/images/books/' . $model->main_photo, $model->title, ['style' => 'max-width:300px;'])
				: null,
		],
	], !Yii::app()->user->isGuest ? [
		'created_at',
		'updated_at',
	] : []),
]); ?>