<!-- views/hallazgo/list.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Hallazgos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'views/layout/header.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Lista de Hallazgos</h2>
            <p class="text-muted mb-0">
                Administre los hallazgos registrados en el sistema.
            </p>
        </div>
        <a href="index.php?entity=hallazgo&action=create" class="btn btn-primary">Crear Hallazgo</a>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="text-muted font-weight-bold small text-uppercase">
                        Proceso de origen
                    </label>

                    <select class="form-control" onchange="onChangeProcesoOrigen(this.value)">
                        <option value=""
                                <?= $idProcesoSeleccionado === '' ? 'selected' : '' ?>>
                            Todos los procesos
                        </option>
                        <?php foreach ($procesos as $proceso): ?>
                            <option
                                    value="<?= $proceso['id'] ?>"
                                    <?= $proceso['id'] === $idProcesoSeleccionado ? 'selected' : '' ?>>
                                <?= $proceso['nombre'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <?php if (!empty($hallazgos)): ?>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="thead-light">
                    <tr class="text-center">
                        <th class="align-middle" style="width:70px;">ID</th>
                        <th class="align-middle">Título</th>
                        <th class="align-middle">Descripción</th>
                        <th class="align-middle" style="min-width:140px;">Estado</th>
                        <th class="align-middle" style="min-width:150px;">Responsable</th>
                        <th class="align-middle">Proceso de Origen</th>
                        <th class="align-middle" style="min-width:180px;">Procesos Afectados</th>
                        <th class="align-middle" style="min-width:170px;">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($hallazgos as $hallazgo): ?>
                        <tr>
                            <td class="text-center align-middle">
                                <?= $hallazgo['id'] ?>
                            </td>
                            <td class="align-middle">
                                <?= $hallazgo['titulo'] ?>
                            </td>
                            <td class="align-middle">
                                <?= $hallazgo['descripcion'] ?>
                            </td>
                            <td class="align-middle">
                                <select class="form-control form-control-sm select-estado"
                                        data-estado-actual="<?= $hallazgo['id_estado'] ?>"
                                        onchange="onChangeEstadoHallazgo(this, <?= $hallazgo["id"] ?>)">
                                    <?php foreach ($estados as $estado): ?>
                                        <option
                                                value="<?= $estado['id'] ?>"
                                                <?= ($estado['id'] == $hallazgo['id_estado']) ? 'selected' : '' ?>>
                                            <?= $estado['nombre'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="align-middle">
                                <?= $hallazgo['usuario_nombre'] ?>
                            </td>
                            <td class="align-middle">
                                <?= $hallazgo['proceso_origen_nombre'] ?? "Sin definir" ?>
                            </td>
                            <td class="align-middle">
                                <ul class="mb-0 pl-3">
                                    <?php foreach ($hallazgo['procesos'] as $proceso): ?>
                                        <li><?= $proceso['nombre'] ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td class="align-middle">
                                <div class="d-flex flex-wrap justify-content-center">
                                    <a href="index.php?entity=hallazgo&action=show&id=<?= $hallazgo['id'] ?>"
                                       class="btn btn-info btn-sm m-1">
                                        Ver
                                    </a>
                                    <a href="index.php?entity=hallazgo&action=edit&id=<?= $hallazgo['id'] ?>"
                                       class="btn btn-warning btn-sm m-1">
                                        Editar
                                    </a>
                                    <a href="index.php?entity=hallazgo&action=delete&id=<?= $hallazgo['id'] ?>"
                                       class="btn btn-danger btn-sm m-1"
                                       onclick="return confirm('¿Está seguro?')">
                                        Eliminar
                                    </a>
                                    <?php if($hallazgo["id_resultado_prueba"]): ?>
                                        <a href="index.php?entity=auditoria&action=tareas&id=<?= $hallazgo['id_auditoria'] ?>&id_tarea=<?= $hallazgo['id_tarea'] ?>"
                                           class="btn btn-secondary btn-sm m-1">
                                            Prueba
                                        </a>
                                    <?php endif; ?>
                                    <a href="index.php?entity=hallazgo&action=planes_accion&id=<?= $hallazgo['id'] ?>"
                                       class="btn btn-secondary btn-sm m-1">
                                        Planes de Acción
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
            <div class="card-body text-center py-5">
                <h5 class="text-muted mb-3">No se encontraron resultados.</h5>
                <a href="index.php?entity=hallazgo&action=create" class="btn btn-primary">Crear Hallazgo</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
<script src="assets/js/toast.js"></script>
<script src="assets/js/hallazgo-list.js"></script>

</body>
</html>