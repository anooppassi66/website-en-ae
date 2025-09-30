<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

use \Mailjet\Resources;

class Mail extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
    }

    public function index() {
        $this->load->view('careers'); // or 'form' if you are referring to the 'careers' view
    }

    public function submit() {
        $response = array();
    
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('contact', 'Phone Number', 'required');
        $this->form_validation->set_rules('cv_file', 'CV File', 'callback_file_check'); // Custom callback to validate file
    
        if ($this->form_validation->run() === FALSE) {
            $response = array(
                'status' => 'error',
                'errors' => validation_errors()
            );
        } else {
            $name = $this->input->post('name');
            $email = $this->input->post('email');
            $contact = $this->input->post('contact');
    
            // Handling the file without saving it
            if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['cv_file']['tmp_name'];
                $file_name = $_FILES['cv_file']['name'];
                $file_type = $_FILES['cv_file']['type'];
                $file_content = file_get_contents($file_tmp);
                $file_base64 = base64_encode($file_content);
    
                if ($this->send_email($name, $email, $contact, $file_name, $file_type, $file_base64)) {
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
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'File upload failed.'
                );
            }
        }
    
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    

    private function send_email($name, $email, $contact, $file_name, $file_type, $file_base64) {
        try {
            $mj = new \Mailjet\Client('ebd0bf9e5ab9b259bd313263049f38cf', '8ab71c61ea1ce798657b04f83a3fc70a', true, ['version' => 'v3.1']);
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => $email,
                            'Name' => $name
                        ],
                        'To' => [
                            [
                                'Email' => "yash@mailinator.com", // Change email
                                'Name' => "Recipient"
                            ]
                        ],
                        'Subject' => "New CV Submission",
                        'TextPart' => "A new CV has been submitted.",
                        'HTMLPart' => "<h3>Dear recipient,</h3><p>You have received a new CV submission from:</p><p><strong>Name:</strong> $name<br><strong>Email:</strong> $email<br><strong>Phone:</strong> $contact</p><p>Attached is the CV file.</p>",
                        'Attachments' => [
                            [
                                'ContentType' => $file_type,
                                'Filename' => $file_name,
                                'Base64Content' => $file_base64
                            ]
                        ]
                    ]
                ]
            ];
    
            $response = $mj->post(Resources::$Email, ['body' => $body]);
    
            // Logging the full response for debugging
            log_message('info', 'Mailjet Response: ' . json_encode($response->getData()));
    
            if (!$response->success()) {
                log_message('error', 'Email sending failed: ' . json_encode($response->getData()));
                return false;
            }
    
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Exception caught while sending email: ' . $e->getMessage());
            return false;
        }
    }
    
    

    public function file_check($str) {
        // Custom file validation logic if needed
        return true;
    }
}