<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "subscription".
 *
 * @property int $id
 * @property int $author_id
 * @property string $contact_type
 * @property string $contact
 * @property int $created_at
 *
 * @property Author $author
 */
class Subscription extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subscription';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['contact_type'], 'default', 'value' => 'sms'],
            [['author_id', 'contact', 'created_at'], 'required'],
            [['author_id', 'created_at'], 'integer'],
            [['contact_type'], 'string', 'max' => 16],
            [['contact'], 'string', 'max' => 255],
            [['author_id', 'contact'], 'unique', 'targetAttribute' => ['author_id', 'contact']],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'author_id' => 'Author ID',
            'contact_type' => 'Contact Type',
            'contact' => 'Contact',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Author]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

}
