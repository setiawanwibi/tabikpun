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
|	$route['default_controller'] = 'auth/login';
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

$route['home'] = 'home/index';
$route['renlak'] = 'renlak/index';
$route['competency-innovation'] = 'CompetencyInnovation/index';
$route['competency-innovation/sop'] = 'CompetencyInnovation/sop';
$route['competency-innovation/pelatihan'] = 'CompetencyInnovation/pelatihan';
$route['competency-innovation/new-innovation'] = 'CompetencyInnovation/new_innovation';

// Bisnis Proses
$route['bisnis-proses'] = 'BisnisProses/index';
$route['bisnis-proses/sarana-distribusi'] = 'BisnisProses/sarana_distribusi';
$route['bisnis-proses/distribusi-obat'] = 'BisnisProses/distribusi_obat';
$route['bisnis-proses/distribusi-pangan'] = 'BisnisProses/distribusi_pangan';
$route['bisnis-proses/distribusi-kosmetik'] = 'BisnisProses/distribusi_kosmetik';
$route['bisnis-proses/distribusi-oba-sk'] = 'BisnisProses/distribusi_oba_sk';
$route['bisnis-proses/sarprod-md'] = 'BisnisProses/sarprod_md';
$route['bisnis-proses/sarprod-oba'] = 'BisnisProses/sarprod_oba';
$route['bisnis-proses/sarprod-kosmetik'] = 'BisnisProses/sarprod_kosmetik';
$route['bisnis-proses/sampling-uji-monev-tms'] = 'BisnisProses/sampling_uji_monev_tms';
$route['bisnis-proses/tl-sampel-tms'] = 'BisnisProses/tl_sampel_tms';
$route['bisnis-proses/temuan-produk'] = 'BisnisProses/temuan_produk';
$route['bisnis-proses/iklan'] = 'BisnisProses/iklan';
$route['bisnis-proses/sppg'] = 'BisnisProses/sppg';
$route['bisnis-proses/pendampingan-haccp-sppg'] = 'BisnisProses/pendampingan_haccp_sppg';
$route['bisnis-proses/klb'] = 'BisnisProses/klb';
$route['bisnis-proses/tembakau'] = 'BisnisProses/tembakau';
$route['bisnis-proses/cesium-137'] = 'BisnisProses/cesium_137';
$route['bisnis-proses/tl-pengaduan'] = 'BisnisProses/tl_pengaduan';
$route['bisnis-proses/dak'] = 'BisnisProses/dak';
$route['bisnis-proses/iku-tl'] = 'BisnisProses/iku_tl';
$route['bisnis-proses/monev-email'] = 'BisnisProses/monev_email';

// Program Review
$route['program-review'] = 'ProgramReview/index';
$route['program-review/money-bulanan'] = 'ProgramReview/money_bulanan';
$route['program-review/system-audit'] = 'ProgramReview/system_audit';
$route['program-review/document-review'] = 'ProgramReview/document_review';
$route['program-review/management-review'] = 'ProgramReview/management_review';

// Admin
$route['admin'] = 'admin/dashboard/index';
$route['admin/dashboard'] = 'admin/dashboard/index';
$route['admin/users'] = 'admin/users/index';
$route['admin/users/create'] = 'admin/users/create';
$route['admin/users/update/(:num)'] = 'admin/users/update/$1';
$route['admin/users/reset-password/(:num)'] = 'admin/users/reset_password/$1';
$route['admin/users/toggle-status/(:num)'] = 'admin/users/toggle_status/$1';
$route['admin/users/delete/(:num)'] = 'admin/users/delete/$1';
$route['admin/activity-logs'] = 'admin/ActivityLogs/index';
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
$route['default_controller'] = 'auth/login';
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

$route['home'] = 'home/index';
$route['renlak'] = 'renlak/index';
$route['competency-innovation'] = 'CompetencyInnovation/index';
$route['competency-innovation/sop'] = 'CompetencyInnovation/sop';
$route['competency-innovation/pelatihan'] = 'CompetencyInnovation/pelatihan';
$route['competency-innovation/new-innovation'] = 'CompetencyInnovation/new_innovation';

// Bisnis Proses
$route['bisnis-proses'] = 'BisnisProses/index';
$route['bisnis-proses/sarana-distribusi'] = 'BisnisProses/sarana_distribusi';
$route['bisnis-proses/distribusi-obat'] = 'BisnisProses/distribusi_obat';
$route['bisnis-proses/distribusi-pangan'] = 'BisnisProses/distribusi_pangan';
$route['bisnis-proses/distribusi-kosmetik'] = 'BisnisProses/distribusi_kosmetik';
$route['bisnis-proses/distribusi-oba-sk'] = 'BisnisProses/distribusi_oba_sk';
$route['bisnis-proses/sarprod-md'] = 'BisnisProses/sarprod_md';
$route['bisnis-proses/sarprod-oba'] = 'BisnisProses/sarprod_oba';
$route['bisnis-proses/sarprod-kosmetik'] = 'BisnisProses/sarprod_kosmetik';
$route['bisnis-proses/sampling-uji-monev-tms'] = 'BisnisProses/sampling_uji_monev_tms';
$route['bisnis-proses/tl-sampel-tms'] = 'BisnisProses/tl_sampel_tms';
$route['bisnis-proses/temuan-produk'] = 'BisnisProses/temuan_produk';
$route['bisnis-proses/iklan'] = 'BisnisProses/iklan';
$route['bisnis-proses/sppg'] = 'BisnisProses/sppg';
$route['bisnis-proses/pendampingan-haccp-sppg'] = 'BisnisProses/pendampingan_haccp_sppg';
$route['bisnis-proses/klb'] = 'BisnisProses/klb';
$route['bisnis-proses/tembakau'] = 'BisnisProses/tembakau';
$route['bisnis-proses/cesium-137'] = 'BisnisProses/cesium_137';
$route['bisnis-proses/tl-pengaduan'] = 'BisnisProses/tl_pengaduan';
$route['bisnis-proses/dak'] = 'BisnisProses/dak';
$route['bisnis-proses/iku-tl'] = 'BisnisProses/iku_tl';
$route['bisnis-proses/monev-email'] = 'BisnisProses/monev_email';

// Program Review
$route['program-review'] = 'ProgramReview/index';
$route['program-review/money-bulanan'] = 'ProgramReview/money_bulanan';
$route['program-review/system-audit'] = 'ProgramReview/system_audit';
$route['program-review/document-review'] = 'ProgramReview/document_review';
$route['program-review/management-review'] = 'ProgramReview/management_review';

// Admin
$route['admin'] = 'admin/dashboard/index';
$route['admin/dashboard'] = 'admin/dashboard/index';
$route['admin/users'] = 'admin/users/index';
$route['admin/users/create'] = 'admin/users/create';
$route['admin/users/update/(:num)'] = 'admin/users/update/$1';
$route['admin/users/reset-password/(:num)'] = 'admin/users/reset_password/$1';
$route['admin/users/toggle-status/(:num)'] = 'admin/users/toggle_status/$1';
$route['admin/users/delete/(:num)'] = 'admin/users/delete/$1';
$route['admin/activity-logs'] = 'admin/ActivityLogs/index';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
