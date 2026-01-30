<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\widgets\CreatedByView;
use app\models\user\User;
use app\models\esys\EsysCambiosLog;
use app\models\esys\EsysDireccion;
use app\models\descarga\DescargaBodega;

/* @var $this yii\web\View */
/* @var $model common\models\ViewUser */

$this->title = $model->nombreCompleto;
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->id;
?>
<div style="display: flex; justify-content: space-between; align-items: center; padding: 0 0 10px 0;">
    <!-- Título -->
    <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0; padding: 0 0 10px 0;">
        <?= Html::encode($this->title) ?>
    </h1>

    <!-- Botones de Editar y Eliminar -->
    <div class="form-group">
        <p style="margin: 0;">
            <?php if ($can['update']): ?>
                <?= Html::a('Editar', ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary',
                    'style' => 'background-color: #0b4970; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
                ]) ?>
            <?php endif; ?>

            <?php if ($can['delete']): ?>
                <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'style' => 'background-color: #d9534f; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;',
                    'data' => [
                        'confirm' => '¿Estás seguro de que deseas eliminar este usuario?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="admin-user-view" >
    <div class="row">
        <div class="col-lg-9">
            <div class="row">
                <div class="col-md-7">
                    <div class="ibox border-0">
                         <div class="ibox-title">
                            <h5 style="font-weight: bold; font-size: 16px; padding: 10px; color: black;" >Datos personales</h5>
                        </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <?= DetailView::widget([
                                        'model' => $model,
                                        'attributes' => [
                                            "nombre",
                                            "apellidos",
                                            "telefono"
                                        ],
                                    ]) ?>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="col-md-12">
                    <div class="ibox border-0">
                         <div class="ibox-title">
                            <h5 style="font-weight: bold; font-size: 16px; padding: 10px; color: black;" >Cuenta de usuario </h5>
                        </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <?= DetailView::widget([
                                        'model' => $model,
                                        'attributes' => [
                                            'id',
                                            "username",
                                            "email:email",
                                            "perfil.item_name"
                                        ],
                                    ]) ?>
                                </div>
                            </div>
                    </div>
                </div>
                    <?php if ($model->bodega_descarga_asignado): ?>
                        <div class="">
                            <div class="">
                                <h5 >BODEGA ASIGNADA</h5>
                            </div>
                            <div class="ibox-content">
                                <h2><?= DescargaBodega::$descargaList[$model->bodega_descarga_asignado] ?></h2>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
    <div class="ibox ">
        <!-- Título en contenedor azul -->
        <div class="ibox-title" style="background-color: #0b4970; color: white; border-radius: 8px 8px 0 0;">
            <h5 style="margin: 0; font-weight: bold;">Historial de cambios</h5>
        </div>

        <!-- Contenido en tabla -->
        <div class="ibox-content historial-cambios nano">
            <div class="nano-content">
                <table class="table table-striped table-hover table-bordered">
                    <?= EsysCambiosLog::getHtmlLog([
                        [new User(), $model->id],
                        [new EsysDireccion(), $model->direccion->id],
                    ], 50, true) ?>
                </table>
            </div>
        </div>
    </div>
</div>

    </div>
</div>
<script type="text/javascript">
    $(document).ready(function(){
        $(".historial-cambios.nano").nanoScroller();

    });

</script>
