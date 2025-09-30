<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Insights extends CI_Controller {

    public function index() {
        $data['title'] = 'insights';
        $this->load->model('Login');
        $data['fetchnavnews'] = $this->Login->fetchnavnews();
        $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
        $data['fetchnavblog'] = $this->Login->fetchnavblog();
        $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
        $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['insightsall'] = $this->Login->insightsall();
        $this->load->view('insights', $data);
    }

    public function insights1() {
        $i = $this->uri->segment(2);
        $data['title'] = 'insights';
        $this->load->model('Login');
        $data['fetchnavnews'] = $this->Login->fetchnavnews();
        $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
        $data['fetchnavblog'] = $this->Login->fetchnavblog();
        $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
        $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
        $data['fetchoneinsight'] = $this->Login->fetchoneinsight();
        $data['fetchoneblog'] = $this->Login->fetchoneblog();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchonenews'] = $this->Login->fetchonenews();
        $data['fetchinsighthomepage'] = $this->Login->fetchinsighthomepage();
        $data['fetchbloghomepage'] = $this->Login->fetchbloghomepage();
        $data['insightsview'] = $this->Login->insightsview($i);
        $this->load->view('insight-details', $data);
    }

    public function __construct() {
      parent::__construct();
      $this->load->model('Insights_model');
  }

  public function download_pdf() {
      if ($this->input->server('REQUEST_METHOD') === 'POST') {
          $name = $this->input->post('name');
          $email = $this->input->post('email');
          

          $data = array(
              'name' => $name,
              'email' => $email,
              'downloaded_at' => date('Y-m-d H:i:s') 
          );

          $insert = $this->Insights_model->insert_download($data);

          if ($insert) {
              echo json_encode(array('status' => 'success', 'message' => 'Download recorded successfully.'));
          } else {
              echo json_encode(array('status' => 'error', 'message' => 'Failed to record download.'));
          }
      } else {
          redirect(''); 
      }
  }

}
