<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Employeebranch extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('employee_model');
        $this->isLoggedIn();
		error_reporting(0);
    }

    function employeeListing()
    { 
	    if ($this->session->userdata('role')!=5) {
            $this->loadThis();
        } else {

            $pageUrl =  "branch-employee/list/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            $this->load->library('pagination');
			
			$branchInfo = $this->employee_model->getBranchInfo($this->session->userdata('userId'));
			$branch_id = $branchInfo->id;
			
            $count = $this->employee_model->listingCountBranch($searchText,$branch_id);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
        
            $data['userRecords'] = $this->employee_model->getPagedBranch($searchText, $returns["page"], $segment,$branch_id);
            $this->global['pageTitle'] = 'Employee Listing';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $this->loadViews("branch_employee/list", $this->global, $data, NULL);
        }
    }

    function addNew()
    {  
        if ($this->session->userdata('role')!=5) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Add New Employee';
			//$data['branch_list'] = $this->employee_model->get_branch_list();
			
			$branchInfo = $this->employee_model->getBranchInfo($this->session->userdata('userId'));
			$branch_id = $branchInfo->id;
			
            $this->loadViews("branch_employee/add", $this->global, $data, NULL);
        }
    }
	
    function postEmployeeRequest()
    {
        $name            = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $employee_code   = $this->input->post('employee_code');
        $address         = $this->input->post('address');
        $designation     = $this->input->post('designation');
        $blood_group     = $this->input->post('blood_group');
        $mobile 		 = $this->input->post('mobile');
        $adhaar_no       = $this->input->post('adhaar_no');
        $is_active       = $this->input->post('is_active'); 
        $employee_photo  = ""; 
		
		
        $chectDuplicateRec = $this->employee_model->checkEmpDuplicateRecords($employee_code);
		if(!empty($chectDuplicateRec->id)){
			$this->session->set_flashdata('error', 'Employee code all ready exist.');
			redirect('branch-employee/create');
		}
		
        if ($_FILES['employee_photo']['name'] != "") {
            $temp = explode(".", $_FILES["employee_photo"]["name"]);
            $employee_photo = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["employee_photo"]["tmp_name"], "images/employee/" . $employee_photo);
        }
		
		$addUserTableData = array(
			'email'               => $this->input->post('email'),
			'password'            => getHashedPassword($this->input->post('password')),
			'name'                => $name,
			'mobile'              => $mobile,
			'roleId '             => 3,
			'createdBy'           => $this->session->userdata('userId'),
			'createdDtm' 		  => date('Y-m-d H:i:s'),
			'updatedBy' 		  => $this->session->userdata('userId'),
			'updatedDtm' 		  => date('Y-m-d H:i:s'),
		);
		
		#EMP REGISTER
		$getLastUserID = $this->employee_model->add_employe_to_user_table($addUserTableData);
		
		$branchInfo = $this->employee_model->getBranchInfo($this->session->userdata('userId'));
		$branch_id = $branchInfo->id;
		
        $userInfo = array(
            'name'                => $name,
            'user_id'             => $getLastUserID,
            'branch_id'           => $branch_id,
            'employee_code'       => $employee_code,
            'address'             => $address,
            'designation'         => $designation,
            'blood_group'         => $blood_group,
            'mobile'              => $mobile,
            'adhaar_no'           => $adhaar_no,
            'is_active'           => $is_active == '1' ? 1 : 0,
            'barcode_image'       => "",
            'employee_image_url'  => $employee_photo,
            'create_date' 		  => date('Y-m-d H:i:s')
        );
		
        $result = $this->employee_model->add($userInfo);
        if ($result > 0) {
            //$employeeCode = (100000 + $result);            
            $param = array(
                //'employee_code' =>  $employeeCode,
                'barcode_image' =>  $this->set_qrcode($employee_code)
            );
            $this->employee_model->edit($param, $result);

            $this->session->set_flashdata('success', 'Employee created successfully');
        } else {
            $this->session->set_flashdata('error', 'Employee creation failed');
        }


        redirect('branch-employee/create');
    }

    function edit($param  = NULL)
    {
        if ($this->session->userdata('role')!=5) {
            $this->loadThis();
        } else {
            if ($param == null) {
                $this->pageNotFound();
            }

            $data['userInfo'] = $this->employee_model->getSingleRecord($param);
            $this->global['pageTitle'] = 'Edit Employee';
            $this->loadViews("branch_employee/edit", $this->global, $data, NULL);
        }
    }

    function editEmployeeRequest()
    {
        $id = ucwords(strtolower($this->security->xss_clean($this->input->post('id'))));
        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $address = $this->input->post('address');
        $designation = $this->input->post('designation');
        $blood_group = $this->input->post('blood_group');
        $mobile = $this->input->post('mobile');
        $adhaar_no = $this->input->post('adhaar_no');
        $is_active = $this->input->post('is_active');
        
        //$existMember = $this->employee_model->getMemberInfo($card_number);

        $employee_photo = "";

        if ($_FILES['employee_photo']['name'] != "") {
            $temp = explode(".", $_FILES["employee_photo"]["name"]);
            $employee_photo = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["employee_photo"]["tmp_name"], "images/employee/" . $employee_photo);
        }

        $userInfo = array(
            'name' => $name,
            'address' => $address,
            'designation' => $designation,
            'blood_group' => $blood_group,
            'adhaar_no'=> $adhaar_no,
            'is_active' => $is_active == '1' ? 1 : 0,
            'mobile' => $mobile,
        );
        
        if(!empty($employee_photo)){
            $userInfo["employee_image_url"] = $employee_photo;
        }
        $result = $this->employee_model->edit($userInfo, $id);
        ($result > 0) ?
            $this->session->set_flashdata('success', 'Employee updated successfully')
            : $this->session->set_flashdata('error', 'Employee updation failed');
        redirect('branch-employee/edit/' . $id);
    }

    function pageNotFound()
    {
        $this->global['pageTitle'] = 'Atmavishwas : 404 - Page Not Found';

        $this->loadViews("404", $this->global, NULL, NULL);
    }

    function deleteEmployee()
    {
        if ($this->session->userdata('role')!=5) {
            echo (json_encode(array('status' => 'access')));
        } else {
            $userId = $this->input->post('recordId');
			
			$employeeInfo   = $this->employee_model->getEmployeeInfoByID($userId);
			$this->employee_model->deleteUsersRecord($employeeInfo->user_id);
			
            $result = $this->employee_model->deleteRecord($userId);
            if ($result > 0) {
                echo (json_encode(
                    array('status' => TRUE)
                ));
            } else {
                echo (json_encode(array('status' => FALSE)));
            }
        }
    }

    function set_barcode($code)
    {
        $this->load->library('zend');
        $this->zend->load('Zend/Barcode');
        $file = Zend_Barcode::draw('code128', 'image', array('text' => $code), array());
        $code = time() . $code;
        $store_image = imagepng($file, "images/barcode/{$code}.png");
        //$store_image = imagepng($file, "../barcode/{$code}.png");
        return $code . '.png';
    }

    function set_qrcode($code)
    {
        $this->load->library('ciqrcode');
        $config['size']			= '2048'; //interger, the default is 1024
        $this->ciqrcode->initialize($config);
        $text = $code;
        $code = time() . $code;        
        QRcode::png($text,"images/barcode/{$code}.png");
        //$store_image = imagepng($file, "../barcode/{$code}.png");
        return $code . '.png';
    }
	
	#UPDATE EMP FOR USERS TABLES
	function update_employee()
    {  
        if ($this->session->userdata('role')!=5) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Update Employee';
			
			$data['emp_list']    = $this->employee_model->get_employee_list();
			$data['branch_list'] = $this->employee_model->get_branch_list();
            $this->loadViews("branch_employee/update_emp", $this->global, $data, NULL);
        }
    }
	function update_employee_action()
    {  
		$empInfo = $this->employee_model->getSingleRecord($this->input->post('employee_id'));
		if(!empty($empInfo->id)) {
			$addUserTableData = array(
				'email'               => $this->input->post('email'),
				'password'            => getHashedPassword($this->input->post('password')),
				'name'                => $empInfo->name,
				'mobile'              => $empInfo->mobile,
				'roleId '             => 3,
				'createdBy'           => $this->session->userdata('userId'),
				'createdDtm' 		  => date('Y-m-d H:i:s'),
				'updatedBy' 		  => $this->session->userdata('userId'),
				'updatedDtm' 		  => date('Y-m-d H:i:s'),
			);
			
		    $getLastUserID = $this->employee_model->add_employe_to_user_table($addUserTableData);
		   
		    $userInfo = array(
				'user_id'             => $getLastUserID,
				'branch_id'           => $this->input->post('branch_id'),
			);
			
			$this->employee_model->edit($userInfo, $this->input->post('employee_id'));
			$this->session->set_flashdata('success', 'Employee updated successfully');
			redirect('branch-employee/update');
		}
    }
   
}