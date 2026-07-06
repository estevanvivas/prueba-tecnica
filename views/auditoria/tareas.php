<!-- views/auditoria/tareas.php -->
<?php
// Mapa por id y cálculo de nivel jerárquico (para indentar el listado)
$byId = [];
foreach ($tareas as $t) {
    $byId[$t['id']] = $t;
}
if (!function_exists('nivelTarea')) {
    function nivelTarea($t, $byId)
    {
        $n = 0;
        $p = $t['id_padre'];
        $g = 0;
        while (!empty($p) && isset($byId[$p]) && $g < 50) {
            $n++;
            $p = $byId[$p]['id_padre'];
            $g++;
        }
        return $n;
    }
}
// Colores de estado (paleta del manual)
$colores = [
        'Activa' => '#28a745', 'Completada' => '#007bff', 'Fallida' => '#6f42c1',
        'Indefinida' => '#adb5bd', 'Suspendida' => '#fd7e14'
];
// Rango de fechas para el Gantt
$min = null;
$max = null;
foreach ($tareas as $t) {
    if (!empty($t['fecha_inicio'])) {
        $d = strtotime($t['fecha_inicio']);
        if ($min === null || $d < $min) $min = $d;
    }
    if (!empty($t['fecha_fin'])) {
        $d = strtotime($t['fecha_fin']);
        if ($max === null || $d > $max) $max = $d;
    }
}
$totalDias = ($min !== null && $max !== null) ? max(1, round(($max - $min) / 86400) + 1) : 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tareas del Plan <?= $plan['id'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }

        .tareas-page .card {
            border: 1px solid rgba(0, 0, 0, 0.075);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0;
        }

        .plan-summary {
            line-height: 1.55;
        }

        .gantt-wrapper {
            min-width: 760px;
        }

        .gantt-row {
            display: flex;
            align-items: stretch;
            border-bottom: 1px solid #dee2e6;
            min-height: 34px;
        }

        .gantt-row:last-child {
            border-bottom: 0;
        }

        .gantt-label {
            width: 320px;
            flex: 0 0 320px;
            padding: 7px 10px;
            font-size: 13px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            border-right: 1px solid #dee2e6;
            background: #fff;
        }

        .gantt-track {
            position: relative;
            flex: 1 1 auto;
            min-width: 360px;
            height: auto;
            background: repeating-linear-gradient(to right, #f8f9fa, #f8f9fa 13px, #edf0f2 13px, #edf0f2 14px);
        }

        .gantt-bar {
            position: absolute;
            top: 8px;
            height: 18px;
            border-radius: 3px;
            color: #fff;
            font-size: 11px;
            line-height: 18px;
            padding: 0 6px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.18);
        }

        .gantt-bar .progreso {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            background: rgba(0, 0, 0, 0.25);
            border-radius: 3px 0 0 3px;
        }

        .gantt-header {
            display: flex;
            font-weight: 600;
            background: #f1f3f5;
            border-bottom: 1px solid #dee2e6;
            color: #495057;
        }

        .gantt-header .gantt-label {
            background: #f1f3f5;
        }

        .gantt-date {
            position: absolute;
            top: 7px;
            font-size: 12px;
            color: #6c757d;
        }

        .estado-cuadro {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 3px;
            margin-right: 6px;
            vertical-align: middle;
            border: 1px solid rgba(0, 0, 0, 0.2);
        }

        .leyenda span {
            margin-right: 14px;
            font-size: 12px;
            white-space: nowrap;
        }

        .modal-lg-custom {
            max-width: 80%;
        }

        .modal-content {
            border: 0;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .15);
        }
    </style>
</head>
<body>
<?php include 'views/layout/header.php'; ?>
<div class="container py-4 tareas-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2 class="mb-1">Tareas del Plan</h2>
            <p class="text-muted mb-0">
                <?= $plan['nombre'] ?>
            </p>
        </div>
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearTarea">Agregar Tarea</button>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-8 plan-summary">
                    <label class="text-muted font-weight-bold small text-uppercase mb-1">
                        Alcance del Plan
                    </label>
                    <p class="mb-lg-0"><?= $plan['alcance'] ?></p>
                </div>
                <div class="col-lg-4">
                    <label class="text-muted font-weight-bold small text-uppercase mb-2">
                        Estados
                    </label>
                    <div class="leyenda">
                        <?php foreach ($colores as $est => $col): ?>
                            <span><span class="estado-cuadro" style="background: <?= $col ?>"></span><?= $est ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====================== GANTT ====================== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="section-title">Cronograma (Gantt)</h4>
            <span class="text-muted small"><?= count($tareas) ?> tareas</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <div class="gantt-wrapper">
                    <div class="gantt-header">
                        <div class="gantt-label">Tarea</div>
                        <div class="gantt-track" style="background:#f1f3f5;">
                            <span class="gantt-date" style="left:10px;"><?= $min ? date('d/m/Y', $min) : '' ?></span>
                            <span class="gantt-date" style="right:10px;"><?= $max ? date('d/m/Y', $max) : '' ?></span>
                        </div>
                    </div>
                    <?php foreach ($tareas as $t): ?>
                        <?php
                        $nivel = nivelTarea($t, $byId);
                        $color = $colores[$t['estado_tarea']] ?? '#6c757d';
                        $left = 0;
                        $width = 0;
                        if (!empty($t['fecha_inicio']) && !empty($t['fecha_fin']) && $min !== null) {
                            $ini = strtotime($t['fecha_inicio']);
                            $fin = strtotime($t['fecha_fin']);
                            $off = round(($ini - $min) / 86400);
                            $dur = max(1, round(($fin - $ini) / 86400) + 1);
                            $left = ($off / $totalDias) * 100;
                            $width = ($dur / $totalDias) * 100;
                        }
                        ?>
                        <div class="gantt-row">
                            <div class="gantt-label" style="padding-left: <?= 10 + $nivel * 20 ?>px;">
                                <?php if ($nivel > 0): ?>↳ <?php endif; ?><?= $t['codigo'] ?> <?= $t['nombre'] ?>
                            </div>
                            <div class="gantt-track">
                                <?php if ($width > 0): ?>
                                    <div class="gantt-bar"
                                         style="left: <?= $left ?>%; width: <?= $width ?>%; background: <?= $color ?>;"
                                         title="<?= $t['nombre'] ?> (<?= $t['progreso'] ?>%)">
                                        <div class="progreso" style="width: <?= (int)$t['progreso'] ?>%;"></div>
                                        <span style="position:relative;"><?= $t['progreso'] ?>%</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ====================== LISTADO JERÁRQUICO ====================== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h4 class="section-title">Listado jerarquico de tareas</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-sm mb-0">
                    <thead class="thead-light">
                    <tr class="text-center">
                        <th class="align-middle">Estado</th>
                        <th class="align-middle">Código</th>
                        <th class="align-middle">Nombre</th>
                        <th class="align-middle">Responsable</th>
                        <th class="align-middle">Inicio</th>
                        <th class="align-middle">Fin</th>
                        <th class="align-middle">Dur. est.</th>
                        <th class="align-middle">Dur. real</th>
                        <th class="align-middle">Prioridad</th>
                        <th class="align-middle">Progreso</th>
                        <th class="align-middle">Estructura</th>
                        <th class="align-middle" style="min-width: 130px">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tareas as $t): ?>
                        <?php $nivel = nivelTarea($t, $byId);
                        $color = $colores[$t['estado_tarea']] ?? '#6c757d'; ?>
                        <tr>
                            <td class="align-middle"><span class="estado-cuadro"
                                                           style="background: <?= $color ?>"></span><?= $t['estado_tarea'] ?>
                            </td>
                            <td class="align-middle"><?= $t['codigo'] ?></td>
                            <td class="align-middle"
                                style="padding-left: <?= 8 + $nivel * 20 ?>px;"><?php if ($nivel > 0): ?>↳ <?php endif; ?><?= $t['nombre'] ?></td>
                            <td class="align-middle"><?= $t['responsable_nombre'] ?></td>
                            <td class="align-middle"><?= $t['fecha_inicio'] ?></td>
                            <td class="align-middle"><?= $t['fecha_fin'] ?></td>
                            <td class="align-middle"><?= $t['duracion_estimada'] ?> d</td>
                            <td class="align-middle"><?= $t['duracion_real'] ?> d</td>
                            <td class="align-middle"><?= $t['prioridad'] ?></td>
                            <td class="align-middle"><?= $t['progreso'] ?>%</td>
                            <td class="align-middle">
                                <div class="d-flex flex-wrap justify-content-center">
                                    <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&mover_arriba=<?= $t['id'] ?>"
                                       class="btn btn-light btn-sm m-1" title="Mover arriba">&#9650;</a>
                                    <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&mover_abajo=<?= $t['id'] ?>"
                                       class="btn btn-light btn-sm m-1" title="Mover abajo">&#9660;</a>
                                    <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&indentar=<?= $t['id'] ?>"
                                       class="btn btn-light btn-sm m-1" title="Indentar (subtarea)">&rarr;</a>
                                    <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&desindentar=<?= $t['id'] ?>"
                                       class="btn btn-light btn-sm m-1" title="Desindentar">&larr;</a>
                                </div>
                            </td>
                            <td class="align-middle">
                                <div class="d-flex flex-wrap justify-content-center">
                                    <button class="btn btn-warning btn-sm m-1" data-toggle="modal"
                                            data-target="#modalEditarTarea<?= $t['id'] ?>">Editar
                                    </button>
                                    <a class="btn btn-danger btn-sm m-1"
                                       href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&delete_tarea=<?= $t['id'] ?>"
                                       onclick="return confirm('¿Eliminar esta tarea y sus subtareas?')">Eliminar</a>
                                    <button class="btn btn-success btn-sm m-1" data-toggle="modal"
                                            data-target="#modalPR<?= $t['id'] ?>">Pruebas y Resultados
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php foreach ($tareas as $t): ?>
        <!-- ===== Modal EDITAR TAREA ===== -->
        <div class="modal fade" id="modalEditarTarea<?= $t['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>" method="POST">
                        <input type="hidden" name="action_tarea" value="edit">
                        <input type="hidden" name="id_tarea" value="<?= $t['id'] ?>">
                        <div class="modal-header"><h5 class="modal-title">Editar Tarea</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group"><label>Código</label><input type="text" class="form-control"
                                                                                name="codigo"
                                                                                value="<?= $t['codigo'] ?>"></div>
                            <div class="form-group"><label>Nombre *</label><input type="text" class="form-control"
                                                                                  name="nombre"
                                                                                  value="<?= $t['nombre'] ?>" required>
                            </div>
                            <div class="form-group"><label>Descripción</label><textarea class="form-control"
                                                                                        name="descripcion"><?= $t['descripcion'] ?></textarea>
                            </div>
                            <div class="form-group"><label>Responsable *</label>
                                <select class="form-control" name="id_responsable" required>
                                    <?php foreach ($usuarios as $u): ?>
                                        <option value="<?= $u['id'] ?>" <?= ($u['id'] == $t['id_responsable']) ? 'selected' : '' ?>><?= $u['nombre'] ?></option>
                                    <?php endforeach; ?>
                                </select></div>
                            <div class="form-group"><label>Fecha Inicio *</label><input type="date" class="form-control"
                                                                                        name="fecha_inicio"
                                                                                        value="<?= $t['fecha_inicio'] ?>"
                                                                                        required></div>
                            <div class="form-group"><label>Fecha Fin *</label><input type="date" class="form-control"
                                                                                     name="fecha_fin"
                                                                                     value="<?= $t['fecha_fin'] ?>"
                                                                                     required></div>
                            <div class="form-group"><label>Duración estimada (días) *</label><input type="number"
                                                                                                    class="form-control"
                                                                                                    name="duracion_estimada"
                                                                                                    value="<?= $t['duracion_estimada'] ?>"
                                                                                                    required></div>
                            <div class="form-group"><label>Duración real (días)</label><input type="number"
                                                                                              class="form-control"
                                                                                              name="duracion_real"
                                                                                              value="<?= $t['duracion_real'] ?>">
                            </div>
                            <div class="form-group"><label>Prioridad *</label>
                                <select class="form-control" name="prioridad" required>
                                    <option value="Alta" <?= ($t['prioridad'] == 'Alta') ? 'selected' : '' ?>>Alta
                                    </option>
                                    <option value="Media" <?= ($t['prioridad'] == 'Media') ? 'selected' : '' ?>>Media
                                    </option>
                                    <option value="Baja" <?= ($t['prioridad'] == 'Baja') ? 'selected' : '' ?>>Baja
                                    </option>
                                </select></div>
                            <div class="form-group"><label>Costo estimado</label><input type="number" step="0.01"
                                                                                        class="form-control"
                                                                                        name="costo_estimado"
                                                                                        value="<?= $t['costo_estimado'] ?>">
                            </div>
                            <div class="form-group"><label>% Progreso</label><input type="number" class="form-control"
                                                                                    name="progreso"
                                                                                    value="<?= $t['progreso'] ?>"></div>
                            <div class="form-group"><label>Estado *</label>
                                <select class="form-control" name="estado_tarea" required>
                                    <?php foreach (array_keys($colores) as $est): ?>
                                        <option value="<?= $est ?>" <?= ($t['estado_tarea'] == $est) ? 'selected' : '' ?>><?= $est ?></option>
                                    <?php endforeach; ?>
                                </select></div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Modificar</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php foreach ($tareas as $t): ?>

        <!-- ===== Modal PRUEBAS Y RESULTADOS ===== -->
        <div class="modal fade" id="modalPR<?= $t['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg-custom" role="document">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Pruebas y Resultados — <?= $t['nombre'] ?></h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <h6>Pruebas de la tarea</h6>
                        <table class="table table-sm table-bordered">
                            <thead>
                            <tr class="text-center">
                                <th class="align-middle">Código</th>
                                <th class="align-middle">Nombre</th>
                                <th class="align-middle">Tipo</th>
                                <th class="align-middle">Estado</th>
                                <th class="align-middle">Acción</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($t['pruebas'] as $pr): ?>
                                <tr>
                                    <td class="align-middle"><?= $pr['codigo'] ?></td>
                                    <td class="align-middle"><?= $pr['nombre'] ?></td>
                                    <td class="align-middle"><?= $pr['tipo'] ?></td>
                                    <td class="align-middle"><?= $pr['estado_prueba'] ?></td>
                                    <td class="align-middle">
                                        <div class="d-flex flex-wrap justify-content-center">
                                            <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&delete_prueba=<?= $pr['id'] ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Eliminar esta prueba?')">
                                                Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>

                        <form action="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>" method="POST"
                              class="border rounded p-3 mb-4 bg-light">
                            <input type="hidden" name="action_prueba" value="create">
                            <input type="hidden" name="id_tarea" value="<?= $t['id'] ?>">
                            <div class="form-row">
                                <div class="form-group col-md-6"><label>Nombre *</label><input type="text"
                                                                                               class="form-control"
                                                                                               name="nombre" required>
                                </div>
                                <div class="form-group col-md-3"><label>Código</label><input type="text"
                                                                                             class="form-control"
                                                                                             name="codigo"></div>
                                <div class="form-group col-md-3"><label>Tipo *</label>
                                    <select class="form-control" name="tipo" required>
                                        <option value="Funcional">Funcional</option>
                                        <option value="Técnica">Técnica</option>
                                        <option value="Incursión">Incursión</option>
                                    </select></div>
                            </div>
                            <div class="form-group"><label>Descripción</label><textarea class="form-control"
                                                                                        name="descripcion"></textarea>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4"><label>Categoría</label><input type="text"
                                                                                                class="form-control"
                                                                                                name="categoria"></div>
                                <div class="form-group col-md-4"><label>Subcategoría</label><input type="text"
                                                                                                   class="form-control"
                                                                                                   name="subcategoria">
                                </div>
                                <div class="form-group col-md-4"><label>Estado</label>
                                    <select class="form-control" name="estado_prueba">
                                        <option value="Incompleta">Incompleta</option>
                                        <option value="En desarrollo">En desarrollo</option>
                                        <option value="Finalizada">Finalizada</option>
                                    </select></div>
                            </div>
                            <input type="hidden" name="id_creador" value="<?= $t['id_responsable'] ?>">
                            <button type="submit" class="btn btn-primary btn-sm">Agregar prueba</button>
                        </form>

                        <h6>Resultados registrados (a partir de las pruebas)</h6>
                        <table class="table table-sm table-bordered">
                            <thead>
                            <tr class="text-center">
                                <th class="align-middle">Prueba aplicada</th>
                                <th class="align-middle">Tipo</th>
                                <th class="align-middle">Descripción</th>
                                <th class="align-middle">Observaciones</th>
                                <th class="align-middle">Fecha</th>
                                <th class="align-middle">Por</th>
                                <th class="align-middle">Acción</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($t['resultados'] as $res): ?>
                                <tr>
                                    <td class="align-middle"><?= $res['prueba_codigo'] ?> <?= $res['prueba_nombre'] ?></td>
                                    <td class="align-middle"><?= $res['tipo'] ?></td>
                                    <td class="align-middle"><?= $res['descripcion'] ?></td>
                                    <td class="align-middle"><?= $res['observaciones'] ?></td>
                                    <td class="align-middle"><?= $res['fecha_observacion'] ?></td>
                                    <td class="align-middle"><?= $res['usuario_nombre'] ?></td>
                                    <td class="align-middle">
                                        <div class="d-flex flex-wrap justify-content-center">
                                            <?php if (strtolower($res["tipo"]) === "hallazgo"): ?>
                                                <?php if (!is_null($res["hallazgo_id"])): ?>
                                                    <a href="index.php?entity=hallazgo&action=show&id=<?= $res['hallazgo_id'] ?>"
                                                       class="btn btn-secondary btn-sm m-1">
                                                        Ver Hallazgo
                                                    </a>
                                                <?php else: ?>
                                                    <a href="index.php?entity=hallazgo&action=create&id_resultado_prueba=<?= $res['id'] ?>"
                                                       class="btn btn-secondary btn-sm m-1">
                                                        Crear Hallazgo
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>&delete_resultado=<?= $res['id'] ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Eliminar este resultado?')">
                                                Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>

                        <form action="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>" method="POST"
                              class="border rounded p-3 bg-light">
                            <input type="hidden" name="action_resultado" value="create">
                            <div class="form-row">
                                <div class="form-group col-md-6"><label>Prueba aplicada *</label>
                                    <select class="form-control" name="id_prueba" required>
                                        <?php foreach ($t['pruebas'] as $pr): ?>
                                            <option value="<?= $pr['id'] ?>"><?= $pr['codigo'] ?>
                                                - <?= $pr['nombre'] ?></option>
                                        <?php endforeach; ?>
                                    </select></div>
                                <div class="form-group col-md-3"><label>Tipo</label>
                                    <select class="form-control" name="tipo">
                                        <option value="Resultado">Resultado</option>
                                        <option value="Observación">Observación</option>
                                        <option value="Hallazgo">Hallazgo</option>
                                        <option value="Seguimiento">Seguimiento</option>
                                    </select></div>
                                <div class="form-group col-md-3"><label>Fecha</label><input type="date"
                                                                                            class="form-control"
                                                                                            name="fecha_observacion">
                                </div>
                            </div>
                            <div class="form-group"><label>Descripción</label><textarea class="form-control"
                                                                                        name="descripcion"></textarea>
                            </div>
                            <div class="form-group"><label>Observaciones</label><textarea class="form-control"
                                                                                          name="observaciones"></textarea>
                            </div>
                            <div class="form-group"><label>Realizado por</label>
                                <select class="form-control" name="id_usuario">
                                    <?php foreach ($usuarios as $u): ?>
                                        <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
                                    <?php endforeach; ?>
                                </select></div>
                            <button type="submit" class="btn btn-success btn-sm">Registrar resultado</button>
                        </form>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- ===== Modal CREAR TAREA ===== -->
    <div class="modal fade" id="modalCrearTarea" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>" method="POST">
                    <input type="hidden" name="action_tarea" value="create">
                    <div class="modal-header"><h5 class="modal-title">Crear Tarea</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group"><label>Código</label><input type="text" class="form-control"
                                                                            name="codigo"></div>
                        <div class="form-group"><label>Nombre *</label><input type="text" class="form-control"
                                                                              name="nombre" required></div>
                        <div class="form-group"><label>Descripción</label><textarea class="form-control"
                                                                                    name="descripcion"></textarea></div>
                        <div class="form-group"><label>Subtarea de (opcional)</label>
                            <select class="form-control" name="id_padre">
                                <option value="">— Tarea principal —</option>
                                <?php foreach ($tareas as $tp): ?>
                                    <option value="<?= $tp['id'] ?>"><?= $tp['codigo'] ?>- <?= $tp['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="form-group"><label>Responsable *</label>
                            <select class="form-control" name="id_responsable" required>
                                <?php foreach ($usuarios as $u): ?>
                                    <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select></div>
                        <div class="form-group"><label>Fecha Inicio *</label><input type="date" class="form-control"
                                                                                    name="fecha_inicio" required></div>
                        <div class="form-group"><label>Fecha Fin *</label><input type="date" class="form-control"
                                                                                 name="fecha_fin" required></div>
                        <div class="form-group"><label>Duración estimada (días) *</label><input type="number"
                                                                                                class="form-control"
                                                                                                name="duracion_estimada"
                                                                                                required></div>
                        <div class="form-group"><label>Duración real (días)</label><input type="number"
                                                                                          class="form-control"
                                                                                          name="duracion_real"
                                                                                          value="0"></div>
                        <div class="form-group"><label>Prioridad *</label>
                            <select class="form-control" name="prioridad" required>
                                <option value="Alta">Alta</option>
                                <option value="Media">Media</option>
                                <option value="Baja">Baja</option>
                            </select></div>
                        <div class="form-group"><label>Costo estimado</label><input type="number" step="0.01"
                                                                                    class="form-control"
                                                                                    name="costo_estimado"></div>
                        <div class="form-group"><label>% Progreso</label><input type="number" class="form-control"
                                                                                name="progreso" value="0"></div>
                        <div class="form-group"><label>Estado *</label>
                            <select class="form-control" name="estado_tarea" required>
                                <?php foreach (array_keys($colores) as $est): ?>
                                    <option value="<?= $est ?>"><?= $est ?></option>
                                <?php endforeach; ?>
                            </select></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-3 text-right">
        <a href="index.php?entity=auditoria&action=index" class="btn btn-secondary">Volver a Auditorías</a>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function () {
        const params = new URLSearchParams(window.location.search);
        const idTarea = params.get('id_tarea');

        if (idTarea) {
            const modal = $('#modalPR' + idTarea);
            modal.modal('show');

            const url = new URL(window.location.href);
            modal.on('hidden.bs.modal', function () {
                url.searchParams.delete('id_tarea');
                history.replaceState({}, '', url);
            });
        }
    });
</script>
</body>
</html>
