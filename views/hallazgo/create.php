<!-- views/hallazgo/create.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Hallazgo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'views/layout/header.php'; ?>
<div class="container mt-4">
    <h1>Crear Hallazgo</h1>
    <form action="index.php?entity=hallazgo&action=create" method="POST">
        <input type="hidden" name="id_resultado_prueba" value="<?= $id_resultado_prueba ?? "" ?>">
        <div class="form-group">
            <label for="titulo">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" required>
        </div>
        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" required><?= $descripcion ?? '' ?></textarea>
        </div>
        <div class="form-group">
            <label for="procesoOrigen">Proceso de origen</label>
            <select class="form-control" id="procesoOrigen" name="id_proceso_origen" required data-exclusive-target="procesosAfectados">
                <option value="">-- Seleccione --</option>
                <?php foreach ($procesos as $proceso): ?>
                    <option value="<?= $proceso['id'] ?>"><?= $proceso['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="id_estado">Estado</label>
            <select class="form-control" id="id_estado" name="id_estado" required>
                <?php foreach ($estados as $estado): ?>
                    <option value="<?= $estado['id'] ?>"><?= $estado['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="id_usuario">Usuario Responsable</label>
            <select class="form-control" id="id_usuario" name="id_usuario" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($usuarios as $usuario): ?>
                    <option
                            value="<?= $usuario['id'] ?>"
                            <?= (($id_usuario ?? null) == $usuario['id']) ? 'selected' : '' ?>
                    >
                        <?= $usuario['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="procesosAfectados">Procesos Afectados</label>
            <select multiple class="form-control" id="procesosAfectados" name="procesos[]" data-exclusive-target="procesoOrigen">
                <?php foreach ($procesos as $proceso): ?>
                    <option value="<?= $proceso['id'] ?>"><?= $proceso['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php?entity=hallazgo&action=index" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<script src="assets/js/exclusive-select.js"></script>
</body>
</html>