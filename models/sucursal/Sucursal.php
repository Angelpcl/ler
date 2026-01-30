<?php
namespace app\models\sucursal;

use Yii;
use yii\db\ActiveRecord;

class Sucursal extends ActiveRecord
{
    public static function tableName()
    {
        return 'sucursal';
    }
}
