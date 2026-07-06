<!-- views/auditoria/show.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Plan de Auditoría</title>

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
                    Detalle del Plan de Auditoría
                </h2>
                <p class="text-muted mb-0">
                    Información general del plan de auditoría registrado.
                </p>
            </div>
        </div>

        <div class="card-body p-4">
            <h3 class="mb-4">
                <?= $plan['codigo'] ?> - <?= $plan['nombre'] ?>
            </h3>

            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Estado
                        </small>
                        <strong>
                            <?= $plan['estado_nombre'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Responsable
                        </small>
                        <strong>
                            <?= $plan['responsable_nombre'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Creador
                        </small>
                        <strong>
                            <?= $plan['creador_nombre'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Tipo de plan
                        </small>
                        <strong>
                            <?= $plan['tipo_plan'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Fecha de inicio
                        </small>
                        <strong>
                            <?= $plan['fecha_inicio'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Fecha de fin
                        </small>
                        <strong>
                            <?= $plan['fecha_fin'] ?>
                        </strong>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-1">
                            Costo estimado
                        </small>
                        <strong>
                            <?= $plan['costo_estimado'] ?>
                        </strong>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <small class="text-muted text-uppercase font-weight-bold">
                    Alcance
                </small>
                <div class="border rounded bg-light p-3 mt-2">
                    <?= nl2br(htmlspecialchars($plan['alcance'])) ?>
                </div>
            </div>

            <div>
                <small class="text-muted text-uppercase font-weight-bold">
                    Justificación
                </small>
                <div class="border rounded bg-light p-3 mt-2">
                    <?= nl2br(htmlspecialchars($plan['justificacion'])) ?>
                </div>
            </div>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end">
            <a href="index.php?entity=auditoria&action=edit&id=<?= $plan['id'] ?>"
               class="btn btn-warning mr-2">
                Editar
            </a>
            <a href="index.php?entity=auditoria&action=tareas&id=<?= $plan['id'] ?>"
               class="btn btn-secondary mr-2">
                Tareas
            </a>
            <a href="index.php?entity=auditoria&action=index"
               class="btn btn-secondary">
                Cerrar
            </a>
        </div>
    </div>
</div>
</body>
</html>
