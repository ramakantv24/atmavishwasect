<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Report extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ssy_model');
        $this->load->library('form_validation');
        $this->isLoggedIn();
    }

    function phcReport()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $pageUrl =  "report/phc/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
          	$emp_code1 = $this->input->post('emp_code');
          	$emp_code =  empty($emp_code1) ? "" : "employee_code like '%" . $emp_code1 . "%'";
            $data['emp_code'] = $emp_code1;

            $data['searchText'] = $searchText;
            $searchText =  empty($searchText) ? "" : "card_number like '%" . $searchText . "%'";
            $this->load->library('pagination');
            $count = $this->ssy_model->listingCount($searchText,$emp_code);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['userRecords'] = $this->ssy_model->getPaged2($searchText,$emp_code,$returns["page"], $segment);
          
            $this->global['pageTitle'] = 'PHC Report City Wise';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $data['segment'] = $returns["segment"];
            
            $this->loadViews("report/phcList", $this->global, $data, NULL);
        }
    }

    function phcReportExpired()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $pageUrl =  "report/phcExpire/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $expireDate = $this->security->xss_clean($this->input->post('startDate'));
            $data['searchText'] = $searchText;
            $searchText =  empty($searchText) ? "" : "card_number like '%" . $searchText . "%'";
            $expireDate = empty($expireDate) ?  date('Y/m/d') : $expireDate;
            if (empty($expireDate) && empty($searchText)) {
                $searchText  = "";
            } else {                
                if (empty($searchText)) {                   
                    $searchText = "date_of_expiry like '%" . $expireDate . "%'";
                } else {                   
                    $searchText = $searchText . " and date_of_expiry like '%" . $expireDate . "%'";
                }
            }
           
            $this->load->library('pagination');
            $count = $this->ssy_model->listingCount($searchText);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['userRecords'] = $this->ssy_model->getPaged($searchText, $returns["page"], $segment);
            $this->global['pageTitle'] = 'PHC Report City Wise';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $data['startDate'] = $expireDate;
            $this->loadViews("report/phcListExpire", $this->global, $data, NULL);
        }
    }



    function phcEmployee()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $pageUrl =  "report/employee/";
            $date = strtotime("-7 day", time());
            $startDate = $this->security->xss_clean($this->input->post('startDate')) == null ? date('Y-m-d', $date) :  $this->security->xss_clean($this->input->post('startDate'));
            $endDate = $this->security->xss_clean($this->input->post('endDate')) == null ? date('Y-m-d') :  $this->security->xss_clean($this->input->post('endDate'));
            //$searchText =  empty($searchText) ? "card_number like '%not%'" : "card_number like '%".$searchText."%'";
            $this->load->library('pagination');
            $query = "select
            emp.employee_image_url, emp.barcode_image,
            emp.create_date, emp.name, mem.employee_code, count(*) as records_count FROM 
            tbl_ssy_members mem inner join tbl_employee emp 
            on mem.employee_code = emp.employee_code
            where mem.create_date between '" . $startDate . "' and '" . $endDate . "'            
            group by mem.employee_code";
            $count = $this->ssy_model->getReportCountQuery($query);

            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);

            $data['userRecords'] = $this->ssy_model->getReport($query . " LIMIT " . $returns["page"] . " OFFSET " . $segment . "", $returns["page"], $segment);
            $this->global['pageTitle'] = 'PHC Report City Wise';

            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;
            $data['startDate'] = $startDate;

            $data['endDate'] = $endDate;
            $data['segment'] = $returns["segment"];
            $this->loadViews("report/employeePhcWise", $this->global, $data, NULL);
        }
    }

    function phcReportExportPdf()
    {  
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
          
            $this->load->library('pdf');           
            $pageUrl =  "report/export/phc/";
            $searchText = $this->security->xss_clean($this->input->post('searchText')); 
            $segmentPage = $this->security->xss_clean($this->input->post('segment'));
            $data['searchText'] = $searchText;            
            $searchText =  empty($searchText) ? "" : "card_number like '%" . $searchText . "%'";
            $data['userRecords'] = $this->ssy_model->getAll($searchText);
            
            //$count = $this->ssy_model->listingCount($searchText);
            //$returns = $this->paginationCompress($pageUrl, $count, 10, 4);
            //$returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            //$segment = $returns["page"] * ($returns["segment"] - 1);
            //$segment = $returns["page"] * ($segmentPage - 1);
            //$data['userRecords'] = $this->ssy_model->getPaged($searchText, $returns["page"], $segment);
           
            $this->global['pageTitle'] = 'PHC Report City Wise';
            $this->data['counter'] = 1;
            $data['segment'] =  $segmentPage;
           
            $html = $this->load->view('report/pdfPhcList', $data, true);  
            
            $this->pdf->createPDF($html, 'phc-report', false); 
        }
    }
  
    function phcReportExportInExcel()
    {  
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
          
          $filename = 'Phc-Report-' . date('Ymdhis') . '.csv';
          header("Content-Description: File Transfer");
          header("Content-Disposition: attachment; filename=$filename");
          header("Content-Type: application/csv; ");  
                  
          $searchText = $this->security->xss_clean($this->input->post('searchText'));
		  $emp_code1 = $this->input->post('emp_code');
		  $emp_code =  empty($emp_code1) ? "" : "employee_code like '%" . $emp_code1 . "%'";		  
		  $searchText =  empty($searchText) ? "" : "card_number like '%" . $searchText . "%'";
		  
          $usersData = $this->ssy_model->exportCSVDATA($searchText,$emp_code);
          // file creation 
          $file = fopen('php://output', 'w');

          #$header = array('Profile Image', 'Name','Card Number', 'Gender', 'Family Members', 'Mobile', 'Landmark', 'Village/Colony', 'Taluka', 'District', 'Emp Code', 'Age','Expiry Date');

          $header = array('Name','Card Number', 'Payment Status', 'Delevery date', 'Mobile', 'Landmark', 'Village/Colony', 'Taluka', 'District', 'Emp Code', 'Age','Expiry Date');

          fputcsv($file, $header);
          $dataArr = array();
          foreach ($usersData as $line) {    
			  $arrr = explode('-',$line->card_number);
			  $taluka = $arrr[1];
			  $card_number = $arrr[2];
              $dataArr[]= array($line->name,$card_number,$line->payment_status,$line->delevery_date,$line->mobile,$line->landmark,$line->village,$taluka,$line->city,$line->employee_code,$line->age,$line->date_of_expiry);
          } 
          
          foreach ($dataArr as $line) {              
              fputcsv($file, $line);
          } 
          fclose($file);
          exit;          
        }
    }
  
}
