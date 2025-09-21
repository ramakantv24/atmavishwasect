<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Branch_model extends CI_Model
{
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
		$this->db->select('branch.*,tbl_users.email as branch_email,tbl_users.name as branch_name,tbl_users.mobile as branch_mobile');
        $this->db->from('branch');
		$this->db->join('tbl_users','tbl_users.userId = branch.user_id');
		$this->db->order_by('branch.id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }
	function edit_branch_info($branch_id)
    {  
        /* $this->db->select('*');
        $this->db->from('branch');
        $this->db->where('id',$branch_id);
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get(); */
		
		$this->db->select('branch.*,tbl_users.email as branch_email,tbl_users.name as branch_name,tbl_users.mobile as branch_mobile');
        $this->db->from('branch');
		$this->db->join('tbl_users','tbl_users.userId = branch.user_id');
		$this->db->where('branch.id',$branch_id);
		$this->db->order_by('branch.id', 'DESC');
        $query  = $this->db->get();
        return $query->row();
    }
	
	function checkBranchDuplicate($email_id){
		
		$this->db->select('*');
        $this->db->from('tbl_user');
        $this->db->where('email',$email_id);
        $query  = $this->db->get();
        return $query->row();
	}
	
	function update_branch($branchInfo, $branch_id)
    {
        $this->db->where('id', $branch_id);
        $this->db->update('branch', $branchInfo);
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
	function updateUsersData($dataInfo, $user_id)
    {
        $this->db->where('userId',$user_id);
        $this->db->update('tbl_users',$dataInfo);
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
	function delete_branch($branch_id)
    {
        $this->db->where('id', $branch_id);
        $this->db->delete('branch');
        return TRUE;
    }
	function add_branch_to_user_table($userData)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_users', $userData);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }
}