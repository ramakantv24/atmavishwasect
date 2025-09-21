<?php if (!defined('BASEPATH')) exit('No direct script access allowed');


class Category_model extends CI_Model
{
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
    function listingCount($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('tbl_category');
        if (!empty($searchText)) {
            // $likeCriteria = "(blood_group = '" . $searchText . "')";
            $this->db->where($searchText);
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
    function getCategoryList($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_category');
        if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        $this->db->order_by('id', 'DESC');
        // $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getApiCategoryList()
    {
        $this->db->select('*');
        $this->db->from('tbl_category');        
        $this->db->order_by('id', 'DESC');
        // $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getPaged($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_category');
        if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getReport($query = '', $page, $segment)
    {
        //$this->db->query($query);
        $this->db->limit($page, $segment);
        $query = $this->db->query($query);
        $result = $query->result_array();
        return $result;
    }

    function add($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_category', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }


    function deleteRecord($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('tbl_category');
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    function edit($userInfo, $userId)
    {
        $this->db->where('id', $userId);
        $this->db->update('tbl_category', $userInfo);

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    function getSingleRecord($userId)
    {
        $this->db->select('*');
        $this->db->from('tbl_category');
        $this->db->where('id', $userId);
        $query = $this->db->get();
        return $query->row();
    }

    function getCategoryBySlug($slug)
    {
        $this->db->select('*');
        $this->db->from('tbl_category');
        $this->db->where('slug', $slug);
        $query = $this->db->get();
        return $query->row();
    }
}
