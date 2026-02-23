<?php

class AuthorController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	private AuthorRepository $repository;

	public function __construct($id, $module = null)
	{
		parent::__construct($id, $module);

		$this->repository = new AuthorRepository();
	}

	/**
	 * @return array action filters
	 */
	public function filters(): array
    {
		return [
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
		];
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules(): array
    {
		return [
			[
                'allow',  // allow all users to perform 'index', 'view' and 'subscribe' actions
				'actions' => ['index', 'view', 'subscribe'],
				'users' => ['*'],
			],
			[
                'allow', // allow authenticated user to perform 'create', 'update', 'admin' and 'delete' actions
				'actions' => ['create', 'update', 'admin', 'delete'],
				'users' => ['@'],
			],
			[
                'deny',  // deny all users
				'users' => ['*'],
			],
		];
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView(int $id)
    {
		return $this->render('view', [
			'model' => $this->repository->findById($id)
		]);
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model = new Author();

		if (isset($_POST['Author'])) {
			$bookIds = $_POST['Author']['book_ids'] ?? [];

			if ($this->repository->save($model, $_POST['Author'], $bookIds)) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
		}

		return $this->render('create', [
			'model' => $model
		]);
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate(int $id)
	{
		$model = $this->repository->findById($id);

		if (isset($_POST['Author'])) {
			$bookIds = $_POST['Author']['book_ids'] ?? [];

			if ($this->repository->save($model, $_POST['Author'], $bookIds)) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
		}

		return $this->render('update', [
			'model' => $model
		]);
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete(int $id)
	{
		$this->repository->deleteById($id);

        return $this->redirect($_POST['returnUrl'] ?? ['index']);
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider = $this->repository->getAll();

		return $this->render('index', [
			'dataProvider' => $dataProvider
		]);
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = $this->repository->getSearchModel($_GET['Author'] ?? null);

		return $this->render('admin', [
			'model' => $model
		]);
	}

	/**
	 * Handles subscription AJAX requests from guest users.
	 */
	public function actionSubscribe()
    {
		if (!Yii::app()->request->isPostRequest) {
            throw new CHttpException(400, 'Invalid request.');
        }

		header('Content-Type: application/json');

		$authorId = isset($_POST['author_id']) ? (int)$_POST['author_id'] : 0;
		$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

		$model = $this->repository->subscribe($authorId, $phone);

		if ($model->hasErrors()) {
			echo CJSON::encode([
				'success' => false,
				'message' => implode('; ', array_map(function ($errors) {
					return implode('; ', $errors);
				}, $model->getErrors())),
			]);
		} else {
			echo CJSON::encode([
				'success' => true,
				'message' => 'Вы успешно подписались!',
			]);
		}

		Yii::app()->end();
	}
}
