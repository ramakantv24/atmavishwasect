<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Gallery extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Gallery_model');
        $this->isLoggedIn();
    }

    function galleryListing()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {

            $pageUrl =  "gallery/list/";
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            $this->load->library('pagination');
            $count = $this->Gallery_model->listingCount($searchText);
            $returns = $this->paginationCompress($pageUrl, $count, 10, 3);
            $returns["segment"] = $returns["segment"] == null ? 1 : $returns["segment"];
            $segment = $returns["page"] * ($returns["segment"] - 1);
            $data['gallaryRecords'] = $this->Gallery_model->getPaged($searchText, $returns["page"], $segment);
            $counter = $returns["segment"] == null ? 1 : ($returns["segment"] - 1) * ($returns["page"]);
            $this->global['counter'] = $counter;

           
            $this->global['pageTitle'] = 'Gallary';
            $this->loadViews("gallery/list",$this->global, $data, NULL);
        }
    }

    function galleryView($id)
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $data['galleryInfo'] = $this->Gallery_model->getGalleryInfo($id);
            $data['galleryImages'] = $this->Gallery_model->getGalleryImages($data['galleryInfo']->name);
            
            $this->global['pageTitle'] = 'Gallary View';
            $this->loadViews("gallery/view", $this->global, $data, NULL);
        }
    }

    function addNew()
    {
        if ($this->isAdmin() == TRUE) {
            $this->loadThis();
        } else {
            $this->global['pageTitle'] = 'Add New Gallary';
            $this->loadViews("gallery/add", $this->global, NULL, NULL);
        }
    }

    function deleteGallery($id)
    {
        if ($this->isAdmin() == TRUE) {
            echo (json_encode(array('status' => 'access')));
        } else {
            $galleryInfo = $this->Gallery_model->getGalleryInfo($id);
            
            //unlink('./uploads/gallery/' . $galleryInfo->image);
            $galleryImages = $this->Gallery_model->getGalleryImages($galleryInfo->name);
            foreach ($galleryImages as $image) {
                unlink('./uploads/gallery/' . $image->image);
            }   
            if (isset($galleryInfo)) { 
                $this->Gallery_model->deleteGallery($galleryInfo->name);
                $this->session->set_flashdata('success', 'Gallery deleted successfully');
            } else {
                $this->session->set_flashdata('error', 'Gallery not found');
            }           
            redirect('gallery/list');
        }
    }

    function postGalleryRequest()
    {   

        $name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
        $event = ucwords(strtolower($this->security->xss_clean($this->input->post('event'))));

        $files = $_FILES;
        $count = count($_FILES['image']['name']);
        $uploaded_files = [];

        for ($i = 0; $i < $count; $i++) {
            $_FILES['image_single']['name']     = $files['image']['name'][$i];
            $_FILES['image_single']['type']     = $files['image']['type'][$i];
            $_FILES['image_single']['tmp_name'] = $files['image']['tmp_name'][$i];
            $_FILES['image_single']['error']    = $files['image']['error'][$i];
            $_FILES['image_single']['size']     = $files['image']['size'][$i];

            $config['upload_path']   = './uploads/gallery/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['max_size']      = 50048;
            $config['file_name']     = uniqid() . '_' . $_FILES['image_single']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image_single')) {
                $data = $this->upload->data();
                $uploaded_files[] = $data['file_name'];
            }
            // else handle error if needed
        }

        if (empty($uploaded_files)) {
            $this->session->set_flashdata('error', 'No have uploaded files');
            redirect('gallery/create');
        }else {
            foreach ($uploaded_files as $file) {
                $userInfo = array(
                    'name' => $name,
                    'event' => $event,
                    'image' => $file,
                    'create_date' => date('Y-m-d H:i:s')
                );
                $result = $this->Gallery_model->add($userInfo);
            }

            $this->session->set_flashdata('success', 'Image upload successfully');
            redirect('gallery/create');
        }

        
    }

    
}
