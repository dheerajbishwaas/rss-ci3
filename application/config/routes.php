<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'posts';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['posts'] = 'posts/index';
$route['dashboard'] = 'posts/dashboard';
$route['posts/reorder'] = 'posts/reorder';
$route['posts/delete'] = 'posts/delete';
$route['posts/assign/(:num)'] = 'posts/assign/$1';
$route['posts/saveAssignment/(:num)'] = 'posts/saveAssignment/$1';

$route['rss/import'] = 'rss/import'; // Assuming Rss controller is named Rss
$route['rss/fetch'] = 'rss/fetch';
