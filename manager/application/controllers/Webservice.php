<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Webservice extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('customlib', 'enc_lib'));
        $this->load->model('donor_model');
        $this->load->model('ssy_model');
        $this->load->model('employee_model');
        $this->load->model('hospital_model');
        $this->load->model('category_model');
    }

    public function getDonors()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            echo json_encode(array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $params   = json_decode(file_get_contents('php://input'), true);
            $searchText = $params['query'];
            $location = empty($params['location'] )? "" : $params['location'] ;

            $count = $this->donor_model->listingCount($searchText, $location);
            $records = $this->donor_model->getDonorList($searchText,$location, 1, 10);
            echo (json_encode(array('status' => true, 'data' => $records, 'message' => 'Total ' . $count . ' records Found.')));
        }
        exit();
    }

    public function getHospitals()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            echo json_encode(array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $params   = json_decode(file_get_contents('php://input'), true);
            $searchText = empty($params['query']) ? "" : $params['query'];
            $count = $this->hospital_model->listingCount($searchText);
            $records = $this->hospital_model->getList($searchText, 1, 10);
            echo (json_encode(array('status' => true, 'data' => $records, 'message' => 'Total ' . $count . ' records Found.')));
        }
        exit();
    }

    public function addDonor()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            echo json_encode(array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $params   = json_decode(file_get_contents('php://input'), true);
            $postArray = array(
                'donor_name' => $params['donor_name'],
                'phone_number' => $params['phone_number'],
                'blood_group' => $params['blood_group'],
				'age' => $params['age'],
				'weight' => $params['weight'],
                'address' => $params['address'],
                'create_date' => date('Y-m-d H:i:s'),
                'modified_date' => date('Y-m-d H:i:s')
            );
            $response = $this->donor_model->add($postArray);
            if ($response > 0) {
                $postArray['id'] = $response;
                echo json_encode(
                    array(
                        'status' => true,
                        'data' => $postArray,
                        'message' => 'record inserted successfully.'
                    )
                );
            }
        }
        exit();
    }

    public function getSingleMember()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            echo json_encode(array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $params   = json_decode(file_get_contents('php://input'), true);
            $searchText = $params['query'];
            $records = $this->ssy_model->getMemberInfo($searchText);
            echo (json_encode(array('status' => true, 'data' => $records, 'message' => 'Total 1 records Found. '.$searchText.'')));
        }
        exit();
    }

    public function getSingleEmployee()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'POST') {
            echo json_encode(array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $params   = json_decode(file_get_contents('php://input'), true);
            $searchText = $params['query'];
            $records = $this->employee_model->getEmployeeInfo($searchText);
            echo (json_encode(array('status' => true, 'data' => $records, 'message' => 'Total 1 records Found. '.$searchText.'')));
        }
        exit();
    }

    public function getCategories()
    {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method != 'GET') {
            echo json_encode(array('status' => 400, 'message' => 'Bad request.'));
        } else {
            $records = $this->category_model->getCategoryList("",0,0);
            echo (json_encode(array('status' => true, 'data' => $records, 'message' => ' records Found. ')));
        }
        exit();
    }
}
