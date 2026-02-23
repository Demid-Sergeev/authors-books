<?php

class m260221_203921_create_book_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('book', [
			'id' => 'pk',
			'title' => 'string NOT NULL',
			'year' => 'smallint DEFAULT NULL',
			'description' => 'text DEFAULT NULL',
			'isbn' => 'string DEFAULT NULL',
			'main_photo' => 'string DEFAULT NULL',
			'created_at' => 'datetime NOT NULL DEFAULT CURRENT_TIMESTAMP',
			'updated_at' => 'datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
		]);

		$this->createIndex('idx_book_isbn', 'book', 'isbn', true);
	}

	public function down()
	{
		$this->dropTable('book');
	}
}