<?php
namespace app\repositories;

use app\models\Book;

class BookRepository
{
    public function findAll(): array
    {
        return Book::find()->orderBy(['created_at' => SORT_DESC])->all();
    }

    public function findById(int $id): ?Book
    {
        return Book::findOne($id);
    }

    public function findByYear(int $year): array
    {
        return Book::find()->where(['year' => $year])->all();
    }

    public function delete(Book $book): bool
    {
        return (bool) $book->delete();
    }
}
