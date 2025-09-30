<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Insights_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function insert_download($data) {
        $this->db->insert('Insights_downloads', $data);
        
        return $this->db->affected_rows() > 0;
    }
}
?>
