<?php
/* @var $this AuthorController */
/* @var $dataProvider CActiveDataProvider */

$this->breadcrumbs = ['Authors'];

$this->menu = !Yii::app()->user->isGuest ? [
        ['label' => 'Create Author', 'url' => ['create']],
		['label' => 'Manage Author', 'url' => ['admin']],
	] : [];
?>

<h1>Authors</h1>

<?php $this->widget('zii.widgets.CListView', [
	'dataProvider' => $dataProvider,
	'itemView' => '_view'
]); ?>
