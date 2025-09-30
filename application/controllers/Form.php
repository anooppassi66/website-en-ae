<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

use \Mailjet\Resources;

class Form extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
    }

    public function index() {
        $this->load->view('form');
    }

    public function submit() {
        $response = array();

        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() === FALSE) {
            $response = array(
                'status' => 'error',
                'errors' => validation_errors()
            );
        } else {
            $name = $this->input->post('name');
            $email = $this->input->post('email');

            if ($this->send_email($name, $email)) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Email sent successfully!'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Failed to send email.'
                );
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    private function send_email($name, $email) {
        try {
            $mj = new \Mailjet\Client('9aee80c24938f0de58f511df20d96e14', '2dff7da1897e75f6a49c969c73b62e7e', true, ['version' => 'v3.1']);
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => $email,
                            'Name' => $name
                        ],
                        'To' => [
                            [
                                'Email' => "singhdekson@gmail.com",
                                'Name' => "Recipient"
                            ]
                        ],
                        'Subject' => "Greetings from CodeIgniter",
                        'TextPart' => "My first Mailjet email",
                        'HTMLPart' => "<h3>Dear recipient, welcome to Mailjet!</h3><br />May the delivery force be with you!"
                    ]
                ]
            ];
            $response = $mj->post(Resources::$Email, ['body' => $body]);

            if (!$response->success()) {
                log_message('error', 'Email sending failed: ' . json_encode($response->getData()));
            }
            return $response->success();
        } catch (\Exception $e) {
            log_message('error', 'Exception caught while sending email: ' . $e->getMessage());
            return false;
        }
    }

}
