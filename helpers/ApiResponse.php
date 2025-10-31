<?php

namespace app\helpers;

use Yii;
use yii\web\Response;

class ApiResponse
{
    public static function success($data = null, string $message = 'OK', int $code = 200): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $code;

        return [
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ];
    }

    public static function error($errors, string $message = 'Ошибка', int $code = 422): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $code;

        return [
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ];
    }
}
