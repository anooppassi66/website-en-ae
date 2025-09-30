<?php
class Superadmin extends CI_Model
{
     function can_login($username, $password)
     {
          $this->db->where('username', $username);
          $this->db->where('password', $password);
          $query = $this->db->get('user');
          if ($query->num_rows() > 0) {
               return $query->row_array();
          } else {
               return false;
          }
     }
     public function countinsights()
     {
          $query = $this->db->query("SELECT COUNT(id) as countinsights FROM `insights` ;");
          return $query;
     }
     public function countblogs()
     {
          $query = $this->db->query("SELECT COUNT(id) as countblogs FROM `blogs` ;");
          return $query;
     }
     public function countnews()
     {
          $query = $this->db->query("SELECT COUNT(id) as countnews FROM `news` ;");
          return $query;
     }
}
?>