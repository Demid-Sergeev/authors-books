<?php
/* @var $this SiteController */
/* @var $years array */
/* @var $selectedYear string|null */
/* @var $dataProvider CActiveDataProvider|null */

$this->pageTitle='Отчёт по годам - '.Yii::app()->name;
?>

<h1>Отчёт по годам</h1>

<?php if($years): ?>
<ul class="nav nav-tabs">
	<?php foreach($years as $year): ?>
	<li<?php if($selectedYear==$year) echo ' class="active"'; ?>>
		<?= CHtml::link(CHtml::encode($year), ['site/report', 'year'=>$year]); ?>
	</li>
	<?php endforeach; ?>
</ul>

<?php if($selectedYear && $dataProvider): ?>
<h2>Топ-10 авторов за <?= CHtml::encode($selectedYear); ?> год</h2>
<?php if($dataProvider->totalItemCount > 0): ?>
	<?php $this->widget('zii.widgets.CListView', [
		'dataProvider'=>$dataProvider,
		'itemView'=>'/author/_view',
		'enablePagination'=>false,
	]); ?>
<?php else: ?>
	<p>Нет авторов за этот год.</p>
<?php endif; ?>
<?php endif; ?>

<?php else: ?>
<p>Нет данных.</p>
<?php endif; ?>