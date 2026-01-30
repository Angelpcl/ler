<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\BootstrapTableAsset;
use kartik\daterange\DateRangePicker;
use app\models\ticket\Ticket;
use app\models\esys\EsysListaDesplegable;
use app\models\ticket\Proyectos;
BootstrapTableAsset::register($this);

/* @var $this yii\web\View 

$this->title = 'Proyectos';*/
$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'Proyectos', 'template' => "<li style='color: #0369a1; font-weight:bold;'>{link}</li>\n"];

$bttExport    = 'Proyectos LERCO'. ' - Proyectos LERCO - ' . date('Y-m-d H.i');
$bttUrl       = Url::to(['proyectos-json-btt']);
$bttUrlView   = Url::to(['update-proyecto?id=']);
$bttUrlUpdate = Url::to(['update-proyecto?id=']);
$bttUrlDelete = Url::to(['delete-proyecto?id=']);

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
            PROYECTOS |
        </h1>
        <img src="<?= Url::to('@web/img/Logo-Rhinos.png') ?>" alt="Logo" style="height: 50px; width: 150px;">
    </div>

    <!-- Botones de Crear -->
    <div class="form-group" style="margin: 0;">
        <div class="ibox" style="margin: 0;">
            <?= $can['create']
                ? Html::a(
                    '<i class="fa fa-plus-circle" aria-hidden="true"></i> CREAR PROYECTO',
                    ['create-proyecto'],
                    [
                        'class' => 'btn btn-success add',
                        'style' => 'background-color: #114d73; color: white; border-radius: 9999px; padding: 8px 20px; font-weight: 600;'
                    ]
                )
                : '' ?>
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
                        <?= Html::dropDownList('nombre_proyecto', null, \yii\helpers\ArrayHelper::map
                        (
                          Proyectos::find()->select(['id','nombre'])->where(['not',['nombre'=>null]])->all(),'id','nombre'),
                           [
                            'id' => 'nombre_proyecto',
                            'class' => 'form-control',
                            'style' => 'max-width: 170px;',
                            'prompt' => 'Selecciona proyecto',
                        ]) ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Aquí se renderiza la tabla -->
    <table class="bootstrap-table"></table>
</div>

<script type="text/javascript">
    let datosOriginales = [];

    $(document).ready(function(){

        var can = JSON.parse('<?= json_encode($can) ?>');

        var actions = function(value, row) {
            return [
                (can.update ? '<a href="<?= $bttUrlUpdate ?>' + row.id + '" title="Editar proyecto" class="fa fa-pencil"></a>' : ''),
                (can.delete ? '<a href="<?= $bttUrlDelete ?>' + row.id + '" title="Eliminar proyecto" class="fa fa-trash" data-confirm="¿Confirma que deseas eliminar el proyecto?" data-method="post"></a>' : '')
            ].join('');
        };

        var columns = [
            {
                field: 'id',
                title: 'ID',
                align: 'center',
                width: '60',
                sortable: true,
                switchable: false,
            },
            {
                field: 'nombre',
                title: 'PROYECTO',
                sortable: true,
            },
            {
                field: 'descripcion',
                title: 'DESCRIPCIÓN',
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
                tableexportDisplay: 'none',
            },
        ];

        var params = {
            id: 'tickets',
            color: true,
            status_color: {
                <?= Ticket::STATUS_ACTIVE ?>: 'danger',
                <?= Ticket::STATUS_PENDIENTE ?>: 'warning',
                <?= Ticket::STATUS_CERRADO ?>: 'success',
            },
            element: '.operacion-ticket-index',
            url: '<?= $bttUrl ?>',
            bootstrapTable: {
                columns: columns,
                showRefresh: false,
                showToggle: false,
                showColumns: false,
                showExport: false,
                showPaginationSwitch: false,
                search: false,
                toolbar: false,
                exportOptions: {"fileName": "<?= $bttExport ?>"},
                onDblClickRow: function(row, $element){
                    window.location.href = '<?= $bttUrlView ?>' + row.id;
                },
            }
        };

        bttBuilder = new MyBttBuilder(params);
        bttBuilder.refresh();

        // Almacena los datos originales cuando carga la tabla
        bttBuilder.bootstrapTable.on('load-success.bs.table', function(e, data) {
            datosOriginales = data.rows;
        });

        // Filtro en tiempo real para el input buscador
        $('#buscador-proyecto').on('keyup', function () {
            const texto = $(this).val().toLowerCase();

            const filtrados = texto === ''
                ? datosOriginales
                : datosOriginales.filter(row =>
                    row.nombre && row.nombre.toLowerCase().includes(texto)
                );

            bttBuilder.table.bootstrapTable('load', filtrados);
        });

    });
</script>


<?php endif ?>