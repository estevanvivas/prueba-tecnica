<!-- views/incidente/planes_accion.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Incidentes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'views/layout/header.php'; ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Planes de Acción</h2>
        </div>
        <button class="btn btn-primary"
                data-toggle="modal"
                data-target="#modalCrearPlan">
            Crear Plan de Acción
        </button>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong><?= $etiquetaVisible ?></strong>
            <span class="badge badge-light border px-3 py-2">
                ID: <?= $registro['id'] ?>
            </span>
        </div>
        <div class="card-body">
            <small class="text-muted text-uppercase font-weight-bold">
                Descripción
            </small>
            <div class="border rounded bg-light p-3 mt-2">
                <?= nl2br(htmlspecialchars($registro['descripcion'])) ?>
            </div>
        </div>
    </div>
    <div class="card shadow-sm">
        <?php if (!empty($planesAccion)): ?>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="thead-light">
                        <tr class="text-center">
                            <th class="align-middle" style="width:70px;">ID</th>
                            <th class="align-middle">Descripción</th>
                            <th class="align-middle" style="min-width:170px;">Responsable</th>
                            <th class="align-middle" style="min-width:130px;">Fecha Inicio</th>
                            <th class="align-middle" style="min-width:130px;">Fecha Fin</th>
                            <th class="align-middle" style="min-width:150px;">Estado</th>
                            <th class="align-middle" style="min-width:160px;">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($planesAccion as $plan): ?>
                            <tr>
                                <td class="text-center align-middle">
                                    <?= $plan['id'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['descripcion'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['usuario_nombre'] ?>
                                </td>
                                <td class="align-middle text-center">
                                    <?= $plan['fecha_inicio'] ?>
                                </td>
                                <td class="align-middle text-center">
                                    <?= $plan['fecha_fin'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['estado_nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex flex-wrap justify-content-center">
                                        <button class="btn btn-warning btn-sm m-1"
                                                data-toggle="modal"
                                                data-target="#modalEditarPlan<?= $plan['id'] ?>">
                                            Editar
                                        </button>
                                        <a href="<?= $targetUrl ?>&delete_plan=<?= $plan['id'] ?>"
                                           class="btn btn-danger btn-sm m-1"
                                           onclick="return confirm('¿Está seguro de eliminar este plan de acción?')">
                                            Eliminar
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Editar -->
                            <div class="modal fade" id="modalEditarPlan<?= $plan['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="modalEditarPlanLabel<?= $plan['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <form action="<?= $targetUrl ?>" method="POST">
                                            <input type="hidden" name="action_plan" value="edit">
                                            <input type="hidden" name="id_plan_accion" value="<?= $plan['id'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalEditarPlanLabel<?= $plan['id'] ?>">
                                                    Editar Plan de Acción
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Descripción</label>
                                                    <textarea class="form-control" name="descripcion" required><?= $plan['descripcion'] ?></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label>Usuario Responsable</label>
                                                    <select class="form-control" name="id_usuario" required>
                                                        <?php foreach ($usuarios as $usuario): ?>
                                                            <option value="<?= $usuario['id'] ?>"
                                                                    <?= $usuario['id'] == $plan['id_usuario'] ? 'selected' : '' ?>>
                                                                <?= $usuario['nombre'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Fecha Inicio</label>
                                                    <input type="date" class="form-control" name="fecha_inicio" value="<?= $plan['fecha_inicio'] ?>" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Fecha Fin</label>
                                                    <input type="date" class="form-control" name="fecha_fin" value="<?= $plan['fecha_fin'] ?>" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Estado</label>
                                                    <select class="form-control" name="id_estado" required>
                                                        <?php foreach ($estados as $estado): ?>
                                                            <option value="<?= $estado['id'] ?>"
                                                                    <?= $estado['id'] == $plan['id_estado'] ? 'selected' : '' ?>>
                                                                <?= $estado['nombre'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="card-body text-center py-5">
                <h5 class="text-muted mb-3">
                    No hay planes de acción registrados
                </h5>
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearPlan">Crear Plan de Acción
                </button>
            </div>
        <?php endif; ?>
    </div>
    <div class="mt-3 text-right">
        <a href="<?= $indexUrl ?>" class="btn btn-secondary">Volver</a>
    </div>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="modalCrearPlan" tabindex="-1" role="dialog" aria-labelledby="modalCrearPlanLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= $targetUrl ?>" method="POST">
                <input type="hidden" name="action_plan" value="create">
                <div class="modal-header">
                    <h5 class="modal-title"
                        id="modalCrearPlanLabel">
                        Crear Plan de Acción
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea class="form-control" name="descripcion" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Usuario Responsable</label>
                        <select class="form-control" name="id_usuario" required>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?= $usuario['id'] ?>">
                                    <?= $usuario['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha Inicio</label>
                        <input type="date" class="form-control" name="fecha_inicio" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha Fin</label>
                        <input type="date" class="form-control" name="fecha_fin" required>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select class="form-control"
                                name="id_estado"
                                required>
                            <?php foreach ($estados as $estado): ?>
                                <option value="<?= $estado['id'] ?>">
                                    <?= $estado['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Crear</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>

</body>
</html>