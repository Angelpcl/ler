<?php
namespace app\models\envio;

use Yii;
use yii\db\ActiveRecord;

class EnvioDetalle extends ActiveRecord
{
    public static function tableName()
    {
        return 'envio_detalle';
    }
}

