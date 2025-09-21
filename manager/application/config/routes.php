<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
|	https://codeigniter.com/user_guide/general/routing.html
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

$route['default_controller'] = "login";
$route['404_override'] = 'error_404';
$route['translate_uri_dashes'] = FALSE;


/*********** USER DEFINED ROUTES *******************/

$route['loginMe'] = 'login/loginMe';
$route['verify-otp'] = 'login/otpVerify';
$route['dashboard'] = 'user';
$route['logout'] = 'user/logout';
$route['userListing'] = 'user/userListing';
$route['userListing/(:num)'] = "user/userListing/$1";
$route['addNew'] = "user/addNew";
$route['addNewUser'] = "user/addNewUser";
$route['editOld'] = "user/editOld";
$route['editOld/(:num)'] = "user/editOld/$1";
$route['editUser'] = "user/editUser";
$route['deleteUser'] = "user/deleteUser";
$route['profile'] = "user/profile";
$route['profile/(:any)'] = "user/profile/$1";
$route['profileUpdate'] = "user/profileUpdate";
$route['profileUpdate/(:any)'] = "user/profileUpdate/$1";

$route['loadChangePass'] = "user/loadChangePass";
$route['changePassword'] = "user/changePassword";
$route['changePassword/(:any)'] = "user/changePassword/$1";
$route['pageNotFound'] = "user/pageNotFound";
$route['checkEmailExists'] = "user/checkEmailExists";
$route['login-history'] = "user/loginHistoy";
$route['login-history/(:num)'] = "user/loginHistoy/$1";
$route['login-history/(:num)/(:num)'] = "user/loginHistoy/$1/$2";

$route['forgotPassword'] = "login/forgotPassword";
$route['resetPasswordUser'] = "login/resetPasswordUser";
$route['resetPasswordConfirmUser'] = "login/resetPasswordConfirmUser";
$route['resetPasswordConfirmUser/(:any)'] = "login/resetPasswordConfirmUser/$1";
$route['resetPasswordConfirmUser/(:any)/(:any)'] = "login/resetPasswordConfirmUser/$1/$2";
$route['createPasswordUser'] = "login/createPasswordUser";

$route['coordinator/list'] = 'hospital/hospitalListing';
$route['coordinator/list/(:any)'] = 'hospital/hospitalListing/$1';
$route['coordinator/create'] = 'hospital/addNew';
$route['coordinator/delete'] = 'hospital/deleteHospital';
$route['coordinator/edit/(:any)'] = 'hospital/edit/$1';


$route['phc/list'] = 'phc/ssyListing';
$route['phc/list/(:any)'] = 'phc/ssyListing/$1';
$route['phc/create'] = 'phc/addNew';
$route['phc/delete'] = 'phc/deletePhc';
$route['phc/edit/(:any)'] = 'phc/edit/$1';
$route['phc/renewMember'] = 'phc/renewMember'; 

$route['donor/list'] = 'donor/donorListing';
$route['donor/list/(:any)'] = 'donor/donorListing/$1';
$route['donor/create'] = 'donor/addNew';
$route['donor/delete'] = 'donor/deleteDonor';
$route['donor/edit/(:any)'] = 'donor/edit/$1';

#BRANCH EMP LIST START
$route['branch-employee/list']                 = 'employeebranch/employeeListing';
$route['branch-employee/list/(:any)']          = 'employeebranch/employeeListing/$1';
$route['branch-employee/create']               = 'employeebranch/addNew';
$route['branch-employee/postEmployeeRequest']  = 'employeebranch/postEmployeeRequest';
$route['branch-employee/delete']               = 'employeebranch/deleteEmployee';
$route['branch-employee/edit/(:any)']          = 'employeebranch/edit/$1';
$route['branch-employee/editEmployeeRequest']  = 'employeebranch/editEmployeeRequest';
#BRANCH EMP LIST END

$route['employee/list'] = 'employee/employeeListing';
$route['employee/list/(:any)'] = 'employee/employeeListing/$1';
$route['employee/create'] = 'employee/addNew';
$route['employee/delete'] = 'employee/deleteEmployee';
$route['employee/edit/(:any)'] = 'employee/edit/$1';

$route['report/phc']      = 'report/phcReport';
$route['report/excel/phc']      = 'report/phcReportExportInExcel';
$route['report/phc/(:any)'] = 'report/phcReport/$1';
$route['report/employee'] = 'report/phcEmployee';
$route['report/employee/(:any)'] = 'report/phcEmployee/$1';
$route['report/phcExpire']      = 'report/phcReportExpired';
$route['report/phcExpire/(:any)'] = 'report/phcReportExpired/$1';
$route['report/export/phc']      = 'report/phcReportExportPdf';
$route['report/export/phc/(:any)']      = 'report/phcReportExportPdf/$1';

$route['accounting/member'] = 'phc/viewAccountingMember';
$route['accounting/save'] = 'phc/saveAccounting';
$route['accounting/savegallary'] = 'phc/saveGallary';
$route['accounting/update'] = 'phc/updateAccounting';
$route['accounting/delete/(:any)'] = 'phc/deleteAccounting/$1';
$route['accounting/delete_gallery_image/(:num)/(:any)'] = 'phc/delete_gallery_image/$1/$2';
$route['accounting/export/excel/(:any)'] = 'phc/accounting_export_excel/$1';

#BRANCH ROUTES START
$route['branch/add']                    = 'Branch/add_branch';
$route['branch/add_branch_action']      = 'Branch/add_branch_action';
$route['branch/edit/(:any)']            = 'Branch/edit_branch/$1';
$route['branch/branch_edit_action']     = 'Branch/branch_edit_action';
$route['branch/delete/(:any)']          = 'Branch/delete_branch/$1';
$route['branch/list']                   = 'Branch/branch';
#BRANCH ROUTES END

#OPERATOR ROUTES START
$route['operator/list']                   = 'operator/employeeListing';
$route['operator/list/(:any)']            = 'operator/employeeListing/$1';
$route['operator/create']                 = 'operator/addNew';
$route['operator/delete']                 = 'operator/deleteEmployee';
$route['operator/edit/(:any)']            = 'operator/edit/$1';
#OPERATOR ROUTES END

#BRANCH OPERATOR LIST START
$route['branch-operator/list']            = 'operatorbranch/employeeListing';
$route['branch-operator/list/(:any)']     = 'operatorbranch/employeeListing/$1';
$route['branch-operator/create']          = 'operatorbranch/addNew';
$route['branch-operator/delete']          = 'operatorbranch/deleteEmployee';
$route['branch-operator/edit/(:any)']     = 'operatorbranch/edit/$1';
#BRANCH OPERATOR LIST END

$route['branch-phc/list']                 = 'Phcbranch/ssyListing';
$route['branch-phc/list/(:any)']          = 'Phcbranch/ssyListing/$1';
$route['branch-phc/create']               = 'Phcbranch/addNew';
$route['branch-phc/postPhcRequest']       = 'Phcbranch/postPhcRequest';
$route['branch-phc/editHospitalRequest']  = 'Phcbranch/editHospitalRequest';
$route['branch-phc/delete'] 	          = 'Phcbranch/deletePhc';
$route['branch-phc/edit/(:any)']          = 'Phcbranch/edit/$1';
$route['branch-phc/renewMember']          = 'Phcbranch/renewMember';
$route['branch-phc/view_pdf/(:any)']      = 'Phcbranch/view_pdf/$1';


#OPERATOR ROUTES END

#OPERATOR PHC MGNT ROUTES
$route['operator-phc/list']                 = 'Phcoperator/ssyListing';
$route['operator-phc/list/(:any)']          = 'Phcoperator/ssyListing/$1';
$route['operator-phc/create']               = 'Phcoperator/addNew';
$route['operator-phc/postPhcRequest']       = 'Phcoperator/postPhcRequest';
$route['operator-phc/editHospitalRequest']  = 'Phcoperator/editHospitalRequest';
$route['operator-phc/delete'] 	            = 'Phcoperator/deletePhc';
$route['operator-phc/edit/(:any)']          = 'Phcoperator/edit/$1';
$route['operator-phc/renewMember']          = 'Phcoperator/renewMember';
$route['operator-phc/view_pdf/(:any)']      = 'Phcoperator/view_pdf/$1';

#EMPLOYEE PHC MGNT ROUTES
$route['employee-phc/list']                 = 'Phcemployee/ssyListing';
$route['employee-phc/list/(:any)']          = 'Phcemployee/ssyListing/$1';
$route['employee-phc/create']               = 'Phcemployee/addNew';
$route['employee-phc/postPhcRequest']       = 'Phcemployee/postPhcRequest';
$route['employee-phc/editHospitalRequest']  = 'Phcemployee/editHospitalRequest';
$route['employee-phc/delete'] 	            = 'Phcemployee/deletePhc';
$route['employee-phc/edit/(:any)']          = 'Phcemployee/edit/$1';
$route['employee-phc/renewMember']          = 'Phcemployee/renewMember';
$route['employee-phc/view_pdf/(:any)']      = 'Phcemployee/view_pdf/$1';

#ROUTES SCRIPT FOR UPDATE EMPLOYE LOGIN START
$route['employee/update']                    = 'Employee/update_employee';
$route['employee/update_employee_action']      = 'Employee/update_employee_action';
#ROUTES SCRIPT FOR UPDATE EMPLOYE LOGIN END

#Gallery Routes
$route['gallery/list'] = 'gallery/galleryListing';
$route['gallery/list/(:any)'] = 'gallery/galleryListing/$1';
$route['gallery/create'] = 'gallery/addNew';
$route['gallery/delete/(:any)'] = 'gallery/deleteGallery/$1';
$route['gallery/view/(:any)'] = 'gallery/galleryView/$1';

$route['category/list'] = 'category/categoryListing';
$route['category/list/(:any)'] = 'category/categoryListing/$1';
$route['category/create'] = 'category/addNew';
$route['category/delete'] = 'category/deleteCategory';
$route['category/edit/(:any)'] = 'category/edit/$1';

#Get Api By Ramakant
$route['api/member/list'] = 'api/getAllMembers';
$route['api/member/totals'] = 'api/getTotalAccountMembers';
$route['api/getgallary/(:any)'] = 'api/getGallary/$1';
$route['api/verifyqr/(:any)'] = 'api/verifyqr/$1';
$route['api/category/list'] = 'api/getAllcategory';

$route['api/affiliation/list'] = 'api/getAffiliation';

/* End of file routes.php */
/* Location: ./application/config/routes.php */
