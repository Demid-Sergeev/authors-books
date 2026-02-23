<?php

/**
 * This is the model class for table "author_subscribe".
 *
 * @property integer $id
 * @property string $phone
 * @property integer $author_id
 *
 * @property Author $author
 */
class AuthorSubscribe extends CActiveRecord
{
	public function tableName(): string
    {
		return 'author_subscribe';
	}

	public function rules(): array
    {
		return [
			['phone, author_id', 'required'],
			['author_id', 'numerical', 'integerOnly' => true],
			['phone', 'length', 'max' => 20],
			['phone', 'unique', 'criteria' => [
				'condition' => 'author_id=:author_id',
				'params' => [':author_id' => $this->author_id],
			], 'message' => 'Этот номер телефона уже подписан на этого автора!'],
		];
	}

	public function relations(): array
    {
		return [
			'author' => [self::BELONGS_TO, 'Author', 'author_id'],
		];
	}

	public function attributeLabels(): array
    {
		return [
			'id' => 'ID',
			'phone' => 'Phone',
			'author_id' => 'Author',
		];
	}

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
}
