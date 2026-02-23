<?php
/* @var $this AuthorController */
/* @var $model Author */

$this->breadcrumbs = [
	'Authors' => ['index'],
	$model->id
];

$this->menu = !Yii::app()->user->isGuest ? [
	['label' => 'List Author', 'url' => ['index']],
	['label' => 'Create Author', 'url' => ['create']],
	['label' => 'Update Author', 'url' => ['update', 'id' => $model->id]],
	['label' => 'Delete Author', 'url' => '#', 'linkOptions' => ['submit' => ['delete', 'id' => $model->id], 'confirm' => 'Are you sure you want to delete this item?']],
	['label' => 'Manage Author', 'url' => ['admin']],
] : [];
?>

<h1>View Author #<?= $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', [
	'data' => $model,
	'attributes' => array_merge([
		'id',
		'last_name',
		'first_name',
		'patronymic',
		[
			'label' => 'Книги',
			'type' => 'raw',
			'value' => implode(', ', array_map(function($book) {
				return CHtml::encode($book->title);
			}, $model->books)),
		],
	], !Yii::app()->user->isGuest ? [
		'created_at',
		'updated_at',
	] : []),
]); ?>

<?php if (Yii::app()->user->isGuest): ?>
    <br />
    <a href="#" class="subscribe-link" data-author-id="<?= $model->id; ?>">Подпишись на новые книга</a>
    <br />
<?php endif; ?>
