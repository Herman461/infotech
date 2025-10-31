<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;
use app\services\BookService;
use app\helpers\ApiResponse;

class BookController extends Controller
{
    private BookService $service;

    public function __construct($id, $module, BookService $service, $config = [])
    {
        $this->service = $service;
        parent::__construct($id, $module, $config);
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'view', 'top-authors'], // для гостей
        ];

        return $behaviors;
    }

    public function actionIndex()
    {
        return ApiResponse::success($this->service->getAll());
    }

    public function actionView($id)
    {
        return ApiResponse::success($this->service->getOne($id));
    }

    public function actionCreate()
    {
        $data = Yii::$app->request->post();
        try {
            $book = $this->service->create($data);
            return ApiResponse::success($book, 'Книга создана', 201);
        } catch (\Throwable $e) {
            return ApiResponse::error($e->getMessage(), 'Ошибка создания');
        }
    }

    public function actionUpdate($id)
    {
        $data = Yii::$app->request->post();
        try {
            $book = $this->service->update($id, $data);
            return ApiResponse::success($book, 'Книга обновлена');
        } catch (\Throwable $e) {
            return ApiResponse::error($e->getMessage(), 'Ошибка обновления');
        }
    }

    public function actionDelete($id)
    {
        try {
            $this->service->delete($id);
            return ApiResponse::success(null, 'Книга удалена');
        } catch (\Throwable $e) {
            return ApiResponse::error($e->getMessage(), 'Ошибка удаления');
        }
    }

    public function actionTopAuthors($year = null)
    {
        $year = $year ?? date('Y');

        return ApiResponse::success([
            'year' => $year,
            'top_authors' => $this->service->getTopAuthors($year),
        ]);
    }
}
