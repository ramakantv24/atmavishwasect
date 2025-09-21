<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Hospital extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('hospital_model');
        $this->load->model('category_model');
        $this->isLoggedIn();
    }

    function hospitalListing()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {

            $pageUrl =  "coordinator/list/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            $query  = empty($searchText) ? null : "category like '%".$searchText."%'";       
            $this->load->library('pagination');
            $count = $this->hospital_model->listingCount($query);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
           
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['userRecords'] = $this->hospital_model->getPaged($query, $returns["page"], $segment);
            $this->global['pageTitle'] = 'Coordinators Listing';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $data['categories'] =$this->category_model->getPaged(null, 20, 0);
            
            $this->loadViews("hospital/list", $this->global, $data, NULL);
        }
    }

    function addNew()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Add New Record';
            $data["categories"] = $this->category_model->getCategoryList("",0,0);
            $this->loadViews("hospital/add", $this->global, $data, NULL);
        }
    }

    function postHospitalRequest()
    {
        
        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $location = strtolower($this->security->xss_clean($this->input->post('location')));
        $mobile = $this->input->post('mobile');
        $discount_from = $this->input->post('discount_from');
        $discount = $this->input->post('discount');
        $category = strtolower($this->security->xss_clean($this->input->post('category')));
        $image_url = "";

        if ($_FILES['image_url']['name'] != "") {
            $temp = explode(".", $_FILES["image_url"]["name"]);
            $image_url = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["image_url"]["tmp_name"], "images/offices/" . $image_url);
        }

        $userInfo = array(
            'name' => $name, 
            'category' => $category,
            'location' => $location, 
            'mobile' => $mobile,
            'discount_from' => $discount_from,
            'discount' => $discount,
            'create_date' => date('Y-m-d H:i:s'),
            'modified_date' => date('Y-m-d H:i:s')
        );
        $result = $this->hospital_model->add($userInfo);
        ($result > 0) ?
            $this->session->set_flashdata('success', 'Record created successfully')
            : $this->session->set_flashdata('error', 'Record creation failed');
        redirect('coordinator/create');
    }

    function deleteHospital()
    {
        if ($this->isAdmin() == TRUE) {
            echo (json_encode(array('status' => 'access')));
        } else {
            $userId = $this->input->post('recordId');
            $result = $this->hospital_model->deleteRecord($userId);
            if ($result > 0) {
                echo (json_encode(
                    array('status' => TRUE)
                ));
            } else {
                echo (json_encode(array('status' => FALSE)));
            }
        }
    }

    function pageNotFound()
    {
        $this->global['pageTitle'] = 'Atmavishwas : 404 - Page Not Found';

        $this->loadViews("404", $this->global, NULL, NULL);
    }

    function edit($param  = NULL)
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            if ($param == null) {
                $this->pageNotFound();
            }
            $data["categories"] = $this->category_model->getCategoryList("",0,0);
            $data['userInfo'] = $this->hospital_model->getSingleRecord($param);
            $this->global['pageTitle'] = 'Edit Record';
            
            $this->loadViews("hospital/edit", $this->global, $data, NULL);
        }
    }

    function editHospitalRequest()
    {
        $id = ucwords(strtolower($this->security->xss_clean($this->input->post('id'))));
        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $location = strtolower($this->security->xss_clean($this->input->post('location')));
        $mobile = $this->input->post('mobile');
        $category = strtolower($this->security->xss_clean($this->input->post('category')));
        $discount_from = $this->input->post('discount_from');
        $discount = $this->input->post('discount');
        $userInfo = array(
            'name' => $name, 
            'category' => $category,
            'location' => $location, 
            'mobile' => $mobile,
            'discount_from' => $discount_from,
            'discount' => $discount,
            'modified_date' => date('Y-m-d H:i:s')
        );
        $image_url = "";
        if ($_FILES['image_url']['name'] != "") {
            $temp = explode(".", $_FILES["image_url"]["name"]);
            $image_url = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["image_url"]["tmp_name"], "images/offices/" . $image_url);
            $userInfo["image_url"] = $image_url;
        }

        $result = $this->hospital_model->edit($userInfo, $id);
        ($result > 0) ?
            $this->session->set_flashdata('success', 'Record updated successfully')
            : $this->session->set_flashdata('error', 'Record updation failed');
        redirect('coordinator/edit/' . $id);
    }
}