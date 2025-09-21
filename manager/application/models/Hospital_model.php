<?php if (!defined('BASEPATH')) exit('No direct script access allowed');


class Hospital_model extends CI_Model
{
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
    function listingCount($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('tbl_hospitals');
        if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        $query = $this->db->get();
        return $query->num_rows();
    }

    function getPaged($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_hospitals');
        if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @param number $page : This is pagination offset
     * @param number $segment : This is pagination limit
     * @return array $result : This is result
     */
    function getList($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_hospitals');
        if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        $this->db->order_by('id', 'DESC');
        // $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function add($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_hospitals', $userInfo);        
        $insert_id = $this->db->insert_id();        
        $this->db->trans_complete();        
        return $insert_id;
    }

    function deleteRecord($id)
    {
        $this->db->where('id', $id);
        $this->db-> delete('tbl_hospitals');   
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE; 
    }

    function getSingleRecord($userId)
    {
        $this->db->select('*');
        $this->db->from('tbl_hospitals');
        $this->db->where('id', $userId);
        $query = $this->db->get();        
        return $query->row();
    }

    function edit($userInfo, $userId)
    {
        $this->db->where('id', $userId);
        $this->db->update('tbl_hospitals', $userInfo);
        
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
}
