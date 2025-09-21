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
class Phc extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ssy_model');
        $this->load->library('pdf');
        $this->isLoggedIn();
    }

    function ssyListing()
    {
        
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {


            $pageUrl =  "phc/list/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $citySearchText = $this->security->xss_clean($this->input->post('citySearchText'));
            $data['searchText'] = $searchText;
            $data['citySearchText'] = $citySearchText;


            $query = "date_of_expiry >= '" . date('Y/m/d') . "'";
            if (empty($citySearchText) && empty($searchText)) {
                $query = $query;
            } else {
                if (!empty($citySearchText)) {
                    $query = $query . " and city like '%" . $citySearchText . "%'";
                }
                if (!empty($searchText)) {
                    $query = $query . " and card_number like '%" . $searchText . "%'";
                }
            }

            // $query = empty($searchText) ? $query : $query." and card_number like '%".$searchText."%'";          


            $this->load->library('pagination');
            $count = $this->ssy_model->listingCount($query);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['userRecords'] = $this->ssy_model->getPaged($query, $returns["page"], $segment);
            $this->global['pageTitle'] = 'Phc Listing';
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);

            $this->global['counter'] = $counter;
            $this->loadViews("phc/list", $this->global, $data, NULL);
        }
    }

    function addNew()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
			$data['empRecords'] = $this->ssy_model->getEmplyee();
            $this->global['pageTitle'] = 'Add New Yojna Member';
            $this->loadViews("phc/add", $this->global, $data, NULL);
        }
    }

    function postPhcRequest()
    {
        $this->global['pageTitle'] = 'Add New Yojna Member';
        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $taluka = strtolower($this->security->xss_clean($this->input->post('taluka')));
        $employee_code = strtolower($this->security->xss_clean($this->input->post('employee_code')));
        $operator_code = strtolower($this->security->xss_clean($this->input->post('operator_code')));


        $phone = $this->input->post('phone');
        $adhaar_number = $this->input->post('adhaar_number');
        $family_detail = $this->input->post('family_detail');


        $age = $this->input->post('age');
        $gender = $this->input->post('gender');
        $family_members = $this->input->post('family_members');

        $d = new DateTime($this->input->post('date_of_expiry'));
        $formatted_date = $d->format('Y-m-d'); // 2003-10-16
        $date_of_expiry = $formatted_date;

        $address = $this->input->post('address');
        $description = $this->input->post('description');
        $city = $this->input->post('city');

        $ration_card_no = $this->input->post('ration_card_no');
        $village = $this->input->post('village');
        $landmark = $this->input->post('landmark');
        $payment_status = $this->input->post('payment_status');
        $delevery_date = $this->input->post('delevery_date');

        $card_number = strtolower($this->security->xss_clean($this->input->post('card_number')));

        $query = "mobile = '" . $phone . "'";
        $isExistMobile = $this->ssy_model->getMemberInfo($query);


        if (empty($isExistMobile)) {
            
        } else {
           // $this->session->set_flashdata('error', 'Already registered with this mobile.');
        }

        $query = "adhaar_number = '" . $adhaar_number . "'";
        $isExistAdhaar = $this->ssy_model->getMemberInfo($query);
        if (!empty($isExistAdhaar)) {
            $this->session->set_flashdata('error', 'Already registered with this adhaar number.');
        } else {
            $member_photo = "";

            if ($_FILES['image_url']['name'] != "") {
                $temp = explode(".", $_FILES["image_url"]["name"]);
                $member_photo = uniqid() . '.' . end($temp);
                move_uploaded_file($_FILES["image_url"]["tmp_name"], "images/members/" . $member_photo);
            }


            $userInfo = array(
                'name' => $name,
                'card_number' => "",
                'employee_code' => $employee_code,
                'operator_code' => $operator_code,
                'age' => $age,
                'mobile' => $phone,
                'adhaar_number' => $adhaar_number,
                'gender' => $gender,
                'image_url' => $member_photo,
                'family_members' => $family_members,
                'family_detail' => $family_detail,
                'date_of_expiry' => $date_of_expiry,
                'address' => $address,
                'description' => $description,
                'city' => $city,
                //'ration_card_no' => $ration_card_no,
                'village' => $village,
                'landmark' => $landmark,
                'payment_status' => $payment_status,
                'delevery_date' => $delevery_date,
                'create_date' => date('Y-m-d H:i:s'),
                'modified_date' => date('Y-m-d H:i:s')
            );
            $result = $this->ssy_model->add($userInfo);
            if ($result > 0) {
                // $cardNumber = (100000 + $result);

                $arr = array(
                    'card_number' => "phc-" . $taluka . "-" . $card_number,
                    'barcode_image' =>  $this->set_qrcode("phc-" . $taluka . "-" . $card_number)
                );
                $this->ssy_model->edit($arr, $result);
                $this->session->set_flashdata('success', 'Yojna Member created successfully');
                redirect('phc/create');
            } else {
                $this->session->set_flashdata('error', 'Yojna Member creation failed');
            }
        }

        $this->loadViews("phc/add", $this->global, NULL, NULL);
    }

    function edit($param  = NULL)
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            if ($param == null) {
                $this->pageNotFound();
            }

            $userInfo = $this->ssy_model->getSingleRecord($param);
            $str = preg_replace('/((?:[^-]*-){2})?(?:.*)$/', '$1', $userInfo->card_number);
            $userInfo->taluka = $userInfo->card_number;
            $userInfo->card_number = str_replace($str, "", $userInfo->card_number);
             
            $data['userInfo'] = $userInfo;
            $this->global['pageTitle'] = 'Edit Yojna Member';
			
			$data['empRecords'] = $this->ssy_model->getEmplyee();
			
            $this->loadViews("phc/edit", $this->global, $data, NULL);
        }
    }

    function editHospitalRequest()
    {
        $id = ucwords(strtolower($this->security->xss_clean($this->input->post('id'))));

        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $taluka = strtolower($this->security->xss_clean($this->input->post('taluka')));
        $card_number = strtolower($this->security->xss_clean($this->input->post('card_number')));
        $age = $this->input->post('age');
        $gender = $this->input->post('gender');
        $family_members = $this->input->post('family_members');
        $family_detail = $this->input->post('family_detail');

        $d = new DateTime($this->input->post('date_of_expiry'));
        $formatted_date = $d->format('Y-m-d'); // 2003-10-16

        $date_of_expiry = $formatted_date;
        $phone = $this->input->post('phone');
        $adhaar_number = $this->input->post('adhaar_number');
        $address = $this->input->post('address');
        $description = $this->input->post('description');
        $city = $this->input->post('city');

        $ration_card_no = $this->input->post('ration_card_no');
        $village = $this->input->post('village');
        $landmark = $this->input->post('landmark');
        $payment_status = $this->input->post('payment_status');
        $delevery_date = $this->input->post('delevery_date');

        $employee_code = strtolower($this->security->xss_clean($this->input->post('employee_code')));
        $operator_code = strtolower($this->security->xss_clean($this->input->post('operator_code')));

        //$existMember = $this->ssy_model->getMemberInfo($card_number);
        $member_photo = "";

        if ($_FILES['image_url']['name'] != "") {
            $temp = explode(".", $_FILES["image_url"]["name"]);
            $member_photo = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["image_url"]["tmp_name"], "images/members/" . $member_photo);
        }

        $userInfo = array(
            'name' => $name,
            'card_number' => "phc-" . $taluka . "-" . $card_number,
            'employee_code' => $employee_code,
            'operator_code' => $operator_code,
            'age' => $age,
            'mobile' => $phone,
            'family_detail' => $family_detail,
            'adhaar_number' => $adhaar_number,
            'gender' => $gender,
            'family_members' => $family_members,
            'date_of_expiry' => $date_of_expiry,
            'address' => $address,
            'description' => $description,
            'city' => $city,
            //'ration_card_no' => $ration_card_no,
            'village' => $village,
            'landmark' => $landmark,
            'payment_status' => $payment_status,
            'delevery_date' => $delevery_date,
            'modified_date' => date('Y-m-d H:i:s')
        );

        if (!empty($member_photo)) {
            $userInfo["image_url"] = $member_photo;
        }

        $result = $this->ssy_model->edit($userInfo, $id);
        if ($result > 0) {
            // $cardNumber = (100000 + $id);
            // $arr = array(
            //     'card_number' => "phc-" . $taluka . "-" . $cardNumber
            // );
            // $this->ssy_model->edit($arr, $result);
            $this->session->set_flashdata('success', 'Yojna Member updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Yojna Member updation failed');
        }
        redirect('phc/edit/' . $id);
    }

    function pageNotFound()
    {
        $this->global['pageTitle'] = 'Atmavishwas : 404 - Page Not Found';

        $this->loadViews("404", $this->global, NULL, NULL);
    }

    function deletePhc()
    {
        if ($this->isAdmin() == TRUE) {
            echo (json_encode(array('status' => 'access')));
        } else {
            $userId = $this->input->post('recordId');
            $result = $this->ssy_model->deleteRecord($userId);
            if ($result > 0) {
                echo (json_encode(
                    array('status' => TRUE)
                ));
            } else {
                echo (json_encode(array('status' => FALSE)));
            }
        }
    }

    function renewMember()
    {
        $member_id = $this->security->xss_clean($this->input->post('member_id'));
        $user = $this->ssy_model->getSingleRecord($member_id);
        $result = (json_encode(array('status' => FALSE)));
        if (!empty($user)) {
            $d = new DateTime($this->input->post('renewDate'));
            $formatted_date = $d->format('Y-m-d'); // 2003-10-16
            $renewDate = $formatted_date;
            $lastExpireDate =  $user->date_of_expiry;
            $user->date_of_expiry =  $renewDate;

            $result = $this->ssy_model->edit($user, $member_id);
            if ($result > 0) {
                $userInfo = array(
                    'member_id' => $member_id,
                    'last_expire_date' => $lastExpireDate,
                    'new_expire_date' => $renewDate,
                );
                $result = $this->ssy_model->addRenewRecord($userInfo, $member_id);
                $result = (json_encode(
                    array('status' => TRUE)
                ));
            }
        }
        echo $result;
    }

    function set_qrcode($code)
    {
        $this->load->library('ciqrcode');
        $config['size']            = '2048'; //interger, the default is 1024
        $this->ciqrcode->initialize($config);
        $text = $code;
        $code = time() . $code;
        QRcode::png($text, "images/barcode/{$code}.png");
        //$store_image = imagepng($file, "../barcode/{$code}.png");
        return $code . '.png';
    }

    //Generate PDF
    function view_pdf()
    {
        error_reporting(0);
        if ($this->uri->segment(3)) {
            $member_id = $this->uri->segment(3);
			
            $html_content = $this->ssy_model->get_member_by_id($member_id);
			
			if(!empty($html_content[0]->employee_code)){
				
				$empInfo = $this->ssy_model->get_employe_detail_by_id($html_content[0]->employee_code);
				
               if(!empty($empInfo->branch_address)){
				   $html_content[0]->branch_address = $empInfo->branch_address;
			   }else{
				   $html_content[0]->branch_address = '';
			   }
			   
			   if(!empty($empInfo->branch_mobile)){
				   $html_content[0]->branch_mobile = $empInfo->branch_mobile;
			   }else{
				   $html_content[0]->branch_mobile = '';
			   }
			}
			
            $data = [];
            $data['member'] = json_decode(json_encode($html_content[0]), true);
            $family = json_decode(json_encode(json_decode($data['member']['family_detail'])), true);
          	 $data['family'] = array();
          	foreach($family as $list){
              $carttext = $list['relation'];
              if (str_contains($carttext, 'CARD HOLDER')) { 
                continue;
              }
              $data['family'][] = array(
              	'family_name' 	=> $list['family_name'],
                'sex' 			=> $list['sex'],
                'age' 			=> $list['age'],
                'relation' 		=> $list['relation'],
                'adhaar' 		=> $list['adhaar'],
              );
            }
           
          
            $this->load->library('pdf');
            $html = $this->load->view('phc/cardview', $data, true);
          	//echo $html;exit;
            $this->pdf->createPDF($html, 'card-'. $member_id, false);
        }
    }

    function viewAccountingMember()
    {
        $card_number = $this->input->get('card_number', TRUE);
        $query = "card_number like '%" . $card_number . "%'";
        $userInfo = $this->ssy_model->getMemberInfo($query);
        $data['gallery'] = $this->ssy_model->getGallaryImages($userInfo->id);
        $data['userInfo'] = $userInfo;
        $data['cardNumber'] = $card_number;

        $pageUrl =  "phc/list/";
        $this->load->library('pagination');
        $query = "member_id = '" . $userInfo->id . "'";
        $count = $this->ssy_model->listingCountAccounting($query);
        $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
        $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
        $segment = $returns["page"] * ($returns["segment"] - 1);
        $data['userRecords'] = $this->ssy_model->getPagedAccounting($query, $returns["page"], $segment);
        
        $this->global['pageTitle'] = 'Accounting for - '.$card_number;
        $this->loadViews("phc/accounting", $this->global, $data, NULL);
    }

    function saveAccounting()
    {
        $name = $this->security->xss_clean($this->input->post('name', TRUE));
        $card_number = $this->input->post('card_number', TRUE);
        $member_id = $this->input->post('member_id', TRUE);
        $cheque_no = $this->input->post('cheque_no', TRUE);
        $cheque_date = $this->input->post('chequeDate', TRUE);
        $chequeIssueDate = $this->input->post('chequeIssueDate', TRUE);
        $amount = $this->input->post('amount', TRUE);
        $sub_category = $this->input->post('sub_category', TRUE);
        $cheque_image_url = "";
        if ($_FILES['cheque_image']['name'] != "") {
            $temp = explode(".", $_FILES["cheque_image"]["name"]);
            $cheque_image_url = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["cheque_image"]["tmp_name"], "images/cheques/" . $cheque_image_url);
        }
        $arr = array(
            'member_id' => $member_id,
            'name' => $name,
            'card_number' => $card_number,
            'cheque_no' => $cheque_no,
            'check_date' => $cheque_date,
            'issue_date' => $chequeIssueDate,
            'amount' => $amount,
            'sub_category' => $sub_category,
            'cheque_image_url' => $cheque_image_url,
        );
        $isSaved = $this->ssy_model->saveAccounting($arr);
        $result =  (json_encode(
            array('status' =>  false)
        ));
        if ($isSaved > 0) {
            $result = (json_encode(
                array('status' =>  true)
            ));
        }
        echo $result;
    }

     function updateAccounting()
    {
        $account_id = $this->input->post('id', TRUE);
        $name = $this->security->xss_clean($this->input->post('name', TRUE));
        #$card_number = $this->input->post('card_number', TRUE);
        #$member_id = $this->input->post('member_id', TRUE);
        $cheque_no = $this->input->post('cheque_no', TRUE);
        $cheque_date = $this->input->post('chequeDate', TRUE);
        $chequeIssueDate = $this->input->post('chequeIssueDate', TRUE);
        $amount = $this->input->post('amount', TRUE);
        $sub_category = $this->input->post('sub_category', TRUE);
        $cheque_image_url = "";
        if ($_FILES['cheque_image']['name'] != "") {
            $temp = explode(".", $_FILES["cheque_image"]["name"]);
            $cheque_image_url = uniqid() . '.' . end($temp);
            move_uploaded_file($_FILES["cheque_image"]["tmp_name"], "images/cheques/" . $cheque_image_url);
        }
        $arr = array(
            #'member_id' => $member_id,
            #'card_number' => $card_number,
            'card_number' => $card_number,
            'name' => $name,
            'cheque_no' => $cheque_no,
            'check_date' => $cheque_date,
            'issue_date' => $chequeIssueDate,
            'amount' => $amount,
            'sub_category' => $sub_category,
            //'cheque_image_url' => $cheque_image_url,
        );

        if (!empty($cheque_image_url)) {
            $arr['cheque_image_url'] = $cheque_image_url;
        }

        $isSaved = $this->ssy_model->updateAccounting($arr, $account_id);
        $result =  (json_encode(
            array('status' =>  false)
        ));
        if ($isSaved > 0) {
            $result = (json_encode(
                array('status' =>  true)
            ));
        }
        echo $result;
    }

    function deleteAccounting($id)
    {
        if ($this->isAdmin() == TRUE) {
            echo (json_encode(array('status' => 'access')));
        } else {
            $accountId = $id;
            $result = $this->ssy_model->deleteAccounting($accountId);
            if ($result) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false]);
            }
            exit;
        }
    }

    function accounting_export_excel($id)
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
          
          $filename = 'Account-' . date('Ymdhis') . '.csv';
          header("Content-Description: File Transfer");
          header("Content-Disposition: attachment; filename=$filename");
          header("Content-Type: application/csv; ");       

		 
          $usersData = $this->ssy_model->exportAccoutCSVDATA($id);
          // file creation 
          $file = fopen('php://output', 'w');

          #$header = array('Profile Image', 'Name','Card Number', 'Gender', 'Family Members', 'Mobile', 'Landmark', 'Village/Colony', 'Taluka', 'District', 'Emp Code', 'Age','Expiry Date');

          $header = array('CHEQUE ISSUED NAME','CARD NO.', 'CHEQUE NO', 'CHEQUE DATE', 'AMOUNT', 'ISSUE DATE', 'ADDRESS', 'SUB CATEGORY(SELECTED)');

          fputcsv($file, $header);
          $dataArr = array();
          foreach ($usersData as $line) {    
			$memberInfo  = $this->ssy_model->get_member_by_id($line->member_id);
            if (!empty($memberInfo[0]->address)) {
                $address = $memberInfo[0]->address;
            }else {
                $address = '';
            }
			  
              $dataArr[]= array($line->name,$line->card_number,$line->cheque_no,$line->check_date,$line->amount,$line->issue_date,$address,$line->sub_category);
          } 
          
          foreach ($dataArr as $line) {              
              fputcsv($file, $line);
          } 
          fclose($file);
          exit;          
        }
        
    }

    function saveGallary()
    {
        $card_number = $this->input->post('card_number', TRUE);
        $member_id = $this->input->post('member_id', TRUE);
       
        $gallary_image_url = array();
        if ($_FILES['gallary_image1']['name'] != "") {
            $temp = explode(".", $_FILES["gallary_image1"]["name"]);
            $image_url1 = uniqid() . '.' . end($temp);
			$gallary_image_url[] = $image_url1;
            move_uploaded_file($_FILES["gallary_image1"]["tmp_name"], "images/gallery/" . $image_url1);
        }
		if ($_FILES['gallary_image2']['name'] != "") {
            $temp = explode(".", $_FILES["gallary_image2"]["name"]);
            $image_url2 = uniqid() . '.' . end($temp);
			$gallary_image_url[] = $image_url2;
            move_uploaded_file($_FILES["gallary_image2"]["tmp_name"], "images/gallery/" . $image_url2);
        }
		if ($_FILES['gallary_image3']['name'] != "") {
            $temp = explode(".", $_FILES["gallary_image3"]["name"]);
            $image_url3 = uniqid() . '.' . end($temp);
			$gallary_image_url[] = $image_url3;
            move_uploaded_file($_FILES["gallary_image3"]["tmp_name"], "images/gallery/" . $image_url3);
        }
		if ($_FILES['gallary_image4']['name'] != "") {
            $temp = explode(".", $_FILES["gallary_image4"]["name"]);
            $image_url4 = uniqid() . '.' . end($temp);
			$gallary_image_url[] = $image_url4;
            move_uploaded_file($_FILES["gallary_image4"]["tmp_name"], "images/gallery/" . $image_url4);
        }
		if ($_FILES['gallary_image5']['name'] != "") {
            $temp = explode(".", $_FILES["gallary_image5"]["name"]);
            $image_url5 = uniqid() . '.' . end($temp);
			$gallary_image_url[] = $image_url5;
            move_uploaded_file($_FILES["gallary_image5"]["tmp_name"], "images/gallery/" . $image_url5);
        }
        
		$arr = array(
            'member_id' => $member_id,
            'card_number' => $card_number,            
            'images' => json_encode($gallary_image_url),
        );
		
        $isSaved = $this->ssy_model->saveGallary($arr);
        $result =  (json_encode(
            array('status' =>  false)
        ));
        if ($isSaved > 0) {
            $result = (json_encode(
                array('status' =>  true)
            ));
        }
        echo $result;
    }

    public function delete_gallery_image($gallery_id, $image_name)
    {
        // Load model if not autoloaded
        $this->load->model('Ssy_model');

        // Delete image file from server
        $image_path = FCPATH . 'images/gallery/' . $image_name;
        if (file_exists($image_path)) {
            unlink($image_path);
        }

        // Remove image from DB
        $result = $this->Ssy_model->deleteGalleryImage($gallery_id, $image_name);

        // Return JSON response for AJAX
        echo json_encode(['status' => $result]);
        exit;
    }


}
