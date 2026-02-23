<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<div class="span-19">
	<div id="content">
		<?= $content; ?>
	</div><!-- content -->
</div>
<div class="span-5 last">
	<div id="sidebar">
	<?php
		$this->beginWidget('zii.widgets.CPortlet', [
			'title' => 'Operations',
		]);
		$this->widget('zii.widgets.CMenu', [
			'items' => $this->menu,
			'htmlOptions' => ['class' => 'operations'],
		]);
		$this->endWidget();
	?>
	</div><!-- sidebar -->
</div>

<?php
Yii::app()->clientScript->registerScript('subscribe-handler', "
jQuery(document).on('click', '.subscribe-link', function(e) {
	e.preventDefault();
	var authorId = jQuery(this).data('author-id');
	var phone = prompt('Enter your phone number:');
	if (phone === null || phone.trim() === '') return;
	jQuery.ajax({
		url: '" . Yii::app()->createUrl('author/subscribe') . "',
		type: 'POST',
		data: {author_id: authorId, phone: phone.trim()},
		dataType: 'json',
		success: function(response) {
			alert(response.message);
		},
		error: function() {
			alert('An error occurred. Please try again.');
		}
	});
});
", CClientScript::POS_READY);
?>
<?php $this->endContent(); ?>