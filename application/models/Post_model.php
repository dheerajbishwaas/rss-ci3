<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Post_model extends CI_Model {

    protected $table = 'posts';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all($limit = NULL, $offset = NULL)
    {
        if ($limit !== NULL) {
            $this->db->limit($limit, $offset);
        }
        $this->db->order_by('priority', 'ASC');
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row_array();
    }

    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    // Custom query for dashboard filter
    public function get_filtered_posts($platform_id = null, $limit = 10, $offset = 0)
    {
        $this->db->select('posts.*');
        $this->db->from($this->table);
        $this->db->join('post_platform', 'posts.id = post_platform.post_id', 'left'); // Left join to include posts without platforms if needed? Logic in CI4 was inner join if filtered

        if ($platform_id) {
             $this->db->join('post_platform as pp_filter', 'posts.id = pp_filter.post_id');
             $this->db->where('pp_filter.platform_id', $platform_id);
        }

        $this->db->group_by('posts.id');
        $this->db->order_by('posts.priority', 'ASC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result_array();
    }
    
    public function get_filtered_count($platform_id = null) {
        $this->db->from($this->table);
        if ($platform_id) {
             $this->db->join('post_platform', 'posts.id = post_platform.post_id');
             $this->db->where('post_platform.platform_id', $platform_id);
        }
        return $this->db->count_all_results();
    }

    public function get_higher_priority_posts($priority)
    {
        $this->db->where('priority >', $priority);
        $this->db->order_by('priority', 'ASC');
        return $this->db->get($this->table)->result_array();
    }
    
    // For dashboard without filter
    public function get_posts_with_platforms($limit, $offset) {
        $this->db->select('posts.*');
        $this->db->from('posts');
        $this->db->join('post_platform', 'posts.id = post_platform.post_id', 'inner');
        $this->db->group_by('posts.id');
        $this->db->order_by('priority', 'ASC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }


    public function count_posts_with_platforms()
    {
        $this->db->from('posts');
        $this->db->join('post_platform', 'posts.id = post_platform.post_id', 'inner');
        $this->db->group_by('posts.id');
        return $this->db->count_all_results();
    }
    public function get_max_priority()
    {
        $this->db->select_max('priority');
        $result = $this->db->get($this->table)->row_array();
        return isset($result['priority']) ? $result['priority'] : 0;
    }
}
