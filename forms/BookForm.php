<?php
namespace app\forms;

use yii\base\Model;

class BookForm extends Model
{
    public $title;
    public $year;
    public $description;
    public $isbn;
    public $cover_filename;

    public function rules()
    {
        return [
            [['title', 'year', 'isbn'], 'required'],
            ['year', 'integer', 'min' => 0],
            ['isbn', 'string', 'max' => 32],
            ['description', 'string'],
            ['img_filename', 'string', 'max' => 255],
        ];
    }
}
