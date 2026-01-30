<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use app\models\esys\EsysListaDesplegable;
use app\models\ticket\Ticket;
use app\models\ticket\Proyectos;
use app\models\ticket\Productos;
use app\models\envio\Envio;
use yii\web\JsExpression;


$items = Productos::getCheckboxList();
$productosSeleccionados = $model->productos ? json_decode($model->productos, true) : [];

$itemsP = Proyectos::getCheckboxList();
$proyectosSeleccionados = $model->proyectos ? json_decode($model->proyectos, true) : [];

$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'EMPRESA', 'template' => "<li style='color: #0369a1; font-weight:bold;'>{link}</li>\n"];

?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0; padding: 0 0 10px 0; padding-left: 20px;">Empresa</h1>
<!-- Boton de Crear -->
   <div class="form-group" style="margin: 0;">
    <?php $form = ActiveForm::begin(['id' => 'form-ticket', 'options' => ['enctype' => 'multipart/form-data'] ]) ?>
        <div class="ibox" style="display: flex; gap: 10px;">
            <?= Html::submitButton($model->isNewRecord ? 'Crear cliente' : 'Guardar cambios', 
             [
                'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'id' => 'btnGuardarTicket',
                'style' => 'background-color: #1e577b; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
             ]) ?>
          <?= Html::a('Cancelar', ['/operacion/ticket/index-clientes'], [
    'class' => 'btn-cancelar-hover',
    'style' => 'background-color: #d9534f; color: white; border: 2px solid #d9534f; border-radius: 9999px; padding: 8px 20px; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s ease;',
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
                <!-- COLUMNA IZQUIERDA -->
                <div class="col-lg-6">
                    <div class="ibox-title">
                        <h5 style="font-weight: bold; font-size: 16px; margin-top: 10px; color:black;">Información del Cliente</h5>
                    </div>
                    

                    <div style="padding: 15px;">
                        <?= $form->field($model, 'nombre')->textInput(['maxlength' => true, 'required' => true])->label("Nombre del cliente") ?>
                        <?= $form->field($model, 'descripcion')->textarea(['rows' => 3, 'maxlength' => true, 'required' => true])->label("Describa brevemente al cliente:") ?>
                    </div>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="row">
                    <!-- PROYECTOS DE ESTE CLIENTE -->
                   <div class="col-lg-6">
                         <div class="ibox-title">
                            <h5 style="font-weight: bold; font-size: 16px; margin-top: 10px;color:black;">PROYECTOS DE ESTE CLIENTE</h5>
                         </div>
                         <div style="padding: 15px;">
                             <div class="checkbox-list">
                                <?php foreach ($itemsP as $itempro): ?>
                                    <div class="checkbox">
                                         <?= Html::checkboxList('proyectos[]',$proyectosSeleccionados, [$itempro->id => $itempro->nombre],['class' => 'checkbox'] ) ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <!-- PRODUCTOS DE ESTE PROYECTO -->
                    <div class="col-lg-6">
                        <div class="ibox-title">
                             <h5 style="font-weight: bold; font-size: 16px; margin-top: 10px;color:black;">PRODUCTOS DE ESTE PROYECTO</h5>
                            </div>
                            <div style="padding: 15px;">
                                <div class="checkbox-list">
                                    <?php foreach ($items as $item): ?>
                                        <div class="checkbox">
                                             <?= Html::checkboxList('productos[]',$productosSeleccionados,[$item->id => $item->nombre],['class' => 'checkbox'] ) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                  </div>
               </div>
            </div>
        </div>
      <?php ActiveForm::end(); ?>
</div>

<script>
   let contactoIndex = 0;  // Variable para llevar el contador de índices

// Función para agregar una fila de contacto
function agregarContacto() {
    let nuevaFila = $('<tr>' +
        '<td><input type="text" name="contactos[' + contactoIndex + '][nombre]" class="form-control"></td>' +
        '<td><input type="text" name="contactos[' + contactoIndex + '][apellidos]" class="form-control"></td>' +
        '<td><input type="text" name="contactos[' + contactoIndex + '][email]" class="form-control"></td>' +
        '<td><input type="text" name="contactos[' + contactoIndex + '][telefono]" class="form-control"></td>' +
        '<td><button type="button" class="btn btn-danger" onclick="eliminarContacto(this)">Eliminar</button></td>' +
    '</tr>');
    
    $('#contactos_table tbody').append(nuevaFila);
    
    // Incrementar el índice para el siguiente contacto
    contactoIndex++;
}

// Función para eliminar una fila de contacto
function eliminarContacto(button) {
    $(button).closest('tr').remove();
}


<?php if($model->id): ?>
// Función para guardar los datos de contactos al hacer submit
$('#form-ticket').on('submit', function(e) {

   // alert($(this).serialize());
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: '<?= Url::to(['editar-contactos', 'id' => $model->id]) ?>',
        data: $(this).serialize(),
        success: function(response) {
            console.log('Los contactos se guardaron correctamente');
            $('#form-ticket')[0].submit();  // Esto enviará el formulario finalmente
        },
        error: function() {
            alert('Hubo un error al guardar los contactos.');
        }
    });
});
<?php endif ?>

</script>
