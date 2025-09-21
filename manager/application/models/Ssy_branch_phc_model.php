<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Ssy_branch_phc_model extends CI_Model {
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
	function listingCount($searchText='',$branch_id){
	
		$this->db->select('tbl_ssy_members.*');
        $this->db->from('tbl_ssy_members');
        $this->db->join('tbl_employee','tbl_employee.employee_code=tbl_ssy_members.employee_code','left');
        $this->db->where('tbl_employee.branch_id',$branch_id);
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
        $query = $this->db->get();
        return $query->num_rows();
	}
	function getPaged($searchText='',$page,$segment,$branch_id)
    {   
		$this->db->select('tbl_ssy_members.*');
        $this->db->from('tbl_ssy_members');
		$this->db->join('tbl_employee','tbl_employee.employee_code=tbl_ssy_members.employee_code','left');
		$this->db->where('tbl_employee.branch_id',$branch_id);
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
		$this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query  = $this->db->get();
        #echo $this->db->last_query();exit;
        return $query->result();
    }
    function getMembersList($searchText = '', $page, $segment)
    {
        $this->db->select('*');
        $this->db->from('tbl_ssy_members');
        if (!empty($searchText)) {
            // $likeCriteria = "(blood_group = '" . $searchText . "')";
            // $this->db->where($likeCriteria);
        }
        $this->db->order_by('id', 'DESC');
        // $this->db->limit($page, $segment);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getAll($searchText='')
    {
		$this->db->select('*');
        $this->db->from('tbl_ssy_members');
		if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        //$this->db->limit(10,1);
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }

    function getReport($query = '', $page, $segment)
    {
        $this->db->limit($page, $segment);
        $query = $this->db->query($query);
        $result = $query->result_array();
        return $result;
    }
    function getReportCountQuery($query = '')
    {
        $query = $this->db->query($query);
        $result = $query->result_array();
        return count($result);
    }
    function add($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_ssy_members', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }
    function getMemberInfo($card_number)
    {
        $this->db->select('*');
        $this->db->from('tbl_ssy_members');
        // $this->db->where('card_number', $card_number);
        $this->db->where($card_number);
        $query = $this->db->get();
        return $query->row();
    }
    function deleteRecord($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('tbl_ssy_members');
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
    function edit($userInfo, $userId)
    {
        $this->db->where('id', $userId);
        $this->db->update('tbl_ssy_members', $userInfo);
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
    function getSingleRecord($userId)
    {
        $this->db->select('*');
        $this->db->from('tbl_ssy_members');
        $this->db->where('id', $userId);
        $query = $this->db->get();
        return $query->row();
    }
    function get_member_by_id($memberid){
        
       $this->db->where('id', $memberid);
        $data = $this->db->get('tbl_ssy_members');
       return $data->result();
    }
	
	function get_employe_detail_by_id($emp_code){
        
		$this->db->select('tbl_employee.*,branch.address as branch_address,branch.mobile as branch_mobile');
		$this->db->join('branch','branch.id=tbl_employee.branch_id');
        $this->db->from('tbl_employee');
        $this->db->where('tbl_employee.employee_code',$emp_code);
        $query = $this->db->get();
        return $query->row();
    }
	
    function addRenewRecord($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_renew_ssy_member', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }

    function saveAccounting($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_accounting', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }

    function listingCountAccounting($searchText=''){
		
		$this->db->select('*');
        $this->db->from('tbl_accounting');
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
        $query = $this->db->get();
        return $query->num_rows();
    }
    
    function getPagedAccounting($searchText='',$page,$segment)
    {
		$this->db->select('*');
        $this->db->from('tbl_accounting');
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
		$this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query  = $this->db->get();
        return $query->result();
    }
	
	function add_branch($data)
    {
        $this->db->trans_start();
        $this->db->insert('branch', $data);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }
	function getBranch()
    {
		$this->db->select('*');
        $this->db->from('branch');
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }
	function edit_branch_info($branch_id)
    {  
        $this->db->select('*');
        $this->db->from('branch');
        $this->db->where('id',$branch_id);
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->row();
    }
	
	function update_branch($branchInfo, $branch_id)
    {
        $this->db->where('id', $branch_id);
        $this->db->update('branch', $branchInfo);
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
	function delete_branch($branch_id)
    {
        $this->db->where('id', $branch_id);
        $this->db->delete('branch');
        return TRUE;
    }
	function getEmplyee($branch_id)
    {
		$this->db->select('*');
        $this->db->from('tbl_employee');
        $this->db->where('branch_id',$branch_id);
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }
	function getOperatorList($branch_id)
    {
		$this->db->select('*');
        $this->db->from('tbl_operator');
        $this->db->where('branch_id',$branch_id);
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }
	function getEmplyeeInfo($empUserID)
    {
		$this->db->select('*');
        $this->db->from('tbl_operator');
		$this->db->where('user_id', $empUserID);
        $query  = $this->db->get();
        return $query->row();
    }
	function getBranchInfo($empUserID)
    {
		$this->db->select('*');
        $this->db->from('branch');
		$this->db->where('user_id', $empUserID);
        $query  = $this->db->get();
        return $query->row();
    }
}