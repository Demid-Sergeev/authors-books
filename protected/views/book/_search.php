<?php
/* @var $this BookController */
/* @var $model Book */
/* @var $form CActiveForm */
?>

<div class="wide form">

<?php $form = $this->beginWidget('CActiveForm', [
	'action' => Yii::app()->createUrl($this->route),
	'method' => 'get',
]); ?>

	<div class="row">
		<?= $form->label($model, 'id'); ?>
		<?= $form->textField($model, 'id'); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'title'); ?>
		<?= $form->textField($model, 'title', ['size' => 60, 'maxlength' => 255]); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'year'); ?>
		<?= $form->textField($model, 'year'); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'description'); ?>
		<?= $form->textArea($model, 'description', ['rows' => 6, 'cols' => 50]); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'isbn'); ?>
		<?= $form->textField($model, 'isbn', ['size' => 60, 'maxlength' => 255]); ?>
	</div>

	<div class="row">
		<?= $form->label($model, 'main_photo'); ?>
		<?= $form->textField($model, 'main_photo', ['size' => 60, 'maxlength' => 255]); ?>
	</div>

	<div class="row buttons">
		<?= CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->