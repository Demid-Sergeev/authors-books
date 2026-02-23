<?php
/* @var $this BookController */
/* @var $data Book */
?>

<div class="view">

	<b><?= CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?= CHtml::link(CHtml::encode($data->id), ['book/view', 'id' => $data->id]); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('title')); ?>:</b>
	<?= CHtml::encode($data->title); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('year')); ?>:</b>
	<?= CHtml::encode($data->year); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('description')); ?>:</b>
	<?= CHtml::encode($data->description); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('isbn')); ?>:</b>
	<?= CHtml::encode($data->isbn); ?>
	<br />

	<b>Авторы:</b>
	<?php
	$authorLinks = [];
	foreach ($data->authors as $author) {
		$authorLinks[] = CHtml::link(CHtml::encode($author->last_name . ' ' . $author->first_name), ['author/view', 'id' => $author->id]);
	}
	echo $authorLinks ? implode(', ', $authorLinks) : '—';
	?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('main_photo')); ?>:</b>
	<?= $data->main_photo ? CHtml::link($data->main_photo, Yii::app()->baseUrl . '/images/books/' . $data->main_photo, ['target' => '_blank']) : ''; ?>
	<br />

	<?php if (!Yii::app()->user->isGuest): ?>
	<b><?= CHtml::encode($data->getAttributeLabel('created_at')); ?>:</b>
	<?= CHtml::encode($data->created_at); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('updated_at')); ?>:</b>
	<?= CHtml::encode($data->updated_at); ?>
	<br />
	<?php endif; ?>

</div>