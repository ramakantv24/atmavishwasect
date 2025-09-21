<?php if (!defined('BASEPATH')) exit('No direct script access allowed');


class Donor_model extends CI_Model
{
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
    function listingCount($searchText = '', $location = '')
    {
        $this->db->select('*');
        $this->db->from('tbl_donors');
        if (!empty($searchText)) {
            $likeCriteria = "(blood_group = '" . $searchText . "') && (address like '%" . $location . "%')";            
            $this->db->where($likeCriteria);
        }
        $query = $this->db->get();
        return $query->num_rows();
    }


    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @param number $page : This is pagination offset
     * @param number $segment : This is pagination limit
     * @return array $result : This is result
     */
    function getDonorList($searchText = '',$location = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_donors');
        if (!empty($searchText)) {
            $likeCriteria = "(blood_group = '" . $searchText . "') && (address like '%" . $location . "%')";
            $this->db->where($likeCriteria);
        }
        $this->db->order_by('id', 'DESC');
        // $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getPaged($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_donors');
        if (!empty($searchText)) {
            $likeCriteria = "(blood_group = '" . $searchText . "')";
            $this->db->where($likeCriteria);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function add($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_donors', $userInfo);        
        $insert_id = $this->db->insert_id();        
        $this->db->trans_complete();        
        return $insert_id;
    }

    function deleteRecord($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('tbl_donors');
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    function edit($userInfo, $userId)
    {
        $this->db->where('id', $userId);
        $this->db->update('tbl_donors', $userInfo);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    function getSingleRecord($userId)
    {
        $this->db->select('*');
        $this->db->from('tbl_donors');
        $this->db->where('id', $userId);
        $query = $this->db->get();
        return $query->row();
    }
}
