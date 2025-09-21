<?php if (!defined('BASEPATH')) exit('No direct script access allowed');


class Gallery_model extends CI_Model
{
   
    function listingCount($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('tbl_gallary');
        if (!empty($searchText)) {
            // $likeCriteria = "(blood_group = '" . $searchText . "')";
            $this->db->where($searchText);
        }
        $this->db->group_by('name');
        $query = $this->db->get();
        return $query->num_rows();
    }

    function getPaged($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_gallary');
        if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        #using group by name to avoid duplicate entries
        $this->db->group_by('name');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getGalleryInfo($id)
    {
        $this->db->select('*');
        $this->db->from('tbl_gallary');
        $this->db->where('id', $id);
        $query = $this->db->get();
        $result = $query->row();
        return $result;
    }

    function getGalleryImages($name)
    {
        $this->db->select('*');
        $this->db->from('tbl_gallary');
        $this->db->where('name', $name);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function deleteGallery($name)
    {
        # Delete gallery images
        $this->db->where('name', $name);
        $this->db->delete('tbl_gallary');
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } 
    }
     

    function getImagesByCategory($category)
    {
        $this->db->select('*');
        $this->db->from('tbl_gallary');
        $this->db->where('event', $category);        
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }


    function add($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_gallary', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }


}
