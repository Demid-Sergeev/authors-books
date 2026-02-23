<?php

/**
 * This is the model class for table "user".
 *
 * The followings are the available columns in table 'user':
 * @property integer $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $created_at
 * @property string $updated_at
 */
class User extends CActiveRecord
{

	public function tableName(): string
    {
		return 'user';
	}

	public function rules(): array
    {
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return [
			['name, email, password', 'required'],
			['name, email, password', 'length', 'max' => 255],
			// The following rule is used by search().
			['id, name, email, password', 'safe', 'on' => 'search'],
		];
	}

	public function relations(): array
    {
		return [];
	}

	public function attributeLabels(): array
    {
		return [
			'id' => 'ID',
			'name' => 'Имя',
			'email' => 'Email',
			'password' => 'Пароль',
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
		$criteria->compare('name', $this->name, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('password', $this->password, true);

		return new CActiveDataProvider($this, [
			'criteria'=>$criteria
		]);
	}

	public static function model($className=__CLASS__)
    {
		return parent::model($className);
	}
}
