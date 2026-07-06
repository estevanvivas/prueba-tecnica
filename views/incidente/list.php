<!-- views/incidente/list.php -->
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
            <h2 class="mb-1">Lista de Incidentes</h2>
            <p class="text-muted mb-0">
                Administre los incidentes registrados en el sistema.
            </p>
        </div>
        <a href="index.php?entity=incidente&action=create" class="btn btn-primary">Crear Incidente</a>
    </div>

    <div class="card shadow-sm">
        <?php if (!empty($incidentes)): ?>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="thead-light">
                        <tr class="text-center">
                            <th class="align-middle">ID</th>
                            <th class="align-middle">Descripción</th>
                            <th class="align-middle">Fecha de Ocurrencia</th>
                            <th class="align-middle">Estado</th>
                            <th class="align-middle">Usuario</th>
                            <th class="align-middle">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($incidentes as $incidente): ?>
                            <tr>
                                <td class="text-center align-middle">
                                    <?= $incidente['id'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $incidente['descripcion'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $incidente['fecha_ocurrencia'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $incidente['estado_nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <?= $incidente['usuario_nombre'] ?>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex flex-wrap justify-content-center">
                                        <a href="index.php?entity=incidente&action=show&id=<?= $incidente['id'] ?>"
                                           class="btn btn-info btn-sm m-1">
                                            Ver
                                        </a>
                                        <a href="index.php?entity=incidente&action=edit&id=<?= $incidente['id'] ?>"
                                           class="btn btn-warning btn-sm m-1">
                                            Editar
                                        </a>
                                        <a href="index.php?entity=incidente&action=delete&id=<?= $incidente['id'] ?>"
                                           class="btn btn-danger btn-sm m-1"
                                           onclick="return confirm('¿Está seguro?')">
                                            Eliminar
                                        </a>
                                        <a href="index.php?entity=incidente&action=planes_accion&id=<?= $incidente['id'] ?>"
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
                <a href="index.php?entity=incidente&action=create" class="btn btn-primary">Crear Incidente</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>

</body>
</html>
