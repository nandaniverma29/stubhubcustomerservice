<?php
    class Form_model extends CI_model
    {
        public function all()
        {
            return $users=$this->db->get('master_event')->result_array();
        }

        public function all2($userId)
        {
            $this->db->where('user_id',$userId);
            return $users_2 = $this->db->get('sub_event')->result_array();
        }
        public function getUser($userId)
        {
            $this->db->where('id',$userId);
            return $user = $this->db->get('master_event')->row_array();
        }
        public function getUser_2($userId)
        {
            $this->db->where('id',$userId);
            return $user = $this->db->get('sub_event')->row_array();
        }
        public function allEventsByCountry($countryName)
        {
            $this->db->where('country', $countryName);
            return $this->db->get('master_event')->result_array();
        }
        public function contact_details($data)
        {
            $query = $this->db->insert('inquiry_data',$data);
            if($query)
            {
                return true;
            }
            else
            {
                return false;
            }
        }
    }
?>