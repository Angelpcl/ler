<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\BootstrapTableAsset;
use kartik\daterange\DateRangePicker;
use app\models\ticket\Ticket;
use app\models\esys\EsysListaDesplegable;
use app\models\ticket\Productos;
BootstrapTableAsset::register($this);

/* @var $this yii\web\View 
$this->title = 'Productos';*/

$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'Productos', 'template' => "<li style='color: #0369a1; font-weight:bold;'>{link}</li>\n"];

$bttExport    = 'Tickets LERCO'. ' - ' . $this->title . ' - ' . date('Y-m-d H.i');
$bttUrl       = Url::to(['productos-json-btt']);
$bttUrlView   = Url::to(['update-producto?id=']);
$bttUrlUpdate = Url::to(['update-producto?id=']);
$bttUrlDelete = Url::to(['delete-producto?id=']);


?>
<?php if (!isset(Yii::$app->user->identity)): ?>

<div class="site-index">

    <div class="jumbotron">
        <h1>Paqueteria</h1>
    </div>
</div>

<?php else: ?>


<div style="display: flex; justify-content: space-between; align-items: center;">

    <!-- Agrupamos título + logo -->
    <div style="display: flex; align-items: center; gap: 10px;">
        <h1 style="font-size: 46px; font-weight: 800; color: #0369a1; margin: 0;">
            PRODUCTOS |
        </h1>
        <img src="<?= Url::to('@web/img/Logo-Rhinos.png') ?>" alt="Logo" style="height: 50px; width: 150px;">
    </div>

    <!-- Botones de Crear -->
    <div class="form-group">
        <div class="ibox ">
        <?= $can['create']?
        Html::a('<i class="fa fa-plus-circle" aria-hidden="true"></i> CREAR PRODUCTO', ['create-producto'], 
        [
            'class' => 'btn btn-success add',
            'style' => 'background-color: #0b4970; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;']): '' ?>
        </div>
    </div>

</div>


<div class="operacion-ticket-index">
   
     <div class="btt-toolbar">
        <div class="mar-btm-5px">
            <div class="pad-btm-15px">

                <!-- Contenedor centrado del buscador -->
                <div style="width: 100%; display: flex; justify-content: center;">
                    <div style="margin-top: 20px; padding: 10px; border-radius: 15px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <!-- Input para filtrar por proyecto -->
                        <?= Html::dropDownList('nombre_producto', null, \yii\helpers\ArrayHelper::map
                        (
                          Productos::find()->select(['id','nombre'])->where(['not',['nombre'=>null]])->all(),'id','nombre'),
                           [
                            'id' => 'nombre_producto',
                            'class' => 'form-control',
                            'style' => 'max-width: 170px;',
                            'prompt' => 'Selecciona producto',
                        ]) ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <table class="bootstrap-table"></table>
</div>

<script type="text/javascript">
    $(document).ready(function(){

         var  $filters = $('.btt-toolbar :input'),
            can     = JSON.parse('<?= json_encode($can) ?>'),
            actions = function(value, row) { return [
                /*'<a href="<?= $bttUrlView ?>' + row.id + '" title="Ver ticket" class="fa fa-eye"></a>', */
                (can.update? '<a href="<?= $bttUrlUpdate ?>' + row.id + '" title="Editar ticket" class="fa fa-pencil"></a>': ''),
                (can.delete? '<a href="<?= $bttUrlDelete ?>' + row.id + '" title="Eliminar ticket" class="fa fa-trash" data-confirm="¿Confirma que deseas eliminar el producto?" data-method="post"></a>': '')
            ].join(''); },
            columns = [
                {
                    field: 'id',
                    title: 'ID',
                    align: 'center',
                    width: '60',
                    sortable: true,
                    switchable:false,
                },
                {
                    field: 'nombre',
                    title: 'PRODUCTO',
                    sortable: true,
                },
                /*{
                    field: 'folio',
                    title: 'Folio',
                    sortable: true,
                }, */
                {
                    field: 'descripcion',
                    title: 'DESCRIPCION',
                    sortable: true,
                },
               
              
                {
                    field: 'action',
                    title: 'Acciones',
                    align: 'center',
                    switchable: false,
                    width: '100',
                    class: 'btt-icons',
                    formatter: actions,
                    tableexportDisplay:'none',
                },
            ],
            params = {
                id      : 'tickets',
                color   : true,
                status_color : {
                    <?= Ticket::STATUS_ACTIVE ?>    : 'danger',
                    <?= Ticket::STATUS_PENDIENTE ?> : 'warning',
                    <?= Ticket::STATUS_CERRADO ?>   : 'success',
                },
                element : '.operacion-ticket-index',
                url     : '<?= $bttUrl ?>',

                bootstrapTable : {
                    columns : columns,
                    showRefresh: false,
                    showToggle: false,
                    showColumns: false,
                    showExport: false,
                    showPaginationSwitch: false,
                    search: false,
                    toolbar: false,
                    exportOptions : {"fileName":"<?= $bttExport ?>"},
                    onDblClickRow : function(row, $element){
                        window.location.href = '<?= $bttUrlView ?>' + row.id;
                    },

                }
            };

        bttBuilder = new MyBttBuilder(params);
        bttBuilder.refresh();
    });


</script>

<?php endif ?>