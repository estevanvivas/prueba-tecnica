<!-- views/incidente/show.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Incidente</title>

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
                    Detalle del Incidente
                </h2>
                <p class="text-muted mb-0">
                    Información general del incidente registrado.
                </p>
            </div>
        </div>

        <div class="card-body p-4">
            <h3 class="mb-4">
                Incidente #<?= $incidente['id'] ?>
            </h3>

            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Estado
                        </small>
                        <strong>
                            <?= $incidente['estado_nombre'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Fecha de ocurrencia
                        </small>
                        <strong>
                            <?= $incidente['fecha_ocurrencia'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Usuario responsable
                        </small>
                        <strong>
                            <?= $incidente['usuario_nombre'] ?>
                        </strong>
                    </div>
                </div>
            </div>

            <div>
                <small class="text-muted text-uppercase font-weight-bold">
                    Descripción
                </small>
                <div class="border rounded bg-light p-3 mt-2">
                    <?= nl2br(htmlspecialchars($incidente['descripcion'])) ?>
                </div>
            </div>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <a href="index.php?entity=incidente&action=edit&id=<?= $incidente['id'] ?>"
               class="btn btn-warning mr-2">
                Editar
            </a>
            <a href="index.php?entity=incidente&action=delete&id=<?= $incidente['id'] ?>"
               class="btn btn-danger mr-2"
               onclick="return confirm('¿Está; seguro de eliminar este incidente?')">
                Eliminar
            </a>
            <a href="index.php?entity=incidente&action=planes_accion&id=<?= $incidente['id'] ?>"
               class="btn btn-secondary mr-2">
                Planes de Acción
            </a>
            <a href="index.php?entity=incidente&action=index"
               class="btn btn-secondary">
                Cerrar
            </a>
        </div>
    </div>
</div>
</body>
</html>
