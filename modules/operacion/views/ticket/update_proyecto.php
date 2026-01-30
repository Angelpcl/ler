<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use app\models\esys\EsysListaDesplegable;
use app\models\ticket\Ticket;
use app\models\ticket\Productos;
use app\models\envio\Envio;
use yii\web\JsExpression;

$items = Productos::getCheckboxList();
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'Nuevo Proyecto', 'template' => "<li style='color: #0369a1; font-weight:bold;'>{link}</li>\n"];

$bttExport    = 'Proyectos LERCO'. ' - Proyectos LERCO - ' . date('Y-m-d H.i');
$bttUrl       = Url::to(['proyectos-json-btt']);
$bttUrlView   = Url::to(['update-proyecto?id=']);
$bttUrlUpdate = Url::to(['update-proyecto?id=']);
$bttUrlDelete = Url::to(['delete-proyecto?id=']);
$productosSeleccionados = $model->productos ? json_decode($model->productos, true) : [];

?>
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0; padding: 0 0 10px 0; padding-left: 20px;">Proyecto</h1>
<!-- Boton de Crear  y eliminar   -->
  <?php $form = ActiveForm::begin(['id' => 'form-ticket', 'options' => ['enctype' => 'multipart/form-data'] ]) ?>
  
   <div class="form-group">
        <div class="ibox ">
        <?= Html::submitButton($model->isNewRecord ? 'Crear Proyecto' : 'Guardar cambios', 
        [
            'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'id' => 'btnGuardarTicket',
            'style' => 'background-color: #114d73; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
        ]) ?>
       <?= Html::a('Cancelar', ['/operacion/ticket/index-proyectos'], [
    'class' => 'btn btn-white',
    'style' => 'background-color: #d9534f; color: white; border: 2px solid #d9534f; border-radius: 9999px; padding: 8px 20px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;',
    'onmouseover' => "this.style.backgroundColor='white'; this.style.color='#d9534f'; this.style.border='2px solid #d9534f';",
    'onmouseout' => "this.style.backgroundColor='#d9534f'; this.style.color='white'; this.style.border='2px solid #d9534f';",
]) ?>


        </div>
    </div>
</div>

<div class="operacion-ticket-form">
    <div class="row">
        <div class="col-lg-12">
            <div id="error-add-ticket" class="has-error" style="display: none;"></div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="ibox-title" >
                        <h5 style="font-weight: bold; font-size: 16px; margin-top: 10px; color: black;">Información del Proyecto</h5>
                    </div>
                     <div style="padding: 15px;">
                    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true,'required' => true])->label("Nombre del proyecto") ?>
                    <?= $form->field($model, 'descripcion')->textInput(['maxlength' => true,'required' => true])->label("¿En qué consiste este proyecto?") ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ibox-title">
                        <h5 style="font-weight: bold; font-size: 16px; margin-top: 10px; color: black;">Productos de este Proyecto</h5>
                    </div>
                    <div class="checkbox-list"style="padding: 15px;">
                        <?php foreach ($items as $item): ?>
                            <div class="checkbox">
                                <?= Html::checkboxList('productos[]', $productosSeleccionados, [$item->id => $item->nombre], ['class' => 'checkbox']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>