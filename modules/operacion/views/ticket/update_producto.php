<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use app\models\esys\EsysListaDesplegable;
use app\models\ticket\Ticket;
use app\models\envio\Envio;
use yii\web\JsExpression;

$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'Nuevo Producto', 'template' => "<li style='color: #0369a1; font-weight:bold;'>{link}</li>\n"];

?>
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0; padding: 0 0 10px 0; padding-left: 20px;">Producto</h1>
<!-- Boton de Crear -->
   <div class="form-group">
     <?php $form = ActiveForm::begin(['id' => 'form-ticket', 'options' => ['enctype' => 'multipart/form-data'] ]) ?>
  
        <div class="ibox ">
            <?= Html::submitButton($model->isNewRecord ? 'Crear Producto' : 'Guardar cambios',
             [
                'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'id' => 'btnGuardarTicket',
                'style' => 'background-color: #0b4970; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
                ]) ?>
         <?= Html::a('Cancelar', ['/operacion/ticket/index-productos'], [
    'class' => 'btn-cancelar-custom',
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
                        <h5 style="font-weight: bold; font-size: 16px; margin-top: 10px; color:black;">Información Producto</h5>
                    </div>
                     <div style="padding: 15px;">
                        <?= $form->field($model, 'nombre')->textInput(['maxlength' => true,'required' => true])->label("Nombre del producto") ?>
                        <?= $form->field($model, 'descripcion')->textarea(['rows' => 3,'maxlength' => true,'required' => true])->label("Describa el producto para el cliente") ?>
                    </div>
                </div>
                 <div class="col-lg-6">
                    <div class="ibox-title"></div>
                </div>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<script>

</script>
