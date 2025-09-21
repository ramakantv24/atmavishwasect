<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Employee_model extends CI_Model
{
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
    function listingCount($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('tbl_ssy_members');
        if (!empty($searchText)) {
           $this->db->where('employee_code',$searchText);
        }
        $query = $this->db->get();
        return $query->num_rows();
    }
	function listingCountBranch($searchText = '',$branch_id)
    {
        $this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('branch_id',$branch_id);
        if (!empty($searchText)) {
           $this->db->where('employee_code',$searchText);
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
    function getPaged($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_employee');
        if (!empty($searchText)) {
           $this->db->where('employee_code',$searchText);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }
	
	function getPagedBranch($searchText = '', $page, $segment,$branch_id)
    {
        $this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('branch_id',$branch_id);
        if (!empty($searchText)) {
           $this->db->where('employee_code',$searchText);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }
	function getBranchInfo($userID)
    {
        $this->db->select('*');
        $this->db->from('branch');
        $this->db->where('user_id',$userID);
        $query = $this->db->get();
        $result = $query->row();
        return $result;
    }
	function get_branch_list()
    {
        $this->db->select('*');
        $this->db->from('branch');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }
	function checkEmpDuplicateRecords($emp_code){
		$this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('employee_code',$emp_code);
        $query = $this->db->get();
        $result = $query->row();
        return $result;
	}
	function add_employe_to_user_table($userData)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_users', $userData);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }
    function add($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_employee', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }
    function getEmployeeInfo($employee_code)
    {
        $this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('employee_code', $employee_code);
        $this->db->where('is_active', 1);
        $query = $this->db->get();
        return $query->row();
    }
    
    function deleteRecord($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('tbl_employee');
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
	function getEmployeeInfoByID($empID)
    {
        $this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('id', $empID);
        $query = $this->db->get();
        return $query->row();
    }
	function deleteUsersRecord($user_id)
    {
        $this->db->where('userId', $user_id);
        $this->db->delete('tbl_users');
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
	
    function edit($userInfo, $userId)
    {
        $this->db->where('id', $userId);
        $this->db->update('tbl_employee', $userInfo);
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
    function getSingleRecord($userId)
    {
        $this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('id', $userId);
        $query = $this->db->get();
        return $query->row();
    }
	function get_employee_list(){
	
		$this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('user_id', NULL);
        $this->db->where('branch_id', NULL);
        $query = $this->db->get();
        return $query->result();
	}
}