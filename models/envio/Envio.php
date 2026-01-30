<?php
namespace app\models\envio;

use Yii;
use yii\db\ActiveRecord;

class Envio extends ActiveRecord
{
    public static function tableName()
    {
        return 'envio';
    }
}
