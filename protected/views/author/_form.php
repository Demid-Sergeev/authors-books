<?php
/* @var $this AuthorController */
/* @var $model Author */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form = $this->beginWidget('CActiveForm', [
	'id' => 'author-form',
	// Please note: When you enable ajax validation, make sure the corresponding
	// controller action is handling ajax validation correctly.
	// There is a call to performAjaxValidation() commented in generated controller code.
	// See class documentation of CActiveForm for details on this.
	'enableAjaxValidation' => false,
]); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?= $form->errorSummary($model); ?>

	<div class="row">
		<?= $form->labelEx($model, 'last_name'); ?>
		<?= $form->textField($model, 'last_name', ['size' => 60, 'maxlength' => 255]); ?>
		<?= $form->error($model, 'last_name'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'first_name'); ?>
		<?= $form->textField($model, 'first_name', ['size' => 60, 'maxlength' => 255]); ?>
		<?= $form->error($model, 'first_name'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'patronymic'); ?>
		<?= $form->textField($model, 'patronymic', ['size' => 60, 'maxlength' => 255]); ?>
		<?= $form->error($model, 'patronymic'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'book_ids'); ?>
		<?= $form->listBox($model, 'book_ids',
			CHtml::listData(Book::model()->findAll(['order' => 'title']), 'id', 'title'),
			['multiple' => 'multiple', 'size' => 5]
		); ?>
		<?= $form->error($model, 'book_ids'); ?>
	</div>

	<div class="row buttons">
		<?= CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->