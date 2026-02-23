<?php

class m260221_204608_create_author_book_table extends CDbMigration
{
	public function up()
	{
		$this->createTable('author_book', [
			'id' => 'pk',
			'author_id' => 'integer NOT NULL',
			'book_id' => 'integer NOT NULL',
		]);

		$this->addForeignKey('fk_author_book_author', 'author_book', 'author_id', 'author', 'id', 'CASCADE', 'CASCADE');
		$this->addForeignKey('fk_author_book_book', 'author_book', 'book_id', 'book', 'id', 'CASCADE', 'CASCADE');
		$this->createIndex('idx_author_book_unique', 'author_book', 'author_id, book_id', true);
	}

	public function down()
	{
		$this->dropTable('author_book');
	}
}
