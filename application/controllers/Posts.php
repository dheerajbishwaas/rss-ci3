<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Posts extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->model('Platform_model');
        $this->load->model('Post_platform_model');
        $this->load->library('pagination');
        $this->load->helper('url');
    }

    public function index()
    {
        $perPage = 10;
        $offset = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $config['base_url'] = base_url('posts/index');
        $config['total_rows'] = $this->Post_model->count_all();
        $config['per_page'] = $perPage;
        


        $this->pagination->initialize($config);

        $data['posts'] = $this->Post_model->get_all($perPage, $offset);
        $data['pager'] = $this->pagination->create_links();
        $data['currentPage'] = ($offset / $perPage) + 1; 
        $data['perPage'] = $perPage;

        // Fetch assigned platforms
        $assignedPlatforms = [];
        $postIds = array_column($data['posts'], 'id');
        
        if (!empty($postIds)) {
            $assignedPlatformsRaw = $this->Post_platform_model->get_platforms_for_posts($postIds);
             foreach ($assignedPlatformsRaw as $ap) {
                $assignedPlatforms[$ap['post_id']][] = $ap['name'];
            }
        }
        $data['assignedPlatforms'] = $assignedPlatforms;

        $this->load->view('templates/header');
        $this->load->view('posts/index', $data);
        $this->load->view('templates/footer');
    }

    public function dashboard()
    {
        $platforms = $this->Platform_model->get_all();
        $platformId = $this->input->get('platform');
        
        $perPage = 10;
        $offset = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0; 

        $config['base_url'] = base_url('posts/dashboard');

        if ($platformId) {
            $config['total_rows'] = $this->Post_model->get_filtered_count($platformId);
            $posts = $this->Post_model->get_filtered_posts($platformId, $perPage, $offset);
        } else {
            $config['total_rows'] = $this->Post_model->count_posts_with_platforms();
            $posts = $this->Post_model->get_posts_with_platforms($perPage, $offset);
        }
        
        $config['per_page'] = $perPage;

        
        if ($platformId) {
             $config['suffix'] = '?platform=' . $platformId;
             $config['first_url'] = base_url('posts/dashboard') . '?platform=' . $platformId;
        }

        $this->pagination->initialize($config);
        $pager = $this->pagination->create_links();

        // Fetch assigned platforms
        $assignedPlatforms = [];
        $postIds = array_column($posts, 'id');
        
        if (!empty($postIds)) {
            $assignedPlatformsRaw = $this->Post_platform_model->get_platforms_for_posts($postIds);
             foreach ($assignedPlatformsRaw as $ap) {
                $assignedPlatforms[$ap['post_id']][] = $ap['name'];
            }
        }

        $data = [
            'posts' => $posts,
            'pager' => $pager,
            'platforms' => $platforms,
            'selectedPlatform' => $platformId,
            'assignedPlatforms' => $assignedPlatforms
        ];

        $this->load->view('templates/header');
        $this->load->view('posts/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function reorder()
    {
        // Get JSON input
        $stream_clean = $this->security->xss_clean($this->input->raw_input_stream);
        $request = json_decode($stream_clean, true);

        if (!$request || !isset($request['order'])) {
             $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
             return;
        }

        foreach ($request['order'] as $item) {
            $this->Post_model->update($item['id'], ['priority' => $item['priority']]);
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success']));
    }

    public function delete()
    {
        $id = $this->input->post('id');
        if (!$id) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
            return;
        }

        $deletedPost = $this->Post_model->get_by_id($id);
        if (!$deletedPost) {
             $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error']));
             return;
        }

        $deletedPriority = $deletedPost['priority'];

        $this->Post_model->delete($id);

        $posts = $this->Post_model->get_higher_priority_posts($deletedPriority);

        foreach ($posts as $p) {
            $this->Post_model->update($p['id'], ['priority' => $p['priority'] - 1]);
        }
        
         $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success']));
    }

    public function assign($postId)
    {
        $platforms = $this->Platform_model->get_all();
        $assigned = $this->Post_platform_model->get_by_post_id($postId);
        $assignedIds = array_column($assigned, 'platform_id');

        $data = [
            'platforms' => $platforms,
            'assignedIds' => $assignedIds
        ];

        $html = $this->load->view('posts/partials/platform_checkboxes', $data, TRUE);

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'status' => 'success',
            'html' => $html
        ]));
    }

    public function saveAssignment($postId)
    {
        $selected = $this->input->post('platforms') ?? [];

        $post = $this->Post_model->get_by_id($postId);

        // Twitter/X validation
        if (in_array(2, $selected) && $post['char_count'] > 280) { // Assuming ID 2 is Twitter
             $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => 'Post exceeds 280 chars for X (Twitter)'
            ]));
            return;
        }

        $this->Post_platform_model->delete_by_post_id($postId);

        foreach ($selected as $platformId) {
            $this->Post_platform_model->insert([
                'post_id' => $postId,
                'platform_id' => $platformId
            ]);
        }

         $this->output->set_content_type('application/json')->set_output(json_encode([
            'status' => 'success',
            'message' => 'Platforms updated'
        ]));
    }
}
