<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_platform_model extends CI_Model {

    protected $table = 'post_platform';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_by_post_id($post_id)
    {
        return $this->db->get_where($this->table, array('post_id' => $post_id))->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function delete_by_post_id($post_id)
    {
        $this->db->where('post_id', $post_id);
        return $this->db->delete($this->table);
    }
    
    public function get_platforms_for_posts($post_ids) {
        if (empty($post_ids)) return [];
        
        $this->db->select('post_platform.post_id, platforms.name');
        $this->db->from('post_platform');
        $this->db->join('platforms', 'platforms.id = post_platform.platform_id');
        $this->db->where_in('post_platform.post_id', $post_ids);
        return $this->db->get()->result_array();
    }
}
