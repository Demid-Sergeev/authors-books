<?php

class SeedCommand extends CConsoleCommand
{
	public function getHelp()
	{
		return <<<EOD
USAGE
  yiic seed [authors|books|all]

DESCRIPTION
  Seeds the database with sample data in Cyrillic.

EXAMPLES
  yiic seed            - seed everything
  yiic seed authors    - seed only authors
  yiic seed books      - seed only books
EOD;
	}

	public function actionIndex()
	{
		$this->actionAuthors();
		$this->actionBooks();
		$this->actionRelations();

		echo 'Seeding complete.' . "\n";
	}

	public function actionAuthors()
	{
		$authors = [
			['last_name' => 'Пушкин', 'first_name' => 'Александр', 'patronymic' => 'Сергеевич'],
			['last_name' => 'Толстой', 'first_name' => 'Лев', 'patronymic' => 'Николаевич'],
			['last_name' => 'Достоевский', 'first_name' => 'Фёдор', 'patronymic' => 'Михайлович'],
			['last_name' => 'Чехов', 'first_name' => 'Антон', 'patronymic' => 'Павлович'],
			['last_name' => 'Гоголь', 'first_name' => 'Николай', 'patronymic' => 'Васильевич'],
			['last_name' => 'Тургенев', 'first_name' => 'Иван', 'patronymic' => 'Сергеевич'],
			['last_name' => 'Булгаков', 'first_name' => 'Михаил', 'patronymic' => 'Афанасьевич'],
			['last_name' => 'Лермонтов', 'first_name' => 'Михаил', 'patronymic' => 'Юрьевич'],
			['last_name' => 'Горький', 'first_name' => 'Максим', 'patronymic' => null],
			['last_name' => 'Куприн', 'first_name' => 'Александр', 'patronymic' => 'Иванович'],
			['last_name' => 'Бунин', 'first_name' => 'Иван', 'patronymic' => 'Алексеевич'],
			['last_name' => 'Пастернак', 'first_name' => 'Борис', 'patronymic' => 'Леонидович'],
			['last_name' => 'Шолохов', 'first_name' => 'Михаил', 'patronymic' => 'Александрович'],
			['last_name' => 'Ахматова', 'first_name' => 'Анна', 'patronymic' => 'Андреевна'],
		];

		$count = 0;

		foreach ($authors as $data) {
			$existing = Author::model()->findByAttributes([
				'last_name' => $data['last_name'],
				'first_name' => $data['first_name'],
			]);

			if ($existing) {
				echo ' Author already exists: ' . $data['last_name'] . ' ' . $data['first_name'] . "\n";

				continue;
			}

			$model = new Author;
			$model->last_name = $data['last_name'];
			$model->first_name = $data['first_name'];
			$model->patronymic = $data['patronymic'];

			if ($model->save()) {
				$count++;
			} else {
				echo '  Error: ' . $data['last_name'] . ' — ' . implode(', ', array_map(function($e) { return implode('; ', $e); }, $model->getErrors())) . "\n";
			}
		}

		echo 'Authors: seeded ' . $count . ' records' . "\n";
	}

	public function actionBooks()
	{
		$books = [
			['title' => 'Евгений Онегин', 'year' => 1833, 'description' => 'Роман в стихах', 'isbn' => '978-5-699-12014-7'],
			['title' => 'Капитанская дочка', 'year' => 1836, 'description' => 'Исторический роман', 'isbn' => '978-5-699-12015-4'],
			['title' => 'Война и мир', 'year' => 1869, 'description' => 'Роман-эпопея', 'isbn' => '978-5-699-12016-1'],
			['title' => 'Анна Каренина', 'year' => 1877, 'description' => 'Роман о трагической любви', 'isbn' => '978-5-699-12017-8'],
			['title' => 'Воскресение', 'year' => 1899, 'description' => 'Последний роман Толстого', 'isbn' => '978-5-699-12018-5'],
			['title' => 'Преступление и наказание', 'year' => 1866, 'description' => 'Психологический роман', 'isbn' => '978-5-699-12019-2'],
			['title' => 'Братья Карамазовы', 'year' => 1880, 'description' => 'Философский роман', 'isbn' => '978-5-699-12020-8'],
			['title' => 'Идиот', 'year' => 1869, 'description' => 'Роман о прекрасном человеке', 'isbn' => '978-5-699-12021-5'],
			['title' => 'Вишнёвый сад', 'year' => 1904, 'description' => 'Пьеса в четырёх действиях', 'isbn' => '978-5-699-12022-2'],
			['title' => 'Три сестры', 'year' => 1901, 'description' => 'Драма в четырёх действиях', 'isbn' => '978-5-699-12023-9'],
			['title' => 'Мёртвые души', 'year' => 1842, 'description' => 'Поэма', 'isbn' => '978-5-699-12024-6'],
			['title' => 'Ревизор', 'year' => 1836, 'description' => 'Комедия в пяти действиях', 'isbn' => '978-5-699-12025-3'],
			['title' => 'Отцы и дети', 'year' => 1862, 'description' => 'Роман о конфликте поколений', 'isbn' => '978-5-699-12026-0'],
			['title' => 'Мастер и Маргарита', 'year' => 1967, 'description' => 'Фантастический роман', 'isbn' => '978-5-699-12027-7'],
			['title' => 'Собачье сердце', 'year' => 1925, 'description' => 'Повесть-сатира', 'isbn' => '978-5-699-12028-4'],
			['title' => 'Герой нашего времени', 'year' => 1840, 'description' => 'Психологический роман', 'isbn' => '978-5-699-12029-1'],
			['title' => 'На дне', 'year' => 1902, 'description' => 'Пьеса', 'isbn' => '978-5-699-12030-7'],
			['title' => 'Гранатовый браслет', 'year' => 1911, 'description' => 'Повесть о любви', 'isbn' => '978-5-699-12031-4'],
			['title' => 'Тёмные аллеи', 'year' => 1943, 'description' => 'Сборник рассказов', 'isbn' => '978-5-699-12032-1'],
			['title' => 'Доктор Живаго', 'year' => 1957, 'description' => 'Роман о судьбе интеллигенции', 'isbn' => '978-5-699-12033-8'],
			['title' => 'Тихий Дон', 'year' => 1940, 'description' => 'Роман-эпопея о казачестве', 'isbn' => '978-5-699-12034-5'],
			['title' => 'Реквием', 'year' => 1963, 'description' => 'Поэма о репрессиях', 'isbn' => '978-5-699-12037-6'],
		];

		$count = 0;

		foreach ($books as $data) {
			$existing = Book::model()->findByAttributes(['title' => $data['title']]);
			if ($existing) {
				echo '  Book already exists: ' . $data['title'] . "\n";
				continue;
			}

			$model = new Book;
			$model->title = $data['title'];
			$model->year = $data['year'];
			$model->description = $data['description'];
			$model->isbn = $data['isbn'];

			if ($model->save()) {
				$count++;
			} else {
				echo '  Error: ' . $data['title'] . ' — ' . implode(', ', array_map(function($e){ return implode('; ', $e); }, $model->getErrors())) . "\n";
			}
		}

		echo 'Books: created ' . $count . ' records.' . "\n";
	}

	public function actionRelations()
	{
		$relations = [
			'Пушкин' => ['Евгений Онегин', 'Капитанская дочка'],
			'Толстой' => ['Война и мир', 'Анна Каренина', 'Воскресение'],
			'Достоевский' => ['Преступление и наказание', 'Братья Карамазовы', 'Идиот'],
			'Чехов' => ['Вишнёвый сад', 'Три сестры'],
			'Гоголь' => ['Мёртвые души', 'Ревизор'],
			'Тургенев' => ['Отцы и дети'],
			'Булгаков' => ['Мастер и Маргарита', 'Собачье сердце'],
			'Лермонтов' => ['Герой нашего времени'],
			'Горький' => ['На дне'],
			'Куприн' => ['Гранатовый браслет'],
			'Бунин' => ['Тёмные аллеи'],
			'Пастернак' => ['Доктор Живаго'],
			'Шолохов' => ['Тихий Дон'],
			'Ахматова' => ['Реквием'],
		];

		$db = Yii::app()->db;
		$count = 0;

		foreach ($relations as $authorLastName => $bookTitles) {
			$author = Author::model()->findByAttributes(['last_name' => $authorLastName]);

			if (!$author) {
				echo '  Author not found: ' . $authorLastName . "\n";

				continue;
			}

			foreach ($bookTitles as $bookTitle) {
				$book = Book::model()->findByAttributes(['title' => $bookTitle]);

				if (!$book) {
					echo '  Book not found: ' . $bookTitle . "\n";

					continue;
				}

				$exists = $db->createCommand()
					->select('COUNT(*)')
					->from('author_book')
					->where('author_id=:aid AND book_id=:bid', [':aid' => $author->id, ':bid' => $book->id])
					->queryScalar();

				if (!$exists) {
					$db->createCommand()->insert('author_book', [
						'author_id' => $author->id,
						'book_id' => $book->id,
					]);
					$count++;
				}
			}
		}

		echo 'Relations author-book: created ' . $count . ' records.' . "\n";
	}
}