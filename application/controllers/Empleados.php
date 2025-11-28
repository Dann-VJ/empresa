<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Empleados extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Empleado_model');
    }

    public function index() {
        $data['empleados'] = $this->Empleado_model->get_all_empleados();
        $this->load->view('empleados', $data);
    }

    public function viewall() {
        $empleados = $this->Empleado_model->get_all_empleados();
        echo json_encode($empleados);
    }

    public function view($id) {
        $data['empleado'] = $this->Empleado_model->get_empleado_by_id($id);
        $this->load->view('empleados/view', $data);
    }

    public function create() {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'puesto' => $this->input->post('puesto'),
                'salario' => $this->input->post('salario')
            );
            $this->Empleado_model->insert_empleado($data);
            redirect('empleados');
        }
        $this->load->view('empleados/create');
    }

    public function edit($id) {
        if ($this->input->post()) {
            $data = array(
                'nombre' => $this->input->post('nombre'),
                'puesto' => $this->input->post('puesto'),
                'salario' => $this->input->post('salario')
            );
            $this->Empleado_model->update_empleado($id, $data);
            redirect('empleados');
        }
        $data['empleado'] = $this->Empleado_model->get_empleado_by_id($id);
        $this->load->view('empleados/edit', $data);
    }

    public function delete($id) {
        $this->Empleado_model->delete_empleado($id);
        redirect('empleados');
    }
}