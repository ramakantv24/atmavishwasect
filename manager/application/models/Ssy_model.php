<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Ssy_model extends CI_Model {
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
	function listingCount($searchText='',$emp_code=''){
		
		$this->db->select('*');
        $this->db->from('tbl_ssy_members');
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
        if (!empty($emp_code)) {
            $this->db->where($emp_code);
		}
        $query = $this->db->get();
        return $query->num_rows();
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
    function getPaged($searchText='',$page,$segment)
    {
		$this->db->select('*');
        $this->db->from('tbl_ssy_members');
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
      	
		$this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query  = $this->db->get();
        return $query->result();
    }
  
  	function getPaged2($searchText='',$emp_code='',$page,$segment)
    {
		$this->db->select('*');
        $this->db->from('tbl_ssy_members');
		if (!empty($searchText)) {
            $this->db->where($searchText);
		}
      	if (!empty($emp_code)) {
            $this->db->where($emp_code);
		}
		$this->db->order_by('id', 'DESC');
        $this->db->limit($page, $segment);
        $query  = $this->db->get();
        return $query->result();
    }

    function getAll($searchText='',$emp_code='')
    {
		$this->db->select('*');
        $this->db->from('tbl_ssy_members');
		if (!empty($searchText)) {
            $this->db->where($searchText);
        }
        if (!empty($emp_code)) {
            $this->db->where($emp_code);
		}
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }

    public function getMembersList2($searchText = '', $limit = 10, $offset = 0)
    {
        $this->db->select('*');
        $this->db->from('tbl_accounting');
        $this->db->join('tbl_ssy_members', 'tbl_ssy_members.id = tbl_accounting.member_id', 'left');
        if (!empty($searchText)) {
            $this->db->like('tbl_accounting.amount', $searchText);
            // Add more filters if needed
        }
        $this->db->order_by('tbl_accounting.id', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result();
    }

    public function getMembersCount($searchText = '')
    {
        $this->db->from('tbl_accounting');
        $this->db->join('tbl_ssy_members', 'tbl_ssy_members.id = tbl_accounting.member_id', 'left');
        if (!empty($searchText)) {
            $this->db->like('tbl_ssy_members.name', $searchText);
        }
        return $this->db->count_all_results();
    }

     function getAffiliation($limit = 0, $offset = 0, $search = [])
    {
        $this->db->select('*');
        $this->db->from('tbl_hospitals');
        if (!empty($search['name'])) {
            $this->db->like('name', $search['name']);
        }
        if (!empty($search['category'])) {
            $this->db->where('category', $search['category']);
        }
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);
        $query  = $this->db->get();
        return $query->result();
    }

    public function getAffiliationCount($search = [])
    {
        $this->db->from('tbl_hospitals');
        if (!empty($search['name'])) {
            $this->db->like('name', $search['name']);
        }
        if (!empty($search['category'])) {
            $this->db->where('category', $search['category']);
        }
        return $this->db->count_all_results();
    }

    function getTotalMembers()
    {
		$this->db->select('COUNT(*) as total');
        $this->db->from('tbl_ssy_members');
        $query  = $this->db->get();
        return $query->row()->total;
    }

    function getTotalAccountMembers()
    {
		$this->db->select('COUNT(*) as totalMembers,sum(amount) as totalAmount');
        $this->db->from('tbl_accounting');
        $query  = $this->db->get();
        return $query->row();
    }
  
  function exportCSVDATA($searchText='',$emp_code='')
    {
		$this->db->select('*');
        $this->db->from('tbl_ssy_members');
        if (!empty($searchText)) {
            $this->db->where($searchText);
		}
		if (!empty($emp_code)) {
            $this->db->where($emp_code);
		}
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

    function verifyqr($card_number)
    {
        $this->db->select('*');
        $this->db->from('tbl_ssy_members');
        $this->db->where('card_number', $card_number);
        $query = $this->db->get();
        return $query->row();
    }

    function getGallary($member_id)
    {
        $this->db->select('*');
        $this->db->from('tbl_ssy_members_gallary');
        $this->db->where('member_id', $member_id);        
        $query = $this->db->get();
        return $query->result();
    }

    function exportAccoutCSVDATA($member_id)
    {
        $this->db->select('*');
        $this->db->from('tbl_accounting'); 
        $this->db->where('member_id', $member_id);         
        $this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }

    public function deleteGalleryImage($gallery_id, $image_name)
    {
        // Get current images
        $this->db->where('id', $gallery_id);
        $row = $this->db->get('tbl_ssy_members_gallary')->row();
        if (!$row) return false;

        $images = json_decode($row->images, true);
        if (($key = array_search($image_name, $images)) !== false) {
            unset($images[$key]);
            $images = array_values($images); // reindex
            // Update DB
            $this->db->where('id', $gallery_id);
            return $this->db->update('tbl_ssy_members_gallary', ['images' => json_encode($images)]);
        }
        return false;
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

    function updateAccounting($userInfo, $accounting_id)
    {

        $this->db->where('id', $accounting_id);
        $this->db->update('tbl_accounting', $userInfo);
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    function deleteAccounting($accounting_id)
    {
        $this->db->where('id', $accounting_id);
        $this->db->delete('tbl_accounting');
        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

    function saveGallary($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_ssy_members_gallary', $userInfo);
        $insert_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $insert_id;
    }
	
	function getGallaryImages($memberid){
        
       $this->db->where('member_id', $memberid);
        $data = $this->db->get('tbl_ssy_members_gallary');
       return $data->result();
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
	function getEmplyee()
    {
		$this->db->select('*');
        $this->db->from('tbl_employee');
		$this->db->order_by('id', 'DESC');
        $query  = $this->db->get();
        return $query->result();
    }
}