<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Class : User_model (User Model)
 * User model class to get to handle user related data 
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Setting_model extends CI_Model
{
    /**
     * This function used to get user information by id
     * @param number $userId : This is user id
     * @return array $result : This is user information
     */
    function getSettingByMetaKey($meta_key)
    {
        $this->db->select('id, meta_key, meta_value');
        $this->db->from('tbl_settings');        
        $this->db->where('meta_key', $meta_key);
        $query = $this->db->get();        
        return $query->row();
    } 
}

  