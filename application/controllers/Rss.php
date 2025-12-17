<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Rss extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Post_model');
        $this->load->library('session');
    }

    public function import()
    {
        $this->load->view('templates/header');
        $this->load->view('rss/import_form');
        $this->load->view('templates/footer');
    }

    public function fetch()
    {
        $url = $this->input->post('rss_url');
        $sortMode = $this->input->post('sort_mode');

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            $this->session->set_flashdata('error', 'Invalid RSS URL');
            redirect('rss/import');
        }

        // Initialize SimplePie (Assuming composer autoload is active or manually included)
        // If usage fails, user needs to ensure SimplePie is loaded
        if (class_exists('SimplePie')) {
            $feed = new SimplePie();
        } else {
             $this->session->set_flashdata('error', 'SimplePie library not found. Please install via composer.');
             redirect('rss/import');
             return;
        }
        
        $feed->set_feed_url($url);
        $feed->enable_cache(false);
        $feed->init();

        if ($feed->error()) {
            $this->session->set_flashdata('error', $feed->error());
            redirect('rss/import');
        }

        $items = $feed->get_items();
        if (!$items) {
             $this->session->set_flashdata('error', 'No items found in feed.');
             redirect('rss/import');
        }

        $posts = [];
        foreach ($items as $item) {
            $title = $item->get_title() ? $item->get_title() : '';
            $content = $item->get_content() ? $item->get_content() : '';
            $pubDate = $item->get_date('Y-m-d H:i:s');
            $image = $this->extractImageFromItem($item);
            
            // utf8 safe string length
            $count = mb_strlen(strip_tags($title)); 

            $posts[] = [
                'title'      => $title,
                'content'    => $content,
                'char_count' => $count,
                'pub_date'   => $pubDate,
                'image_url'  => $image,
            ];
        }

        // Sorting
        if ($sortMode === 'asc') {
            usort($posts, function($a, $b) { return strtotime($a['pub_date']) <=> strtotime($b['pub_date']); });
        } else {
            usort($posts, function($a, $b) { return strtotime($b['pub_date']) <=> strtotime($a['pub_date']); });
        }

        // Assign priorities
        $maxPriority = $this->Post_model->get_max_priority();
        foreach ($posts as $i => &$p) {
            $p['priority'] = $maxPriority + $i + 1;
        }
        unset($p); // Break the reference with the last element


        // Save
        foreach ($posts as $p) {
            $this->Post_model->insert($p);
        }

        $this->session->set_flashdata('success', 'Feed imported successfully!');
        redirect('rss/import');
    }

    private function extractImageFromItem($item)
    {
        // 1. enclosure
        $enclosure = $item->get_enclosure();
        if ($enclosure && $enclosure->get_link()) {
            return $enclosure->get_link();
        }

        // 2. media:content
        $media = $item->get_item_tags(SIMPLEPIE_NAMESPACE_MEDIARSS, 'content');
        if (!empty($media[0]['attribs']['']['url'])) {
            return $media[0]['attribs']['']['url'];
        }

        // 3. description regex
        $description = $item->get_description();
        if ($description && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $description, $match)) {
            return $match[1];
        }

        // 4. content regex
        $content = $item->get_content();
        if ($content && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $match)) {
            return $match[1];
        }

        return null;
    }
}
