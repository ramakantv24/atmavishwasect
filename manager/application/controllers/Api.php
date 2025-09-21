<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
error_reporting(0);
require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Api extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct() {
		
        parent::__construct();
        $this->load->model('ssy_model');
        $this->load->model('Category_model');
        
    }

    // Example: GET request
    public function getAllMembers()
    {
        $limit = $this->input->get('limit') ?? 10;
        $offset = $this->input->get('offset') ?? 0;
        $searchText = $this->security->xss_clean($this->input->get('search'));

        $alldata = $this->ssy_model->getMembersList2($searchText, $limit, $offset);

        // Get total count for pagination
        $total_records = $this->ssy_model->getMembersCount($searchText);
        $total_pages = $limit > 0 ? ceil($total_records / $limit) : 1;
        $current_page = $limit > 0 ? (floor($offset / $limit) + 1) : 1;

        if (!empty($alldata)) {
            foreach ($alldata as $key => $value) {
                $member_id = $value->id;
                #$alldata[$key]->gallary = $this->ssy_model->getGallary($member_id);
                $gallary = $this->ssy_model->getGallary($member_id);

                if (!empty($gallary)) {
                    foreach ($gallary as $gvalue) {
                        $imgArr =  json_decode($gvalue->images);

                        if (!empty($imgArr)) {
                            foreach ($imgArr as $imgKey => $imgValue) {
                                $imageArr[] = base_url('images/gallary/' . $imgValue);
                            }
                            $alldata[$key]->gallery = $imageArr;
                        } else {
                            $imageArr = [];
                        }
                    }
                } else {
                    $alldata[$key]->gallery = [];
                }
            }
        }
        $data = $alldata;
        echo json_encode([
            'status' => true,
            'data' => $data,
            'total_records' => $total_records,
            'total_pages' => $total_pages,
            'current_page' => $current_page
        ]);
    }

     public function getAffiliation()
    {
        $limit = $this->input->get('limit') ?? 10;
        $offset = $this->input->get('offset') ?? 0;

        // Use GET for filters for consistency
        $nameText = $this->security->xss_clean($this->input->get('name'));
        $categoryText = $this->security->xss_clean($this->input->get('category'));

        // Build search array
        $search = [];
        if (!empty($nameText)) {
            $search['name'] = $nameText;
        }
        if (!empty($categoryText)) {
            $search['category'] = $categoryText;
        }
        
        $alldata = $this->ssy_model->getAffiliation($limit, $offset, $search);

        $total_records = $this->ssy_model->getAffiliationCount($search);

        // Calculate total pages and current page
        $total_pages = $limit > 0 ? ceil($total_records / $limit) : 1;
        $current_page = $limit > 0 ? (floor($offset / $limit) + 1) : 1;

        if (!empty($alldata)) {
            foreach ($alldata as $key => $value) {
                
                if (!empty($value->image_url)) {
                    // Assuming image_url is a relative path, convert it to absolute URL
                    $alldata[$key]->image_url = base_url('images/offices/' . $value->image_url);
                } else {
                    // If no image URL, set a default or empty value
                    $alldata[$key]->image_url = '';
                }
            }
        }

        if (empty($alldata)) {
            echo json_encode([
                'status' => false,
                'message' => 'No data found',
                'total_records' => $total_records,
                'total_pages' => $total_pages,
                'current_page' => $current_page
            ]);
            return;
        }

        echo json_encode([
            'status' => true,
            'data' => $alldata,
            'total_records' => $total_records,
            'total_pages' => $total_pages,
            'current_page' => $current_page
        ]);
    }
	
	// Example: GET request
    public function getTotalAccountMembers() {
        		
		$data = $this->ssy_model->getTotalAccountMembers();

        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function getGallary($member_id) {
        		
		$data = $this->ssy_model->getGallary($member_id);

        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function verifyqr($card_number)
    {

        $data = $this->ssy_model->verifyqr($card_number);

        if (isset($data) && !empty($data)) {
            $data->image_url = base_url('images/members/' . $data->image_url);
        }   

        if (empty($data)) {
            echo json_encode(['status' => false, 'message' => 'QR code not found']);
            return;
        }
        echo json_encode(['status' => true, 'data' => $data]);
    }
	
	// Example: GET request
    public function getMemberByid($id) {
        	
		$data['memberInfo'] = $this->ssy_model->get_member_by_id($id);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function getAllcategory()
    {
        $category = $this->Category_model->getApiCategoryList();
        echo json_encode(['status' => true, 'data' => $category]);
    }

}