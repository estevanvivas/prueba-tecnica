<!-- views/hallazgo/show.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Hallazgo</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
</head>

<body>

<?php include 'views/layout/header.php'; ?>

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="d-flex justify-content-between align-items-end mb-2 p-4">
            <div>
                <h2 class="mb-1">
                    Detalle del Hallazgo
                </h2>
                <p class="text-muted mb-0">
                    Información general del hallazgo registrado.
                </p>
            </div>
        </div>
        <div class="card-body p-4">
            <h3 class="mb-4">
                <?= $hallazgo['titulo'] ?>
            </h3>
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Estado
                        </small>
                        <strong>
                            <?= $hallazgo['estado_nombre'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Responsable
                        </small>
                        <strong>
                            <?= $hallazgo['usuario_nombre'] ?>
                        </strong>
                    </div>

                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Proceso de origen
                        </small>
                        <strong>
                            <?= $hallazgo['proceso_origen_nombre'] ?? 'Sin definir' ?>
                        </strong>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <small class="text-muted text-uppercase font-weight-bold">
                    Descripción
                </small>
                <div class="border rounded bg-light p-3 mt-2">
                    <?= nl2br($hallazgo['descripcion']) ?>
                </div>
            </div>
            <div>
                <small class="text-muted text-uppercase font-weight-bold">
                    Procesos afectados
                </small>
                <div class="mt-2">
                    <?php if (!empty($hallazgo['procesos'])): ?>
                        <?php foreach ($hallazgo['procesos'] as $proceso): ?>
                            <span class="badge badge-light border px-3 py-2 mr-2 mb-2">
                            <?= $proceso['nombre'] ?>
                        </span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span class="text-muted">
                        No hay procesos asociados.
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-end">
            <a href="index.php?entity=hallazgo&action=edit&id=<?= $hallazgo['id'] ?>"
               class="btn btn-warning mr-2">
                Editar
            </a>
            <a href="index.php?entity=hallazgo&action=delete&id=<?= $hallazgo['id'] ?>"
               class="btn btn-danger mr-2"
               onclick="return confirm('¿Está seguro de eliminar este hallazgo?')">
                Eliminar
            </a>
            <?php if($hallazgo["id_resultado_prueba"]): ?>
                <a href="index.php?entity=auditoria&action=tareas&id=<?= $hallazgo['id_auditoria'] ?>&id_tarea=<?= $hallazgo['id_tarea'] ?>"
                   class="btn btn-secondary mr-2">
                    Prueba
                </a>
            <?php endif; ?>
            <a href="index.php?entity=hallaazgo&action=planes_accion&id=<?= $hallazgo['id'] ?>"
               class="btn btn-secondary mr-2">
                Planes de Acción
            </a>
            <a href="index.php?entity=hallazgo&action=index"
               class="btn btn-secondary">
                Cerrar
            </a>
        </div>
    </div>
</div>
</body>
</html>