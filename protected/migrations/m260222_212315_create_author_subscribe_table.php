<?php

class m260222_212315_create_author_subscribe_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('author_subscribe', [
			'id' => 'pk',
			'phone' => 'varchar(20) NOT NULL',
			'author_id' => 'integer NOT NULL',
		]);

		$this->addForeignKey('fk_author_subscribe_author', 'author_subscribe', 'author_id', 'author', 'id', 'CASCADE', 'CASCADE');
		$this->createIndex('idx_author_subscribe_unique', 'author_subscribe', 'phone, author_id', true);
	}

	public function down()
	{
		$this->dropTable('author_subscribe');
	}
}
