<?php
// controllers/IncidenteController.php
require_once 'models/IncidenteModel.php';
require_once 'models/EstadoModel.php';
require_once 'models/UsuarioModel.php';
require_once 'services/PlanAccionHandler.php';

class IncidenteController
{
    private $model;
    private $estadoModel;
    private $usuarioModel;
    private $planAccionHandler;

    public function __construct($pdo)
    {
        $this->model = new IncidenteModel($pdo);
        $this->estadoModel = new EstadoModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
        $this->planAccionHandler = new PlanAccionHandler($pdo, 'INCIDENTE', "incidente", "Información del Incidente");
    }

    public function index()
    {
        $incidentes = $this->model->getAll();
        require 'views/incidente/list.php';
    }

    public function show($id)
    {
        $incidente = $this->model->getById($id);
        require 'views/incidente/show.php';
    }

    public function create()
    {
        $estados = $this->estadoModel->getAll();
        $usuarios = $this->usuarioModel->getAll();
        require 'views/incidente/create.php';
    }

    public function insert($data)
    {
        $descripcion = $data['descripcion'];
        $fecha_ocurrencia = $data['fecha_ocurrencia'];
        $id_estado = $data['id_estado'];
        $id_usuario = $data['id_usuario'];

        $this->model->insert($descripcion, $fecha_ocurrencia, $id_estado, $id_usuario);
        header('Location: index.php?entity=incidente&action=index');
    }

    public function edit($id)
    {
        $incidente = $this->model->getById($id);
        $estados = $this->estadoModel->getAll();
        $usuarios = $this->usuarioModel->getAll();
        require 'views/incidente/edit.php';
    }

    public function update($id, $data)
    {
        $descripcion = $data['descripcion'];
        $fecha_ocurrencia = $data['fecha_ocurrencia'];
        $id_estado = $data['id_estado'];
        $id_usuario = $data['id_usuario'];

        $this->model->update($id, $descripcion, $fecha_ocurrencia, $id_estado, $id_usuario);
        header('Location: index.php?entity=incidente&action=index');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        header('Location: index.php?entity=incidente&action=index');
    }

    // Método para manejar la solicitud de planes de acción
    public function planesAccion($id_incidente)
    {
        $incidente = $this->model->getById($id_incidente);
        $this->planAccionHandler->mostrar($incidente);
    }

    // Método para insertar un plan de acción
    public function insertPlanAccion($id_incidente, $data)
    {
        $this->planAccionHandler->insertar($id_incidente, $data);
    }

    // Método para actualizar un plan de acción
    public function updatePlanAccion($id_incidente, $id_plan_accion, $data)
    {
        $this->planAccionHandler->actualizar($id_plan_accion, $id_incidente, $data);
    }

    // Método para eliminar un plan de acción
    public function deletePlanAccion($id_incidente, $id_plan_accion)
    {
        $this->planAccionHandler->eliminar($id_incidente, $id_plan_accion);
    }
}