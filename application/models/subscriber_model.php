<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscriber_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function add_subscriber($email) {
        $data = array(
            'email' => $email
        );
        return $this->db->insert('newsletter', $data);
    }
}
?>
