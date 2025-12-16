<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Platform_model extends CI_Model {

    protected $table = 'platforms';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        return $this->db->get($this->table)->result_array();
    }
}
