<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscriber extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Subscriber_model');
    }

    public function subscribe() {
        $email = $this->input->post('email');
        if ($this->Subscriber_model->add_subscriber($email)) {
            echo json_encode(array('status' => 'success', 'message' => 'Subscription successful!'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Subscription failed.'));
        }
    }
}
?>
