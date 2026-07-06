<?php

require_once "models/PlanAccionModel.php";
require_once "models/EstadoModel.php";
require_once "models/UsuarioModel.php";

class PlanAccionHandler
{
    private $pdo;
    private $planAccionModel;
    private $estadoModel;
    private $usuarioModel;
    private $origenRegistro;
    private $entityName;
    private $etiquetaVisible;

    public function __construct($pdo, string $origenRegistro, string $entityName, string $etiquetaVisible)
    {
        $this->pdo = $pdo;
        $this->planAccionModel = new PlanAccionModel($pdo);
        $this->estadoModel = new EstadoModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
        $this->origenRegistro = $origenRegistro;
        $this->entityName = $entityName;
        $this->etiquetaVisible = $etiquetaVisible;
    }

    public function mostrar($registro)
    {
        $planesAccion = $this->planAccionModel->getByRegistro($registro["id"], $this->origenRegistro);
        $estados = $this->estadoModel->getAll();
        $usuarios = $this->usuarioModel->getAll();
        $targetUrl = $this->getTargetUrl($registro['id']);
        $indexUrl = 'index.php?entity=' . $this->entityName . '&action=index';
        $etiquetaVisible = $this->etiquetaVisible;
        require 'views/planes_accion/registro_list.php';
    }

    private function getTargetUrl($idRegistro)
    {
        return "index.php?entity=" . $this->entityName . "&action=planes_accion&id=" . $idRegistro;
    }

    public function insertar($idRegistro, $data)
    {
        $id_plan_accion = $this->planAccionModel->insert($data);
        if ($id_plan_accion) {
            $this->planAccionModel->linkToRegistro($id_plan_accion, $idRegistro, $this->origenRegistro);
        }

        header('Location: ' . $this->getTargetUrl($idRegistro));
    }

    public function actualizar($idPlanAccion, $idRegistro, $data)
    {
        $this->planAccionModel->update($idPlanAccion, $data);
        header('Location: ' . $this->getTargetUrl($idRegistro));
    }

    public function eliminar($idRegistro, $idPlanAccion)
    {
        $this->planAccionModel->unlinkFromRegistro($idPlanAccion, $idRegistro, $this->origenRegistro);
        $this->planAccionModel->delete($idPlanAccion);

        header('Location: ' . $this->getTargetUrl($idRegistro));
    }
}