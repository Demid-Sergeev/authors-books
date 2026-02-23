<?php

class m260221_202506_create_user_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('user', [
			'id' => 'pk',
			'name' => 'string NOT NULL',
			'email' => 'string NOT NULL',
			'password' => 'string NOT NULL',
			'created_at' => 'datetime NOT NULL DEFAULT CURRENT_TIMESTAMP',
			'updated_at' => 'datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
		]);

		$this->createIndex('idx_user_email', 'user', 'email', true);
	}

	public function down()
	{
		$this->dropTable('user');
	}
}