<?php
/* @var $this BookController */
/* @var $model Book */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', [
	'id' => 'book-form',
	'enableAjaxValidation' => false,
	'htmlOptions' => ['enctype' => 'multipart/form-data'],
]); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?= $form->errorSummary($model); ?>

	<div class="row">
		<?= $form->labelEx($model, 'title'); ?>
		<?= $form->textField($model, 'title', ['size' => 60, 'maxlength' => 255]); ?>
		<?= $form->error($model, 'title'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'year'); ?>
		<?= $form->textField($model,' year'); ?>
		<?= $form->error($model, 'year'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'description'); ?>
		<?= $form->textArea($model, 'description', ['rows' => 6, 'cols' => 50]); ?>
		<?= $form->error($model, 'description'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'isbn'); ?>
		<?= $form->textField($model, 'isbn', ['size' => 60, 'maxlength' => 255]); ?>
		<?= $form->error($model, 'isbn'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'author_ids'); ?>
		<?= $form->listBox($model, 'author_ids',
			CHtml::listData(Author::model()->findAll(['order' => 'last_name, first_name']), 'id', function($author) {
				return $author->last_name . ' ' . $author->first_name . ($author->patronymic ? ' '.$author->patronymic : '');
			}),
			['multiple' => 'multiple', 'size' => 5]
		); ?>
		<?= $form->error($model, 'author_ids'); ?>
	</div>

	<div class="row">
		<?= $form->labelEx($model, 'main_photo'); ?>
		<?= $form->fileField($model, 'main_photo', ['accept' => 'image/*']); ?>
		<?= $form->error($model, 'main_photo'); ?>
		<?php if(!$model->isNewRecord && $model->main_photo): ?>
			<div class="current-photo">
				<?= CHtml::image(Yii::app()->baseUrl . '/images/books/' . $model->main_photo, $model->title, ['style' => 'max-width:200px; margin-top:5px;']); ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="row buttons">
		<?= CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->