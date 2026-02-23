<?php
/* @var $this SiteController */
/* @var $dataProvider CActiveDataProvider */

$this->pageTitle=Yii::app()->name;
?>

<h1>Книги</h1>

<?php $this->widget('zii.widgets.CListView', [
	'dataProvider'=>$dataProvider,
	'itemView'=>'/book/_view',
	'pager'=>[
		'class'=>'CLinkPager',
		'maxButtonCount'=>10,
	],
]); ?>