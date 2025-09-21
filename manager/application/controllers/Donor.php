<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Donor extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('donor_model');
        $this->isLoggedIn();
    }

    function donorListing()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {

            $pageUrl =  "donor/list/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            $this->load->library('pagination');
            $count = $this->donor_model->listingCount($searchText);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['userRecords'] = $this->donor_model->getPaged($searchText, $returns["page"], $segment);
            $this->global['pageTitle'] = 'Donor Listing';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $this->loadViews("donor/list", $this->global, $data, NULL);
        }
    }

   

    function deleteDonor()
    {
        if($this->isAdmin() == TRUE)
        {
            echo(json_encode(array('status'=>'access')));
        }
        else
        {
            $userId = $this->input->post('recordId');
            $result = $this->donor_model->deleteRecord($userId);            
            if ($result > 0) { 
                echo(json_encode(
                    array('status'=>TRUE))
            ); }
            else { echo(json_encode(array('status'=>FALSE))); }
        }
    }

    function pageNotFound()
    {
        $this->global['pageTitle'] = 'Atmavishwas : 404 - Page Not Found';
        
        $this->loadViews("404", $this->global, NULL, NULL);
    }

   
}