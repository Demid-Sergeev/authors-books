<?php

/**
 * This is the model class for table "book".
 *
 * The followings are the available columns in table 'book':
 * @property integer $id
 * @property string $title
 * @property integer $year
 * @property string $description
 * @property string $isbn
 * @property string $main_photo
 * @property string $created_at
 * @property string $updated_at
 *
 */
class Book extends CActiveRecord
{

	public array $author_ids = [];

	public function tableName(): string
    {
		return 'book';
	}

	public function rules(): array
    {
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return [
			['title', 'required'],
			['year', 'numerical', 'integerOnly' => true],
			['title, isbn', 'length', 'max' => 255],
			['main_photo', 'file', 'types' => 'jpg, jpeg, png, gif, webp', 'maxSize' => 5 * 1024 * 1024, 'allowEmpty' => true],
			['description', 'safe'],
			['author_ids', 'safe'],
			// The following rule is used by search().
			['id, title, year, description, isbn', 'safe', 'on' => 'search'],
		];
	}

	public function relations(): array
    {
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return [
			'authors' => [self::MANY_MANY, 'Author', 'author_book(book_id, author_id)'],
		];
	}

	public function attributeLabels(): array
    {
		return [
			'id' => 'ID',
			'title' => 'Название',
			'year' => 'Год',
			'description' => 'Описание',
			'isbn' => 'ISBN',
			'main_photo' => 'Фото главной страницы',
			'author_ids' => 'Авторы',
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
		$criteria->compare('title', $this->title,true);
		$criteria->compare('year', $this->year);
		$criteria->compare('description', $this->description,true);
		$criteria->compare('isbn', $this->isbn, true);
		$criteria->compare('main_photo', $this->main_photo, true);

		return new CActiveDataProvider($this, [
			'criteria' => $criteria
		]);
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Book the static model class
	 */
	protected function afterFind()
    {
		parent::afterFind();

		$this->author_ids = Yii::app()->db->createCommand()
			->select('author_id')
			->from('author_book')
			->where('book_id=:id', [':id' => $this->id])
			->queryColumn();
	}

	protected function afterSave(): void
    {
		parent::afterSave();

		$this->saveAuthorRelations();
	}

	protected function saveAuthorRelations(): void
    {
		$db = Yii::app()->db;
		$db->createCommand()->delete('author_book', 'book_id=:book_id', [':book_id' => $this->id]);

		if (!empty($this->author_ids)) {
			foreach ($this->author_ids as $authorId) {
				$db->createCommand()->insert('author_book', [
					'book_id' => $this->id,
					'author_id' => (int)$authorId,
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
