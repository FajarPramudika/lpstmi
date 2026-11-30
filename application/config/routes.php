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
|	https://codeigniter.com/userguide3/general/routing.html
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
$route['default_controller'] = 'pages';
$route['404_override'] = 'pages/not_found';
$route['translate_uri_dashes'] = FALSE;

// Panel admin (controllers/admin/).
$route['admin'] = 'admin/dashboard';
$route['admin/login'] = 'admin/auth/login';
$route['admin/logout'] = 'admin/auth/logout';

// Arsip post (URL sama dengan WordPress).
$route['category/(:any)/page/(:num)'] = 'posts/category/$1/$2';
$route['category/(:any)'] = 'posts/category/$1';
$route['tag/(:any)/page/(:num)'] = 'posts/tag/$1/$2';
$route['tag/(:any)'] = 'posts/tag/$1';
$route['author/(:any)/page/(:num)'] = 'posts/author/$1/$2';
$route['author/(:any)'] = 'posts/author/$1';

// Pencarian: /?s= (Pages::index), /page/N?s=, /search/<kata>[/page/N], dan live search Blocksy (REST).
$route['page/(:num)'] = 'search/index/$1';
$route['search/(:any)/page/(:num)'] = 'search/term/$1/$2';
$route['search/(:any)'] = 'search/term/$1';
$route['wp-json/wp/v2/search'] = 'search/rest';

// Paket Download Manager: /download/<slug>, unduh lewat ?wpdmdl=<ID>. Bentuk dua segmen = link lama
// HTTrack (/download/<slug>/index<hash>.html?wpdmdl=ID), tetap dilayani selama ada ?wpdmdl.
$route['download/(:any)/(:any)'] = 'downloads/single/$1';
$route['download/(:any)'] = 'downloads/single/$1';

// Halaman statis dari config/pages.php (dibuat oleh tools convert).
foreach (call_user_func(function () {
	include APPPATH.'config/pages.php';
	return array_keys($config['pages']);
}) as $slug)
{
	// home = default_controller; error-404 = halaman 404 (404_override / show_404), bukan URL biasa.
	if ($slug !== 'home' && $slug !== 'error-404')
	{
		$route[$slug] = 'pages/show/'.$slug;
	}
}

// Redirect slug lama yang berubah di situs live.
$route['visi-dan-misi'] = 'pages/redirect_visi_misi';

// Selain itu: permalink post WordPress satu segmen (/judul-post). Harus paling akhir.
$route['(:any)'] = 'posts/single/$1';
