<?php
/* @var $this AuthorController */
/* @var $model Author */
/* @var $form CActiveForm */
?>

<div class="wide form">

<?php $form=$this->beginWidget('CActiveForm', [
	'action' => Yii::app()->createUrl($this->route),
	'method' => 'get',
]); ?>

	<div class="row">
		<?= $form->label($model, 'id'); ?>
		<?= $form->textField($model, 'id'); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'last_name'); ?>
		<?= $form->textField($model, 'last_name', ['size' => 60, 'maxlength' => 255]); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'first_name'); ?>
		<?= $form->textField($model, 'first_name', ['size' => 60, 'maxlength' => 255]); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'patronymic'); ?>
		<?= $form->textField($model, 'patronymic', ['size' => 60, 'maxlength' => 255]); ?>
	</div>

	<div class="row buttons">
		<?= CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->