<?php

class SiteController extends Controller
{
	private AuthorRepository $authorRepository;
	private BookRepository $bookRepository;

	public function __construct($id, $module = null)
	{
		parent::__construct($id, $module);

		$this->authorRepository = new AuthorRepository();
		$this->bookRepository = new BookRepository();
	}

	/**
	 * Declares class-based actions.
	 */
	public function actions(): array
    {
		return [
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha' => [
				'class' => 'CCaptchaAction',
				'backColor' => 0xFFFFFF,
			],
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			'page' => [
				'class' => 'CViewAction',
			],
		];
	}

	/**
	 * This is the default 'index' action that is invoked
	 * when an action is not explicitly requested by users.
	 */
	public function actionIndex()
	{
		$dataProvider = $this->bookRepository->getLatest();

		return $this->render('index', [
			'dataProvider' => $dataProvider
		]);
	}

	/**
	 * This is the action to handle external exceptions.
	 */
	public function actionError()
	{
		if ( $error = Yii::app()->errorHandler->error) {
			if (Yii::app()->request->isAjaxRequest) {
                echo $error['message'];
            } else {
                return $this->render('error', $error);
            }
		}
	}

	/**
	 * Displays the login page
	 */
	public function actionLogin()
	{
		$model = new LoginForm();

		// if it is ajax validation request
		if (isset($_POST['ajax']) && $_POST['ajax']==='login-form') {
			echo CActiveForm::validate($model);

			Yii::app()->end();
		}

		// collect user input data
		if (isset($_POST['LoginForm'])) {
			$model->attributes = $_POST['LoginForm'];

			// validate user input and redirect to the previous page if valid
			if ($model->validate() && $model->login()) {
                $this->redirect(Yii::app()->user->returnUrl);
            }
		}

		// display the login form
		return $this->render('login', ['model' => $model]);
	}

	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		Yii::app()->user->logout();

		return $this->redirect(Yii::app()->homeUrl);
	}

	public function actionReport()
	{
		$years = $this->bookRepository->getDistinctYears();
		$selectedYear = $_GET['year'] ?? null;
		$dataProvider = null;

		if ($selectedYear) {
			$dataProvider = $this->authorRepository->getTopByYear($selectedYear);
		}

		return $this->render('report', [
			'years' => $years,
			'selectedYear' => $selectedYear,
			'dataProvider' => $dataProvider,
		]);
	}
}