<?php
// controllers/HallazgoController.php
require_once 'models/HallazgoModel.php';
require_once 'models/ProcesoModel.php';
require_once 'models/EstadoModel.php';
require_once 'models/UsuarioModel.php';
require_once 'models/ResultadoPruebaModel.php';
require_once 'services/PlanAccionHandler.php';

class HallazgoController
{
    private $model;
    private $procesoModel;
    private $estadoModel;
    private $usuarioModel;
    private $resultadoPruebaModel;
    private $planAccionHandler;

    public function __construct($pdo)
    {
        $this->model = new HallazgoModel($pdo);
        $this->procesoModel = new ProcesoModel($pdo);
        $this->estadoModel = new EstadoModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
        $this->resultadoPruebaModel = new ResultadoPruebaModel($pdo);
        $this->planAccionHandler = new PlanAccionHandler($pdo, 'HALLAZGO', 'hallazgo', "Detalles del Hallazgo");
    }

    public function index($idProcesoSeleccionado = null)
    {
        if ($idProcesoSeleccionado) {
            $hallazgos = $this->model->getByProcesoOrigen($idProcesoSeleccionado);
        } else {
            $hallazgos = $this->model->getAll();
        }

        $estados = $this->estadoModel->getAll();
        $procesos = $this->procesoModel->getAll();

        require 'views/hallazgo/list.php';
    }

    public function show($id)
    {
        $hallazgo = $this->model->getById($id);
        require 'views/hallazgo/show.php';
    }

    public function create($id_resultado_prueba = null)
    {
        if ($id_resultado_prueba) {
            $resultado_prueba = $this->resultadoPruebaModel->getById($id_resultado_prueba);
            if ($resultado_prueba) {
                $id_usuario = $resultado_prueba['id_usuario'];
                $descripcion = $resultado_prueba['descripcion'];
            }
        }

        $procesos = $this->procesoModel->getAll();
        $estados = $this->estadoModel->getAll();
        $usuarios = $this->usuarioModel->getAll();

        require 'views/hallazgo/create.php';
    }

    public function insert($data)
    {
        $titulo = $data['titulo'];
        $descripcion = $data['descripcion'];
        $procesos_afectados_ids = $data['procesos'] ?? [];
        $id_estado = $data['id_estado'];
        $id_usuario = $data['id_usuario'];
        $id_proceso_origen = $data['id_proceso_origen'];
        $id_resultado_prueba = $data['id_resultado_prueba'] ?? null;

        $this->model->insert($titulo, $descripcion, $procesos_afectados_ids, $id_estado, $id_usuario, $id_proceso_origen, $id_resultado_prueba);

        header('Location: index.php?entity=hallazgo&action=index');
    }

    public function edit($id)
    {
        $hallazgo = $this->model->getById($id);
        $procesos = $this->procesoModel->getAll();
        $estados = $this->estadoModel->getAll();
        $usuarios = $this->usuarioModel->getAll();
        $selectedProcesos = $this->model->getProcesos($hallazgo['id']);
        $selectedProcesoIds = array_column($selectedProcesos, 'id');
        require 'views/hallazgo/edit.php';
    }

    public function update($id, $data)
    {
        $titulo = $data['titulo'];
        $descripcion = $data['descripcion'];
        $procesos_afectados_ids = $data['procesos'] ?? [];
        $id_estado = $data['id_estado'];
        $id_usuario = $data['id_usuario'];
        $id_proceso_origen = $data['id_proceso_origen'];

        $this->model->update($id, $titulo, $descripcion, $procesos_afectados_ids, $id_estado, $id_usuario, $id_proceso_origen);
        header('Location: index.php?entity=hallazgo&action=index');
    }

    public function updateEstado($id, $data)
    {
        if (!isset($data['id_estado']) || $data['id_estado'] === '') {
            http_response_code(400);
            echo json_encode(['mensaje' => 'El campo id_estado es requerido.']);
            return;
        }

        try {
            $actualizado = $this->model->updateEstado($id, $data['id_estado']);

            if ($actualizado) {
                http_response_code(204);
                return;
            }

            http_response_code(404);
            echo json_encode(['mensaje' => 'Hallazgo no encontrado.']);

        } catch (PDOException $e) {
            http_response_code(400);
            echo json_encode(['mensaje' => 'No se ha podido actualizar el estado del hallazgo.']);
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        header('Location: index.php?action=index');
    }

    public function planesAccion($idHallazgo)
    {
        $hallazgo = $this->model->getById($idHallazgo);
        $this->planAccionHandler->mostrar($hallazgo);
    }

    public function insertPlanAccion($idHallazgo, $data)
    {
        $this->planAccionHandler->insertar($idHallazgo, $data);
    }

    public function updatePlanAccion($idHallazgo, $idPlanAccion, $data)
    {
        $this->planAccionHandler->actualizar($idPlanAccion, $idHallazgo, $data);
    }

    public function deletePlanAccion($idHallazgo, $idPlanAccion)
    {
        $this->planAccionHandler->eliminar($idHallazgo, $idPlanAccion);
    }
}

?>