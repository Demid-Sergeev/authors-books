<?php

class m260221_204327_create_author_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('author', [
			'id' => 'pk',
			'last_name' => 'string NOT NULL',
			'first_name' => 'string NOT NULL',
			'patronymic' => 'string DEFAULT NULL',
			'created_at' => 'datetime NOT NULL DEFAULT CURRENT_TIMESTAMP',
			'updated_at' => 'datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
		]);
	}

	public function down()
	{
		$this->dropTable('author');
	}
}