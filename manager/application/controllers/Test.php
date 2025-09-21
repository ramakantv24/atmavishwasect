<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Test extends BaseController
{
    public function index()
    {
        //I'm just using rand() function for data example
        $temp = rand(10000, 99999);
        $this->set_qrcode($temp);
    }

    // private function set_barcode($code)
    // {
    // //load library
    // $this->load->library('zend');
    // //load in folder Zend
    // $this->zend->load('Zend/Barcode');
    // //generate barcode
    // Zend_Barcode::render('code128', 'image', array('text'=>$code), array());
    // }

    function set_qrcode($code)
    {
        $this->load->library('ciqrcode');
        $text = $code;
        $code = time() . $code;
        
        QRcode::png($text,"images/barcode/{$code}.png");
        //$store_image = imagepng($file, "../barcode/{$code}.png");
        return $code . '.png';
    }

    function set_barcode($code)
    {
        $this->load->library('zend');
        $this->zend->load('Zend/Barcode');
        $file = Zend_Barcode::draw('code128', 'image', array('text' => $code), array());
        $code = time() . $code;
        $store_image = imagepng($file,"barcode/{$code}.png");
        //$store_image = imagepng($file, "../barcode/{$code}.png");
        return $code . '.png';
    }
}
