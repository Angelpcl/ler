<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\BootstrapTableAsset;
use kartik\daterange\DateRangePicker;
use app\models\ticket\Ticket;
use yii\widgets\Breadcrumbs;
use app\models\esys\EsysListaDesplegable;
use app\models\ticket\ClienteRazonSocial;
use kartik\date\DatePicker;

BootstrapTableAsset::register($this);

/* @var $this yii\web\View */

$this->params['breadcrumbs'][] = $this->title;
$this->params['breadcrumbs'][] = ['label' => 'admin', 'template' => "<li style='color: #3f5f8f; font-weight:bold;'>{link}</li>\n"];

$bttExport    = 'Tickets RHINUS' . ' - Tickets- ' . date('Y-m-d H.i');
$bttUrl       = Url::to(['tickets-json-btt']);
$bttUrlView   = Url::to(['view?id=']);
$bttUrlUpdate = Url::to(['update?id=']);
$bttUrlDelete = Url::to(['delete?id=']);

?>
<?php if (!isset(Yii::$app->user->identity)): ?>

  <div class="site-index">

    <div class="jumbotron">
      <h1>Paqueteria</h1>
    </div>
  </div>

<?php else: ?>

  <!-- Encabezado principal -->
  <div style="display: flex; justify-content: space-between; align-items: center;">
    <h1 style="font-size: 46px; font-weight: 800; color: #3f5f8f; margin: 0; padding: 0 0 30px 0;">Tickets</h1>
    <h3 style="font-size: 30px; font-weight: 600; color:#292929 ; margin: 0; padding: 0 0 30px 0;">
      ¡Bienvenido <b style="color: #3f5f8f;"><?= Yii::$app->user->identity->username ?></b>, al Sistema de Tickets!
    </h3>
  </div>
  <?php if (Yii::$app->user->can('admin')): ?>
  <!-- Contador de Tickets -->
  <div class="rhinus-kpis">

    <!-- Tickets Nuevos -->
    <div class="rhinus-kpi">
      <div class="rhinus-kpi-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#ffffff">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8m16 0v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6m16 0h-4a4 4 0 0 1-8 0H4" />
        </svg>
      </div>

      <div class="rhinus-kpi-meta">
        <div class="rhinus-kpi-label">Tickets Nuevos</div>
        <div class="rhinus-kpi-value" id="contador-nuevos"><?= $contadorNuevos ?></div>
      </div>
    </div>

    <!-- Tickets en Desarrollo -->
    <div class="rhinus-kpi">
      <div class="rhinus-kpi-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#ffffff">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m0 14v1m8-8h1M4 12H3m15.36 6.36l-.71-.71M6.34 6.34l-.71-.71m12.02 0l-.71.71M6.34 17.66l-.71.71" />
        </svg>
      </div>

      <div class="rhinus-kpi-meta">
        <div class="rhinus-kpi-label">Tickets en desarrollo</div>
        <div class="rhinus-kpi-value" id="contador-desarrollo"><?= $contadorDesarrollo ?></div>
      </div>
    </div>

    <!-- Tickets Finalizados -->
    <div class="rhinus-kpi">
      <div class="rhinus-kpi-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#ffffff">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10z" />
        </svg>
      </div>

      <div class="rhinus-kpi-meta">
        <div class="rhinus-kpi-label">Tickets Finalizados</div>
        <div class="rhinus-kpi-value" id="contador-finalizados"><?= $contadorFinalizados ?></div>
      </div>
    </div>

  </div>
<?php endif; ?>

 <div class="operacion-ticket-index">

  <!-- CONTENEDOR DE FILTRO -->
  <div class="btt-toolbar">
    <div class="mar-btm-5px">
      <div class="pad-btm-15px">

        <div class="rhinus-filter-wrap">
          <div class="rhinus-filterbar">

            <div class="rhinus-filter-left">
              <div class="rhinus-filter-label">
                <div class="rhinus-filter-title">Filtrar</div>
                <div class="rhinus-filter-sub">Fecha:</div>
              </div>

              <input type="date" id="input-datepicker" name="fecha"
                     class="form-control rhinus-input rhinus-date">

              <?= Html::dropDownList('status', null, Ticket::$statusList, [
                'class' => 'form-control rhinus-input rhinus-select',
                'prompt' => 'Selecciona estatus'
              ]) ?>

              <?= Html::dropDownList('producto', null, Ticket::$productoList, [
                'class' => 'form-control rhinus-input',
                'style' => 'display:none;',
                'prompt' => 'Selecciona producto'
              ]) ?>
            </div>

            <?= Html::a('Crear Ticket <i class="fa fa-plus"></i>', ['create'], [
              'class' => 'btn btn-primary rhinus-btn-create'
            ]) ?>

          </div>
        </div>

      </div>
    </div>
  </div>
    <!-- CONTENEDOR DE TABLA -->
    <div class="tabla-contenedor" style="margin-top: 30px;">
      <table class="bootstrap-table" style="width: 100%;"></table>
    </div>
  </div>
  
  <script type="text/javascript">
    $(document).ready(function() {

      var $filters = $('.btt-toolbar :input'),
        can = JSON.parse('<?= json_encode($can) ?>'),
        actions = function(value, row) {
          return [
           '<a href="<?= $bttUrlView ?>' + row.id + '" title="Ver ticket" class="fa fa-eye"></a>',
           (can.update ? '<a href="<?= $bttUrlUpdate ?>' + row.id + '" title="Editar ticket" class="fa fa-edit"></a>' : ''),
           (can.delete ? '<a href="<?= $bttUrlDelete ?>' + row.id + '" title="Eliminar ticket" class="fa fa-trash-o" data-confirm="¿Confirma que deseas eliminar este ticket?" data-method="post"></a>' : '')
          ].join('');
        },

        columns = [{
            field: 'id',
            title: 'ID',
            align: 'center',
            width: '60',
            sortable: true,
            switchable: false,
          },
          {
            field: 'cliente_razon_social_name',
            title: 'EMPRESA',
            sortable: true,
          },
          {
            field: 'clasificacion',
            title: 'TIPO',
            sortable: true,
          },
          {
            field: 'created_by',
            title: 'CREADO POR',
            sortable: true,
            formatter: btf.user.created_by,
          },
          {
            field: 'descripcion',
            title: 'DESCRIPCIÓN',
            sortable: true,
          },
          {
            field: 'status',
            title: 'ESTATUS',
            align: 'left',
            formatter: btf.status.ticket,
          },

          /*{
                    field: 'folio',
                    title: 'ASIGNADO A',
                    //sortable: true,
                }, 

               
                {
                    field: 'is_rembolso',
                    title: '¿Aplico reembolso?',
                    align: 'center',
                    formatter: btf.status.opt_check,
                }, 
                {
                    field: 'num_rembolso_realizados',
                    title: 'N° pagos realizados',
                    align: 'center',
                    sortable: true,
                    visible : false,
                },
                {
                    field: 'total_reembolsado',
                    title: 'Total Reembolsado',
                    align: 'center',
                    sortable: true,
                    visible : false,
                },
                {
                    field: 'total_a_reembolsar',
                    title: 'Total a Reembolsar',
                    align: 'center',
                    sortable: true,
                    visible : false,
                }, */
          {
            field: 'created_at',
            title: 'RECIBIDO',
            align: 'center',
            sortable: true,
            switchable: false,
            formatter: btf.time.date,
          },
          /*{
                    field: 'created_by',
                    title: 'Creado por',
                    sortable: true,
                    formatter: btf.user.created_by,
                },
                {
                    field: 'updated_at',
                    title: 'Modificado',
                    align: 'center',
                    sortable: true,
                    formatter: btf.time.date,
                },
                {
                    field: 'updated_by',
                    title: 'Modificado por',
                    sortable: true,
                    formatter: btf.user.updated_by,
                },*/
          {
            field: 'action',
            title: 'ACCIONES',
            align: 'center',
            switchable: false,
            width: '100',
            class: 'btt-icons',
            formatter: actions,
            tableexportDisplay: 'none',
          },
        ],
        params = {
          id: 'tickets',
          color: true,

          status_color: {
            <?= Ticket::STATUS_ACTIVE ?>: 'danger',
            <?= Ticket::STATUS_DESARROLLO ?>: 'warning',
            <?= Ticket::STATUS_CERRADO ?>: 'success',
            <?= Ticket::STATUS_PENDIENTE ?>: 'info',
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
            exportOptions: {
              "fileName": "<?= $bttExport ?>"
            },
            onDblClickRow: function(row, $element) {
              window.location.href = '<?= $bttUrlView ?>' + row.id;
            },

          }
        };

      bttBuilder = new MyBttBuilder(params);
      bttBuilder.refresh();

      $('#input-datepicker').on('change', function() {
        var filters = {};

        var fecha = $(this).val();
        if (fecha) filters['fecha'] = fecha;

        bttBuilder.refresh(filters);
      });
    });
  </script>


<?php if (Yii::$app->session->hasFlash('ticket_creado')): ?>

  <!-- Modal de Ticket Creado -->
  <div class="modal fade" id="modalTicketCreado" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="rhinus-head text-center">
          <div class="rhinus-badge">
            <i class="fa fa-ticket"></i> Registro exitoso
          </div>
        </div>
        <div class="modal-body rhinus-body">
          <div class="rhinus-icon">
            <i class="fa fa-check"></i>
          </div>
          <h3 class="rhinus-title">¡Ticket creado con éxito!</h3>
          <p class="rhinus-text">Tu ticket fue registrado y ya está en proceso de atención.</p>
          <button type="button" class="btn rhinus-btn" data-dismiss="modal">ACEPTAR</button>
        </div>
      </div>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      $('#modalTicketCreado').modal('show');
    });
  </script>
<?php endif; ?>
  <?php if (Yii::$app->session->hasFlash('warning')): ?>
    <!-- Modal para el warning -->
    <div class="modal fade" id="warningModal" tabindex="-1" role="dialog" aria-labelledby="warningModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px;">
          <div class="modal-header bg-warning" style="border-radius: 20px 20px 0 0;">
            <h5 class="modal-title" id="warningModalLabel" style="color: #7d5500; font-weight: bold;">
              ¡Aviso Importante!
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body text-center" style="padding: 30px 15px;">
            <i class="fa fa-exclamation-triangle fa-3x" style="color: #f39c12; margin-bottom: 10px;"></i>
            <h4 style="margin-top: 10px; color:#b36b00;"><?= Yii::$app->session->getFlash('warning') ?></h4>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-warning" data-dismiss="modal" style="border-radius: 9999px;">ACEPTAR</button>
          </div>
        </div>
      </div>
    </div>
    <script>
      $(document).ready(function() {
        $('#warningModal').modal('show');
      });
    </script>
  <?php endif; ?>
<?php endif ?>