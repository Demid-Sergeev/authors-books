<?php
/* @var $this AuthorController */
/* @var $data Author */
?>

<div class="view">
	<b><?= CHtml::encode($data->getAttributeLabel('id')); ?>:</b>
	<?= CHtml::link(CHtml::encode($data->id), ['author/view', 'id' => $data->id]); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('last_name')); ?>:</b>
	<?= CHtml::encode($data->last_name); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('first_name')); ?>:</b>
	<?= CHtml::encode($data->first_name); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('patronymic')); ?>:</b>
	<?= CHtml::encode($data->patronymic); ?>
	<br />

	<b>Книги:</b>
	<?php
	$bookLinks = [];

	foreach ($data->books as $book) {
		$bookLinks[] = CHtml::link(CHtml::encode($book->title), ['book/view', 'id' => $book->id]);
	}

	echo $bookLinks ? implode(', ', $bookLinks) : '—';
	?>
	<br />

	<?php if (Yii::app()->user->isGuest): ?>
	<a href="#" class="subscribe-link" data-author-id="<?= $data->id; ?>">Подпишись на новые книга</a>
	<br />
	<?php endif; ?>

	<?php if (!Yii::app()->user->isGuest): ?>
	<b><?= CHtml::encode($data->getAttributeLabel('created_at')); ?>:</b>
	<?= CHtml::encode($data->created_at); ?>
	<br />

	<b><?= CHtml::encode($data->getAttributeLabel('updated_at')); ?>:</b>
	<?= CHtml::encode($data->updated_at); ?>
	<br />
	<?php endif; ?>
</div>