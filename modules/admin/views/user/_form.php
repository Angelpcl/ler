<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\web\JsExpression;
use kartik\date\DatePicker;
use kartik\select2\Select2;
use kartik\password\PasswordInput;
use app\models\user\User;
use app\models\ticket\Proyectos;
use app\models\ticket\ClienteRazonSocial;
use app\models\user\UserAsignarPerfil;
use app\models\esys\EsysListaDesplegable;
use app\models\sucursal\Sucursal;
use app\models\ticket\Productos;
use app\models\esys\EsysDireccionCodigoPostal;
use app\models\descarga\DescargaBodega;

/* @var $this yii\web\View */
/* @var $user app\models\user\User */
/* @var $form yii\widgets\ActiveForm */
?>

        <?php $form = ActiveForm::begin(['id' => 'form-user']) ?>

<div style="display: flex; justify-content: space-between; align-items: center; padding: 0 0 10px 0;">
    <?php if ($user->isNewRecord): ?>
    <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0; padding: 0 0 10px 0; padding-left: 20px;">Nuevo Usuario</h1>
<?php else: ?>
    <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0; padding: 0 0 10px 0; padding-left: 20px;"><?= Html::encode($this->title) ?></h1>
<?php endif; ?>

    <!-- Botones de Crear y Eliminar -->
    <div class="form-group ">
        <?= $form->field($user, 'titulo_personal_id')->hiddenInput()->label(false) ?>

        <?= Html::submitButton($user->isNewRecord ? 'Crear usuario' : 'Guardar cambios', [
            'class' => $user->isNewRecord ? 'btn btn-success' : 'btn btn-primary',
            'style' => ' background-color: #114d73; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
        ]) ?>
        <?= Html::a('Cancelar', ['index', 'tab' => 'index'], 
        [
            'class' => 'btn btn-white',
            'style' => 'background-color: #d9534f; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
        ]) ?>
    </div>
</div>

<div class="sucursal-user-form">
    <div class="row">
        <div class="col-lg-7">
            <div class="ibox border-0">
                <div class="ibox-title ">
            <h5 style="font-weight: bold; font-size: 16px; text-align: right; padding: 10px; color: black;">Datos de Usuario</h5>

        </div>
                <div class="wrapper">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="row">
                               
                                <div class="col-sm-12">
                                    <?= $form->field($user, 'nombre')->textInput(['maxlength' => true,'required' => true])->label("Nombre") ?>

                                </div>
                            </div>
                           
                            <?= $form->field($user, 'telefono')->textInput(['maxlength' => 10]) ?>  
                            <?= $form->field($user, 'cliente_razon_social')->dropDownList(
                                    ClienteRazonSocial::getClientesList(),  // Aquí se usan los proyectos con el formato adecuado
                                    [
                                        'prompt' => 'Selecciona el cliente',
                                        'id' => 'proyecto-dropdown',
                                        //'value' => $model->proyecto,
                                    ]
                                )->label("Selecciona la razon social de este usuario:"); ?>
                           <?= $form->field($user, 'email')->input('email', ['placeholder' => Yii::t('app', 'Enter e-mail'),'required' => true,'maxlength' => true])->label("Correo electrónico") ?>
                            <?php // $form->field($user, 'bodega_descarga_asignado')->dropDownList(DescargaBodega::$descargaList,['prompt' => '']); ?>
                        </div>
                        <div class="col-lg-6">
                            <div class="row">
                                
                                <!--<div class="col-sm-7">
                                <?= $form->field($user, 'fecha_nac')->widget(DatePicker::classname(), [
                                    'options' => ['placeholder' => 'Fecha de nacimiento'],
                                    'type' => DatePicker::TYPE_COMPONENT_APPEND,
                                    'language' => 'es',
                                    'pluginOptions' => [
                                        'autoclose' => true,
                                        'format' => 'yyyy-mm-dd',
                                    ]
                                ]) ?>
                                </div>-->
                            </div>
                              <?= $form->field($user, 'apellidos')->textInput(['maxlength' => true,'required' => true])->label("Apellidos") ?>

                            <?= $form->field($user, 'tipo')->dropDownList(User::$tipoList); ?>
                        </div>

                    </div>
                    
                </div>
            </div>
           
        </div>
        <div class="col-lg-5 ">
            <div id="direccion_mx" style="display: none">
                
                <div class="ibox">
                    <div class="ibox-title " style="border-bottom: none;">
                      
                    </div>
                     <div class="row">
                        <div class="col-12">
                            <?= $form->field($user, 'username')->textInput(['placeholder' => Yii::t('app', 'Create username'),'autofocus' => true, 'required' => true,'maxlength' => true ])->label("Nombre de usuario") ?>

                            
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                             <?= $form->field($user, 'password')->widget(PasswordInput::classname(), ['options' => ['placeholder' => $user->scenario === 'create'? 'Crear contraseña': 'Cambiar contraseña (si lo desea)']]) ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-9">
                            <?= $form->field($user, 'item_name')->dropDownList(UserAsignarPerfil::getItems(['withTheCreator' => true, 'with@uthenticated' => true])) ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-9">
                            <?= $form->field($user, 'status')->dropDownList(User::$statusList) ?>
                        </div>
                    </div>
                </div>
                 
                       <div class="col-sm-5">
                            <?= $form->field($user->dir_obj, 'num_int')->textInput(['maxlength' => true, 'style'=> 'display:none;'])->label(false) ?>
                        </div>
                  
            </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script type="text/javascript">
    /************************************
    / Estados y municipios
    /***********************************/
var $inputEstado       = $('#esysdireccion-estado_id'),
    $inputMunicipio    = $('#esysdireccion-municipio_id'),
    $inputCodigoSearch = $('#esysdireccion-codigo_search'),
    $inputColonia      = $('#esysdireccion-codigo_postal_id'),
    $error_codigo      = $('#error-codigo-postal'),
    $inputOrigen       = $('#user-origen'),
    $alertUsa          = $('#alert-usa'),
    $panel_direccion_mx = $('#direccion_mx'),
    $panel_direccion_usa = $('#direccion_usa'),
    municipioSelected  = null;


    $(document).ready(function() {

        alertWarning();

        $inputCodigoSearch.change(function() {
            $inputColonia.html('');
            $inputEstado.val(null).trigger("change");

            var codigo_search = $inputCodigoSearch.val();

            $.get('<?= Url::to('@web/municipio/codigo-postal-ajax') ?>', {'codigo_postal' : codigo_search}, function(json) {
                if(json.length > 0){
                    $error_codigo.hide();
                    $inputEstado.val(json[0].estado_id); // Select the option with a value of '1'
                    $inputEstado.trigger('change');
                    municipioSelected = json[0].municipio_id;

                    $.each(json, function(key, value){
                        $inputColonia.append("<option value='" + value.id + "'>" + value.colonia + "</option>\n");
                    });
                }
                else{
                    municipioSelected  = null;
                    $error_codigo.show();
                }

                $inputColonia
                    .val(null)
                    .trigger("change");

            }, 'json');
        });

        $inputMunicipio.change(function(){
            if ($inputEstado.val() != 0 && $inputMunicipio.val() != 0 && $inputCodigoSearch.val() == "" ) {
                $inputColonia.html('');
                $.get('<?= Url::to('@web/municipio/colonia-ajax') ?>', {'estado_id' : $inputEstado.val(), "municipio_id": $inputMunicipio.val()}, function(json) {
                    if(json.length > 0){
                        $.each(json, function(key, value){
                            $inputColonia.append("<option value='" + value.id + "'>" + value.colonia + "</option>\n");
                        });
                    }
                    else
                        municipioSelected  = null;

                    $inputColonia
                        .val(null)
                        .trigger("change");

                }, 'json');
            }
        });

        $inputOrigen.change(function(){
            alertWarning();
        });

    });


    /************************************
    / Estados y municipios
    /***********************************/
    function onEstadoChange() {
        var estado_id = $inputEstado.val();
        municipioSelected = estado_id == 0 ? null : municipioSelected;

        $inputMunicipio.html('');

        $.get('<?= Url::to('@web/municipio/municipios-ajax') ?>', {'estado_id' : estado_id}, function(json) {
            $.each(json, function(key, value){
                $inputMunicipio.append("<option value='" + key + "'>" + value + "</option>\n");
            });

            $inputMunicipio.val(municipioSelected); // Select the option with a value of '1'
            $inputMunicipio.trigger('change');

        }, 'json');

    }
    var alertWarning = function()
    {
        if($inputOrigen.val() == 1)
        {
            $alertUsa.show();
            $panel_direccion_usa.show();
            $panel_direccion_mx.hide();
        }
        else
        {
            $alertUsa.hide();
            $panel_direccion_mx.show();
            $panel_direccion_usa.hide();
        }
    }



 

</script>
