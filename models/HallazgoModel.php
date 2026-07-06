<?php
// models/HallazgoModel.php
require_once 'config.php';

class HallazgoModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function fetchHallazgos($id_proceso_origen = null)
    {
        $sql = "
            SELECT h.*,
                   e.nombre as estado_nombre,
                   u.nombre as usuario_nombre,
                   po.nombre as proceso_origen_nombre,
                   pt.id as id_prueba,
                   ta.id as id_tarea,
                   pa.id as id_auditoria
            FROM Hallazgo h
            LEFT JOIN Estado e ON h.id_estado = e.id
            LEFT JOIN Usuario u ON h.id_usuario = u.id
            LEFT JOIN Proceso po ON h.id_proceso_origen = po.id
            LEFT JOIN ResultadoPrueba rp ON h.id_resultado_prueba = rp.id
            LEFT JOIN PruebaTarea pt ON rp.id_prueba = pt.id
            LEFT JOIN TareaAuditoria ta ON pt.id_tarea = ta.id
            LEFT JOIN PlanAuditoria pa ON ta.id_plan = pa.id
        ";

        $params = [];
        if (!empty($id_proceso_origen)) {
            $sql .= " WHERE h.id_proceso_origen = ?";
            $params[] = $id_proceso_origen;
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $hallazgos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($hallazgos as &$hallazgo) {
            $hallazgo['procesos'] = $this->getProcesos($hallazgo['id']);
        }

        return $hallazgos;
    }

    public function getAll()
    {
        return $this->fetchHallazgos();
    }

    public function getByProcesoOrigen($id_proceso_origen)
    {
        return $this->fetchHallazgos($id_proceso_origen);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                h.*,
                e.nombre as estado_nombre,
                u.nombre as usuario_nombre,
                po.nombre as proceso_origen_nombre,
                pt.id as id_prueba,
                ta.id as id_tarea,
                pa.id as id_auditoria
            FROM Hallazgo h
            LEFT JOIN Estado e ON h.id_estado = e.id
            LEFT JOIN Usuario u ON h.id_usuario = u.id
            LEFT JOIN Proceso po ON h.id_proceso_origen = po.id
            LEFT JOIN ResultadoPrueba rp ON h.id_resultado_prueba = rp.id
            LEFT JOIN PruebaTarea pt ON rp.id_prueba = pt.id
            LEFT JOIN TareaAuditoria ta ON pt.id_tarea = ta.id
            LEFT JOIN PlanAuditoria pa ON ta.id_plan = pa.id
            WHERE h.id = ?
        ");

        $stmt->execute([$id]);
        $hallazgo = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($hallazgo) {
            $hallazgo['procesos'] = $this->getProcesos($hallazgo['id']);
        }

        return $hallazgo;
    }

    public function insert($titulo, $descripcion, $proceso_ids, $id_estado, $id_usuario, $id_proceso_origen, $id_resultado_prueba)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO Hallazgo 
                (titulo, descripcion, id_estado, id_usuario, id_proceso_origen, id_resultado_prueba) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $result = $stmt->execute([$titulo, $descripcion, $id_estado, $id_usuario, $id_proceso_origen, $id_resultado_prueba]);

        if ($result) {
            $hallazgo_id = $this->pdo->lastInsertId();
            $this->updateProcesos($hallazgo_id, $proceso_ids);
            return true;
        }

        return false;
    }

    public function update($id, $titulo, $descripcion, $proceso_ids, $id_estado, $id_usuario, $id_proceso_origen)
    {
        $stmt = $this->pdo->prepare("
            UPDATE Hallazgo 
            SET 
                titulo = ?,
                descripcion = ?,
                id_estado = ?,
                id_usuario = ?,
                id_proceso_origen = ?
            WHERE id = ?");

        $result = $stmt->execute([$titulo, $descripcion, $id_estado, $id_usuario, $id_proceso_origen, $id]);

        if ($result) {
            $this->updateProcesos($id, $proceso_ids);
            return true;
        }

        return false;
    }

    public function delete($id)
    {
        $this->deleteProcesos($id);
        $stmt = $this->pdo->prepare("DELETE FROM Hallazgo WHERE id = ?");
        return $stmt->execute([$id]);
    }

    private function updateProcesos($hallazgo_id, $proceso_ids)
    {
        $this->deleteProcesos($hallazgo_id);

        // Insertar procesos seleccionados
        foreach ($proceso_ids as $proceso_id) {
            $stmt = $this->pdo->prepare("INSERT INTO Hallazgo_Proceso (id_hallazgo, id_proceso) VALUES (?, ?)");
            $stmt->execute([$hallazgo_id, $proceso_id]);
        }
    }

    private function deleteProcesos($hallazgo_id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM Hallazgo_Proceso WHERE id_hallazgo = ?");
        $stmt->execute([$hallazgo_id]);
    }

    public function updateEstado($id, $id_estado)
    {
        $stmt = $this->pdo->prepare("UPDATE Hallazgo SET id_estado = ? WHERE id = ?");
        $stmt->execute([$id_estado, $id]);
        return $stmt->rowCount() > 0;
    }

    public function getProcesos($hallazgo_id)
    {
        $stmt = $this->pdo->prepare("SELECT p.* FROM Proceso p INNER JOIN Hallazgo_Proceso hp ON p.id = hp.id_proceso WHERE hp.id_hallazgo = ?");
        $stmt->execute([$hallazgo_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>