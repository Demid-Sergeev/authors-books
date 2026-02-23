<?php
/* @var $this BookController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = ['Books'];

$this->menu = !Yii::app()->user->isGuest ? [
	['label' => 'Create Book', 'url' => ['create']],
	['label' => 'Manage Book', 'url' => ['admin']],
] : [];
?>

<h1>Books</h1>

<?php $this->widget('zii.widgets.CListView', [
	'dataProvider' => $dataProvider,
	'itemView' => '_view'
]); ?>
