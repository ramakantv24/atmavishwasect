<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Branch extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ssy_model');
        $this->load->model('branch_model');
        $this->isLoggedIn();
		error_reporting(0);
    }
 
    #BRANCH CODE START HERE
	function add_branch()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Add Branch';
            $this->loadViews("branch/add", $this->global, NULL, NULL);
        }
    }
	
	function add_branch_action(){
		

       $addUserTableData = array(
			'email'               => $this->input->post('email'),
			'password'            => getHashedPassword($this->input->post('password')),
			'name'                => $_POST['name'],
			'mobile'              => $_POST['mobile'],
			'roleId '             => 5,
			'createdBy'           => $this->session->userdata('userId'),
			'createdDtm' 		  => date('Y-m-d H:i:s'),
			'updatedBy' 		  => $this->session->userdata('userId'),
			'updatedDtm' 		  => date('Y-m-d H:i:s'),
		);
		
		#BRANCH REGISTER
		$getLastUserID = $this->branch_model->add_branch_to_user_table($addUserTableData);
		
		$branchDataInfo = array(
            'user_id'       => $getLastUserID,
            'name'          => $_POST['name'],
            'mobile'        => $_POST['mobile'],
            'address'       => $_POST['address'],
            'created_at'    => date('Y-m-d H:i:s')
        );
		$result = $this->branch_model->add_branch($branchDataInfo);
        if ($result > 0) {
			$this->session->set_flashdata('success', 'Branch created successfully');
		}
		redirect('branch/list');
	}
	
	function edit_branch($branch_id)
    {   
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Edit Branch';
			
			$data['branch_info'] = $this->branch_model->edit_branch_info($branch_id);
            $this->loadViews("branch/edit", $this->global, $data, NULL);
        }
    }
	
	function branch_edit_action(){
		
		$addUserTableData = array(
			//'email'    => $_POST['email'],
			'name'     => $_POST['name'],
			'mobile'   => $_POST['mobile'],
		);
		
		#USERS DATA UPDATE
		$this->branch_model->updateUsersData($addUserTableData,$_POST['user_id']);
		
		$branchDataInfo = array(
            'name'          => $_POST['name'],
            'mobile'        => $_POST['mobile'],
            'address'       => $_POST['address'],
          	'status'       => $_POST['status'],
        );
		$this->branch_model->update_branch($branchDataInfo,$_POST['branch_id']);
		$this->session->set_flashdata('success', 'Branch updated successfully');
		redirect('branch/list');
	}
	
	function delete_branch($branch_id)
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
			
            $this->branch_model->delete_branch($branch_id);
		    $this->session->set_flashdata('success', 'Branch deleted successfully');
		     redirect('branch/list');
        }
    }
	function branch()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $pageUrl =  "/branch/list";
			$this->global['pageTitle'] = 'Branch';
            $data['all_branches'] = $this->branch_model->getBranch();
            
            $this->loadViews("branch/list", $this->global, $data, NULL);
        }
    }
   
}