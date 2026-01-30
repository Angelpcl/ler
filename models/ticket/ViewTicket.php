<?php

namespace app\models\ticket;

use Yii;
use yii\db\Query;
use yii\web\Response;

/**
 * This is the model class for table "view_ticket".
 *
 * @property int $id ID
 * @property string $clave Clave / Codigo de seguimiento
 * @property int $tipo_id Tipo
 * @property string $tipo Singular
 * @property int $envio_id Envio ID
 * @property string $descripcion Descripcion
 * @property int $is_libra_free Is Libras Gratis
 * @property int $is_descuento_envio Is Descuento Envio
 * @property int $libra_free Libras Gratis
 * @property double $descuento_envio Descuento Envio
 * @property int $is_used Utilizado / Usado
 * @property int $status Estatus
 * @property int $created_at Creado
 * @property string $created_by_user
 * @property int $created_by Creado por
 * @property int $updated_at Modificado
 * @property int $updated_by Modificado por
 * @property string $updated_by_user
 */
class ViewTicket extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'view_ticket';
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'clave' => 'Clave',
            'tipo_id' => 'Tipo ID',
            'tipo' => 'Tipo',
            'envio_id' => 'Envio ID',
            'descripcion' => 'Descripcion',
            'is_libra_free' => 'Is Libra Free',
            'is_descuento_envio' => 'Is Descuento Envio',
            'libra_free' => 'Libra Free',
            'descuento_envio' => 'Descuento Envio',
            'is_used' => 'Is Used',
            'status' => 'Status',
            'created_at' => 'Created At',
            'created_by_user' => 'Created By User',
            'created_by' => 'Created By',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'updated_by_user' => 'Updated By User',
        ];
    }
    //------------------------------------------------------------------------------------------------//
    // JSON Bootstrap Table
    //------------------------------------------------------------------------------------------------//
    public static function getJsonBtt($arr)
    {
        // La respuesta sera en Formato JSON
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Preparamos las variables
        $sort    = isset($arr['sort']) ? $arr['sort'] : 'id';
        $order   = isset($arr['order']) ? $arr['order'] : 'asc';
        $orderBy = $sort . ' ' . $order;
        $offset  = isset($arr['offset']) ? $arr['offset'] : 0;
        $limit   = isset($arr['limit']) ? $arr['limit'] : 50;

        $search = isset($arr['search']) ? $arr['search'] : false;
        parse_str($arr['filters'], $filters);


        /************************************
        / Preparamos consulta
        /***********************************/
        $query = (new Query())
        ->select([
        "SQL_CALC_FOUND_ROWS `id`",
        'clave',

        'tipo_id',
        'tipo',
        'envio_id',
        'descripcion',
        'cliente_razon_social_name',

        'is_used',
        'is_rembolso',

        'status',
        'producto',
        'clasificacion',
        'proyecto',
        'created_at',
        'created_by_user',
        'created_by',
        'updated_at',
        'updated_by',
        'updated_by_user',
          ])
          ->from(self::tableName());
<<<<<<< HEAD

        // Si existe clienteRazonSocial, filtrar por cliente_id
        if (isset(Yii::$app->user->identity->clienteRazonSocial)) {
            $query->where(['cliente_id' => Yii::$app->user->identity->clienteRazonSocial->id]);
        }

=======
          // FILTRO POR USUARIO (NO ADMIN)
          $user = Yii::$app->user->identity;
          
          if (!Yii::$app->user->can('admin')) {
            // Mostrar SOLO tickets del usuario
            $query->andWhere([
        'created_by' => $user->id
        ]);
        // (opcional) si manejas cliente
        if (!empty($user->cliente_razon_social_id)) {
            $query->andWhere([
                'cliente_id' => $user->cliente_razon_social_id
        ]);
    }
}


        // Si existe clienteRazonSocial, filtrar por cliente_id
        if (!empty(Yii::$app->user->identity->clienteRazon_social_id)) {
            $query->andWhere([
                'cliente_id' => Yii::$app->user->identity->cliente_razon_social_id
                ]);
        }



>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575
        // Continuar con el orden, paginación, etc.
        $query->orderBy($orderBy)
              ->offset($offset)
              ->limit($limit);


        /************************************
        / Filtramos la consulta
        /***********************************/
        if (isset($filters['status']) && $filters['status']) {
            $query->andWhere(['status' =>  $filters['status']]);
        }

        if (isset($filters['tipo_id']) && $filters['tipo_id']) {
            $query->andWhere(['tipo_id' =>  $filters['tipo_id']]);
        }

        if (isset($filters['clave']) && $filters['clave']) {
            $query->andWhere(['clave' =>  $filters['clave']]);
        }

        //filtro por empresa
        if (isset($filters['nombre_empresa']) && $filters['nombre_empresa']) {
            $proyectoModel = \app\models\ticket\ClienteRazonSocial::findOne($filters['nombre_empresa']);
            if ($proyectoModel) {
                $query->andWhere(['cliente_razon_social_name' => $proyectoModel->nombre]);
            }
        }

        //filtro por proyecto
        // if (isset($filters['nombre_proyecto']) && $filters['nombre_proyecto']) {
        //     $proyectoModel = \app\models\ticket\Proyecto::findOne($filters['nombre_proyecto']);
        //     if ($proyectoModel) {
        //         $query->andWhere(['proyecto' => $proyectoModel->nombre]);
        //     }
        // }

        //filtro por producto
        if (isset($filters['nombre_producto']) && $filters['nombre_producto']) {
            $proyectoModel = \app\models\ticket\Productos::findOne($filters['nombre_producto']);
            if ($proyectoModel) {
                $query->andWhere(['producto' => $proyectoModel->nombre]);
            }
        }

        // Filtro por fecha
        if (isset($filters['fecha']) && $filters['fecha']) {
            $fechaInicio = strtotime($filters['fecha'] . ' 00:00:00');
            $fechaFin    = strtotime($filters['fecha'] . ' 23:59:59');
            $query->andWhere(['between', 'created_at', $fechaInicio, $fechaFin]);
        }


<<<<<<< HEAD
        if (isset($filters['reembolso_status']) && $filters['reembolso_status']) {
            if (Ticket::REEMBOLSO_STATUS_PROGRESO == $filters['reembolso_status']) {
                $query->where('num_rembolso_realizados < num_rembolso_faltantes');
            } elseif (Ticket::REEMBOLSO_STATUS_TERMINADO == $filters['reembolso_status']) {
                $query->andWhere(['num_rembolso_faltantes' =>  0 ]);
            } else {
                $query->orWhere(['or',
                    ['<', 'num_rembolso_realizados', 'num_rembolso_faltantes'],
                    ['>=', 'num_rembolso_faltantes', 0],
                ]);
            }
        }
=======
        //se modifico aqui para el filtro de reembolso
        if (isset($filters['reembolso_status']) && $filters['reembolso_status']) {
    if (Ticket::REEMBOLSO_STATUS_PROGRESO == $filters['reembolso_status']) {
        $query->andWhere('num_rembolso_realizados < num_rembolso_faltantes');
    } elseif (Ticket::REEMBOLSO_STATUS_TERMINADO == $filters['reembolso_status']) {
        $query->andWhere(['num_rembolso_faltantes' => 0]);
    } else {
        $query->andWhere(['or',
            ['<', 'num_rembolso_realizados', 'num_rembolso_faltantes'],
            ['>=', 'num_rembolso_faltantes', 0],
        ]);
    }
}

>>>>>>> c5543fd1d9ded4cd4cf5f0273bd2bed240034575

        if ($search) {
            $query->andFilterWhere([
                'or',
                ['like', 'id', $search],
                ['like', 'clave', $search],
                ['like', 'folio', $search],
            ]);
        }


        // Imprime String de la consulta SQL
        //echo ($query->createCommand()->rawSql) . '<br/><br/>';


        return [
            'rows'  => $query->all(),
            'total' => \Yii::$app->db->createCommand('SELECT FOUND_ROWS()')->queryScalar(),
        ];
    }
}
