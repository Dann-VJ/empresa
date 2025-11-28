<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Empleado_model extends CI_Model {

    private $table = 'empleados';

    public function __construct() {
        parent::__construct();
    }

    public function get_all_empleados() {
        $query = $this->db->get($this->table);
        return $query->result();
    }

    public function get_empleado_by_id($id) {
        $query = $this->db->get_where($this->table, array('id' => $id));
        return $query->row();
    }

    public function insert_empleado($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update_empleado($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_empleado($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}

