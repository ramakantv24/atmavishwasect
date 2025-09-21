<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Category extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('category_model');
        $this->isLoggedIn();
    }

    function categoryListing()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {

            $pageUrl =  "category/list/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            $this->load->library('pagination');
            $count = $this->category_model->listingCount($searchText);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['userRecords'] = $this->category_model->getPaged($searchText, $returns["page"], $segment);
            $this->global['pageTitle'] = 'Category Listing';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $this->loadViews("category/list", $this->global, $data, NULL);
        }
    }

    function addNew()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Add New Category';
            $this->loadViews("category/add", $this->global, NULL, NULL);
        }
    }

    function postCategoryRequest()
    {
        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $description = strtolower($this->security->xss_clean($this->input->post('description')));
        $slug = slugify($name);

    
        $userInfo = array(
            'name' => $name,
            'description' => $description,
            'slug' => $slug,
            'create_date' => date('Y-m-d H:i:s')
        );
        $result = $this->category_model->add($userInfo);
        if ($result > 0) {
                      $this->session->set_flashdata('success', 'Category created successfully');
        } else {
            $this->session->set_flashdata('error', 'Category creation failed');
        }
        redirect('category/create');
    }

    function edit($param  = NULL)
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            if ($param == null) {
                $this->pageNotFound();
            }

            $userInfo = $this->category_model->getSingleRecord($param);
            $data['userInfo'] = $userInfo;            
            $this->global['pageTitle'] = 'Edit Category';
            $this->loadViews("category/edit", $this->global, $data, NULL);
        }
    }

    function editCategoryRequest()
    {
        $id = ucwords(strtolower($this->security->xss_clean($this->input->post('id'))));

        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $description = strtolower($this->security->xss_clean($this->input->post('description')));
        $slug = slugify($name);

    
        $userInfo = array(
            'name' => $name,
            'description' => $description,
            'slug' => $slug,
        );

        $result = $this->category_model->edit($userInfo, $id);
        if ($result > 0) {
            // $cardNumber = (100000 + $id);
            // $arr = array(
            //     'card_number' => "phc-" . $taluka . "-" . $cardNumber
            // );
            // $this->ssy_model->edit($arr, $result);
            $this->session->set_flashdata('success', 'Category updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Category updation failed');
        }
        redirect('category/edit/' . $id);
    }

    function pageNotFound()
    {
        $this->global['pageTitle'] = 'Atmavishwas : 404 - Page Not Found';

        $this->loadViews("404", $this->global, NULL, NULL);
    }

    function deleteCategory()
    {
        if ($this->isAdmin() == TRUE) {
            echo (json_encode(array('status' => 'access')));
        } else {
            $userId = $this->input->post('recordId');
            $result = $this->category_model->deleteRecord($userId);
            if ($result > 0) {
                echo (json_encode(
                    array('status' => TRUE)
                ));
            } else {
                echo (json_encode(array('status' => FALSE)));
            }
        }
    }
}