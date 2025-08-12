<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Units_model extends CI_Model {

    public function getAllUnit() {
        return $this->db->get('unit')->result_array();
    }

    public function getAvailableUnits() {
        return $this->db->get_where('unit', ['status' => 'available'])->result_array();
    }

    public function getMaintenanceUnits() {
        return $this->db->get_where('unit', ['status' => 'maintenance'])->result_array();
    }

    public function getOccupiedUnits() {
        return $this->db->get_where('unit', ['status' => 'occupied'])->result_array();
    }

    public function tambahDataUnit() 
    {
        $data = [
            'unit_number' => $this->input->post('unit_number', true),
            'floor_number' => $this->input->post('floor_number', true),
            'bedrooms' => $this->input->post('bedrooms', true),
            'bathrooms' => $this->input->post('bathrooms', true),
            'size_sq_m' => $this->input->post('size_sq_m', true),
            'status' => $this->input->post('status', true),
            'monthly_rent' => $this->input->post('monthly_rent', true)
        ];

        $this->db->insert('unit', $data);
    }

    // Method baru untuk insert data via AJAX
    public function insertUnit($data)
    {
        return $this->db->insert('unit', $data);
    }

    public function hapusDataUnit($id) 
    {
        $this->db->delete('unit',['unit_id' => $id]);
    }

    public function getUnitById($id) 
    {
        return $this->db->get_where('unit', ['unit_id' => $id])->row_array();
    }

    public function ubahDataUnit() 
    {
        $data = [
            'unit_number' => $this->input->post('unit_number', true),
            'floor_number' => $this->input->post('floor_number', true),
            'bedrooms' => $this->input->post('bedrooms', true),
            'bathrooms' => $this->input->post('bathrooms', true),
            'size_sq_m' => $this->input->post('size_sq_m', true),
            'status' => $this->input->post('status', true),
            'monthly_rent' => $this->input->post('monthly_rent', true)
        ];
        $this->db->where('unit_id', $this->input->post('unit_id'));
        $this->db->update('unit', $data);
    }

    public function cariDataUnit()
    {
        $keyword = $this->input->post('keyword', true);
        return $this->db->like('unit_number', $keyword)
                        ->or_like('floor_number', $keyword)
                        ->or_like('bedrooms', $keyword)
                        ->or_like('bathrooms', $keyword)
                        ->or_like('size_sq_m', $keyword)
                        ->or_like('status', $keyword)
                        ->or_like('monthly_rent', $keyword)
                        ->get('unit')->result_array();
    }
}
