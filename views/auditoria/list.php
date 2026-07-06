<!-- views/auditoria/list.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Auditorías</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'views/layout/header.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Listado de Auditorías</h2>
            <p class="text-muted mb-0">
                Administre los planes de auditoría registrados en el sistema.
            </p>
        </div>
        <a href="index.php?entity=auditoria&action=create" class="btn btn-primary">Agregar Auditoría</a>
    </div>

    <div class="card shadow-sm">
        <?php if (!empty($planes)): ?>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="thead-light">
                        <tr class="text-center">
                            <th class="align-middle">Código</th>
                            <th class="align-middle">Nombre</th>
                            <th class="align-middle">Tipo</th>
                            <th class="align-middle">Alcance</th>
                            <th class="align-middle">Inicio</th>
                            <th class="align-middle">Fin</th>
                            <th class="align-middle">Estado</th>
                            <th class="align-middle">Responsable</th>
                            <th class="align-middle">Creador</th>
                            <th class="align-middle" style="min-width: 150px">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($planes as $plan): ?>
                            <tr>
                                <td class="align-middle">
                                    <?= $plan['codigo'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['tipo_plan'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['alcance'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['fecha_inicio'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['fecha_fin'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['estado_nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['responsable_nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $plan['creador_nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex flex-wrap justify-content-center">
                                        <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>"
                                           class="btn btn-secondary btn-sm m-1">
                                            Tareas
                                        </a>
                                        <a href="index.php?entity=auditoria&action=show&id=<?= $plan['id'] ?>"
                                           class="btn btn-info btn-sm m-1">
                                            Ver
                                        </a>
                                        <a href="index.php?entity=auditoria&action=edit&id=<?= $plan['id'] ?>"
                                           class="btn btn-warning btn-sm m-1">
                                            Editar
                                        </a>
                                        <a href="index.php?entity=auditoria&action=delete&id=<?= $plan['id'] ?>"
                                           class="btn btn-danger btn-sm m-1"
                                           onclick="return confirm('¿Está seguro?')">
                                            Eliminar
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
                <a href="index.php?entity=auditoria&action=create" class="btn btn-primary">Agregar Auditoría</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
