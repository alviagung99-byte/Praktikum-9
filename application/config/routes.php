<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';

// Route Auth
$route['auth']                 = 'auth/index';
$route['auth/login']           = 'auth/login';
$route['auth/register']        = 'auth/register';
$route['auth/register_process'] = 'auth/register_process';
$route['logout']               = 'auth/logout';

// Route Users / Dashboard
$route['dashboard']             = 'user/dashboard';
$route['users']                 = 'user/index';
$route['users/store']           = 'user/store';
$route['users/update/(:num)']   = 'user/update/$1';
$route['users/delete/(:num)']   = 'user/delete/$1';


// Praktikum 9 - HMVC Posts
$route['posts'] = 'Posts/posts/index';
$route['posts/create'] = 'Posts/posts/create';
$route['posts/store'] = 'Posts/posts/store';
$route['posts/show/(:num)'] = 'Posts/posts/show/$1';
$route['posts/edit/(:num)'] = 'Posts/posts/edit/$1';
$route['posts/update/(:num)'] = 'Posts/posts/update/$1';
$route['posts/delete/(:num)'] = 'Posts/posts/delete/$1';

// Praktikum 9 - CRUD AJAX HMVC
$route['crudjs'] = 'Crudjs/crudjs/index';
$route['crudjs/debug'] = 'Crudjs/crudjs/debug';
$route['crudjs/test'] = 'Crudjs/crudjs/test';
$route['crudjs/get_all'] = 'Crudjs/crudjs/get_all';
$route['crudjs/get_record/(:num)'] = 'Crudjs/crudjs/get_record/$1';
$route['crudjs/store'] = 'Crudjs/crudjs/store';
$route['crudjs/update/(:num)'] = 'Crudjs/crudjs/update/$1';
$route['crudjs/delete/(:num)'] = 'Crudjs/crudjs/delete/$1';

// Praktikum 9 - REST API HMVC
$route['api/auth/register'] = 'Api/auth/register';
$route['api/auth/login'] = 'Api/auth/login';
$route['api/auth/logout'] = 'Api/auth/logout';
$route['api/auth/me'] = 'Api/auth/me';
$route['api/post'] = 'Api/post/handle';
$route['api/post/(:num)'] = 'Api/post/handle/$1';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
