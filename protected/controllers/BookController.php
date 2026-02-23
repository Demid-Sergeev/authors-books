<?php

class BookController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	private BookRepository $repository;
	private SmsService $smsService;

	public function __construct($id, $module = null)
	{
		parent::__construct($id, $module);

		$this->repository = new BookRepository();
		$this->smsService = new SmsService();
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
                'allow',  // allow all users to perform 'index' and 'view' actions
				'actions' => ['index', 'view'],
				'users'=>['*'],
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
		$model = new Book();

		if (isset($_POST['Book'])) {
			$authorIds = $_POST['Book']['author_ids'] ?? [];
			$uploadedFile = CUploadedFile::getInstance($model, 'main_photo');

			if ($this->repository->save($model, $_POST['Book'], $authorIds, $uploadedFile)) {
				$this->smsService->sendSubscribeMessage($model->title, $authorIds);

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
		$oldPhoto = $model->main_photo;

		if (isset($_POST['Book'])) {
			$authorIds = $_POST['Book']['author_ids'] ?? [];
			$uploadedFile = CUploadedFile::getInstance($model, 'main_photo');

			if ($this->repository->save($model, $_POST['Book'], $authorIds, $uploadedFile, $oldPhoto)) {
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
		$model = $this->repository->getSearchModel($_GET['Book'] ?? null);

		return $this->render('admin', [
			'model' => $model,
		]);
	}
}
