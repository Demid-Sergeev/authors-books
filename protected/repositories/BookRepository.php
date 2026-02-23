<?php

/**
 * BookRepository handles data access operations for the Book model.
 */
class BookRepository
{
	const string PHOTO_DIR = '/images/books/';

	/**
	 * Finds a Book by primary key.
	 * @param integer $id the ID of the model to be loaded
	 * @return Book the loaded model
	 * @throws CHttpException if the model is not found
	 */
	public function findById(int $id): Book
    {
		$model = Book::model()->findByPk($id);

		if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

		return $model;
	}

	/**
	 * Returns a data provider for listing all books.
	 * @return CActiveDataProvider
	 */
	public function getAll(): CActiveDataProvider
    {
		return new CActiveDataProvider('Book');
	}

	/**
	 * Returns a data provider for the latest books with pagination.
	 * @param integer $pageSize number of items per page
	 * @return CActiveDataProvider
	 */
	public function getLatest(int $pageSize = 10): CActiveDataProvider
    {
		return new CActiveDataProvider('Book', [
			'pagination' => [
				'pageSize' => $pageSize,
			],
			'sort' => [
				'defaultOrder' => 'created_at DESC',
			],
		]);
	}

	/**
	 * Returns a list of distinct years from books.
	 * @return array
	 */
	public function getDistinctYears(): array
    {
		return Yii::app()->db->createCommand()
			->selectDistinct('year')
			->from('book')
			->where('year IS NOT NULL')
			->order('year DESC')
			->queryColumn();
	}

	/**
	 * Returns a search model with attributes applied from the given data.
	 * @param array|null $attributes search attributes to apply
	 * @return Book the search model
	 */
	public function getSearchModel(array $attributes = null): Book
    {
		$model = new Book('search');
		$model->unsetAttributes();

		if ($attributes !== null) {
            $model->attributes = $attributes;
        }

		return $model;
	}

	/**
	 * Saves a Book model with the given attributes, author IDs, and optional photo upload.
	 * @param Book $model the model to save
	 * @param array $attributes the attributes to set
	 * @param array $authorIds the author IDs to associate
	 * @param CUploadedFile|null $uploadedFile the uploaded photo file
	 * @param string|null $oldPhoto the previous photo filename (for updates)
	 * @return boolean whether the save was successful
	 */
	public function save(Book $model, array $attributes, array $authorIds = [], CUploadedFile $uploadedFile = null, string $oldPhoto = null): bool
    {
		$model->attributes = $attributes;
		$model->author_ids = $authorIds;
		$fileName = null;

		if ($uploadedFile !== null) {
			$fileName = uniqid() . '.' . $uploadedFile->getExtensionName();
			$model->main_photo = $fileName;
		} elseif ($oldPhoto !== null) {
			$model->main_photo = $oldPhoto;
		}

		if ($model->save()) {
			if ($uploadedFile !== null) {
				$dir = $this->getPhotoDir();

				if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

				$uploadedFile->saveAs($dir . $fileName);

				if ($oldPhoto && file_exists($dir . $oldPhoto)) {
                    unlink($dir . $oldPhoto);
                }
			}

			return true;
		}

		return false;
	}

	/**
	 * Deletes a Book by primary key, including its photo file.
	 * @param integer $id the ID of the model to be deleted
	 * @throws CHttpException if the model is not found
	 */
	public function deleteById(int $id): void
    {
		$model = $this->findById($id);

		if ($model->main_photo) {
			$filePath = $this->getPhotoDir() . $model->main_photo;

			if (file_exists($filePath)) {
                unlink($filePath);
            }
		}

		$model->delete();
	}

	/**
	 * Returns the absolute path to the book photos directory.
	 * @return string
	 */
	protected function getPhotoDir(): string
    {
		return Yii::getPathOfAlias('webroot') . self::PHOTO_DIR;
	}
}