<?php

/**
 * AuthorRepository handles data access operations for the Author model.
 */
class AuthorRepository
{
	/**
	 * Finds an Author by primary key.
	 * @param integer $id the ID of the model to be loaded
	 * @return Author the loaded model
	 * @throws CHttpException if the model is not found
	 */
	public function findById(int $id): Author
    {
		$model = Author::model()->findByPk($id);

		if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

		return $model;
	}

	/**
	 * Returns a data provider for listing all authors.
	 * @return CActiveDataProvider
	 */
	public function getAll(): CActiveDataProvider
    {
		return new CActiveDataProvider('Author');
	}

	/**
	 * Returns a search model with attributes applied from the given data.
	 * @param array|null $attributes search attributes to apply
	 * @return Author the search model
	 */
	public function getSearchModel(array $attributes = null): Author
    {
		$model = new Author('search');
		$model->unsetAttributes();

		if ($attributes !== null) {
            $model->attributes = $attributes;
        }

		return $model;
	}

	/**
	 * Returns a data provider of top authors by book count for a given year.
	 * @param integer $year the year to filter by
	 * @param integer $limit maximum number of authors to return
	 * @return CActiveDataProvider
	 */
	public function getTopByYear(int $year, int $limit = 10): CActiveDataProvider
    {
		$criteria = new CDbCriteria;
		$criteria->select = 't.*, COUNT(ab.book_id) AS book_count';
		$criteria->join = 'INNER JOIN author_book ab ON ab.author_id=t.id INNER JOIN book b ON b.id=ab.book_id';
		$criteria->condition = 'b.year=:year';
		$criteria->params = [':year' => $year];
		$criteria->group = 't.id';
		$criteria->order = 'book_count DESC';
		$criteria->limit = $limit;

		return new CActiveDataProvider('Author', [
			'criteria' => $criteria,
			'pagination' => false,
		]);
	}

	/**
	 * Saves an Author model with the given attributes and book IDs.
	 * @param Author $model the model to save
	 * @param array $attributes the attributes to set
	 * @param array $bookIds the book IDs to associate
	 * @return boolean whether the save was successful
	 */
	public function save(Author $model, array $attributes, array $bookIds = []): bool
    {
		$model->attributes = $attributes;
		$model->book_ids = $bookIds;

		return $model->save();
	}

	/**
	 * Creates a subscription for an author with the given phone number.
	 * @param integer $authorId the author ID
	 * @param string $phone the phone number
	 * @return AuthorSubscribe the subscription model (check hasErrors() for validation failures)
	 */
	public function subscribe(int $authorId, string $phone): AuthorSubscribe
    {
		$model = new AuthorSubscribe();
		$model->author_id = $authorId;
		$model->phone = $phone;
		$model->save();

		return $model;
	}

	/**
	 * Deletes an Author by primary key.
	 * @param integer $id the ID of the model to be deleted
	 * @throws CHttpException if the model is not found
	 */
	public function deleteById(int $id): void
    {
		$this->findById($id)->delete();
	}
}
