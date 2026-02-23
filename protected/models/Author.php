<?php

/**
 * This is the model class for table "author".
 *
 * The followings are the available columns in table 'author':
 * @property integer $id
 * @property string $last_name
 * @property string $first_name
 * @property string $patronymic
 * @property string $created_at
 * @property string $updated_at
 *
 */
class Author extends CActiveRecord
{

	public array $book_ids = [];

	public function tableName(): string
    {
		return 'author';
	}

	public function rules(): array
    {
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return [
			['last_name, first_name', 'required'],
			['last_name, first_name, patronymic', 'length', 'max' => 255],
			['book_ids', 'safe'],
			// The following rule is used by search().
			['id, last_name, first_name, patronymic', 'safe', 'on' => 'search'],
		];
	}

	public function relations(): array
    {
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return [
			'books' => [self::MANY_MANY, 'Book', 'author_book(author_id, book_id)'],
		];
	}

	public function attributeLabels(): array
    {
		return [
			'id' => 'ID',
			'last_name' => 'Фамилия',
			'first_name' => 'Имя',
			'patronymic' => 'Отчество',
			'book_ids' => 'Книги',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
		];
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 *
	 * Typical usecase:
	 * - Initialize the model fields with values from filter form.
	 * - Execute this method to get CActiveDataProvider instance which will filter
	 * models according to data in model fields.
	 * - Pass data provider to CGridView, CListView or any similar widget.
	 *
	 * @return CActiveDataProvider the data provider that can return the models
	 * based on the search/filter conditions.
	 */
	public function search(): CActiveDataProvider
    {
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('last_name', $this->last_name,true);
		$criteria->compare('first_name', $this->first_name,true);
		$criteria->compare('patronymic', $this->patronymic,true);

		return new CActiveDataProvider($this, [
			'criteria' => $criteria
		]);
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Author the static model class
	 */
	protected function afterFind()
    {
		parent::afterFind();

		$this->book_ids = Yii::app()->db->createCommand()
			->select('book_id')
			->from('author_book')
			->where('author_id=:id', [':id' => $this->id])
			->queryColumn();
	}

	protected function afterSave(): void
    {
		parent::afterSave();

		$this->saveBookRelations();
	}

	protected function saveBookRelations(): void
    {
		$db = Yii::app()->db;
		$db->createCommand()->delete('author_book', 'author_id=:author_id', [':author_id' => $this->id]);

		if (!empty($this->book_ids)) {
			foreach ($this->book_ids as $bookId) {
				$db->createCommand()->insert('author_book', [
					'author_id' => $this->id,
					'book_id' => (int)$bookId,
				]);
			}
		}
	}

	protected function beforeSave(): bool
    {
		if (parent::beforeSave()) {
			$now = new CDbExpression('NOW()');

			if ($this->isNewRecord) {
				$this->created_at = $now;
			}

			$this->updated_at = $now;

			return true;
		}

		return false;
	}

	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}