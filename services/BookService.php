<?php

namespace app\services;

use app\models\Book;
use yii\web\NotFoundHttpException;
use yii\db\Query;

class BookService
{
    public function getAll(): array
    {
        return Book::find()->all();
    }

    public function getOne(int $id): Book
    {
        $book = Book::findOne($id);
        if (!$book) {
            throw new NotFoundHttpException("Книга не найдена");
        }
        return $book;
    }

    public function create(array $data): Book
    {
        $book = new Book();
        $book->load($data, '');
        $book->save();
        return $book;
    }

    public function update(int $id, array $data): Book
    {
        $book = $this->getOne($id);
        $book->load($data, '');
        $book->save();
        return $book;
    }

    public function delete(int $id): bool
    {
        $book = $this->getOne($id);
        return (bool)$book->delete();
    }

    public function getTopAuthors(int $year): array
    {
        return (new Query())
            ->select(['a.fullname', 'COUNT(b.id) AS book_count'])
            ->from(['a' => 'author'])
            ->innerJoin(['ba' => 'book_author'], 'a.id = ba.author_id')
            ->innerJoin(['b' => 'book'], 'b.id = ba.book_id')
            ->where(['b.year' => $year])
            ->groupBy(['a.id'])
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10)
            ->all();
    }
}
