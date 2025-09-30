<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Careers extends CI_Controller
{



  public function index()
  {
    $data['title'] = 'careers';
    $this->load->model('Login');
    $data['fetchnavnews'] = $this->Login->fetchnavnews();
    $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
    $data['fetchnavblog'] = $this->Login->fetchnavblog();
    $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
    $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
    $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
    $careersall =  $this->Login->careersall();
    $result = array();
    foreach ($careersall as $element) {
      $result[$element->service][] = $element;
    }
    $data['careersall'] = $result;
    $this->load->view('careers', $data);
  }



  public function career1()
  {
    $i = $this->uri->segment(2);
    // $i= 'representative-office-in-singapore';
    // $data['title'] = 'representative-office-in-singapore';
    $this->load->model('Login');
    $data['title'] = 'careers';
    $data['fetchnavnews'] = $this->Login->fetchnavnews();
    $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
    $data['fetchnavblog'] = $this->Login->fetchnavblog();
    $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
    $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
    $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
    $data['fetchoneinsight'] = $this->Login->fetchoneinsight();
    $data['fetchoneblog'] = $this->Login->fetchoneblog();
    $data['fetchonenews'] = $this->Login->fetchonenews();
    $data['fetchinsighthomepage'] = $this->Login->fetchinsighthomepage();
    $data['fetchbloghomepage'] = $this->Login->fetchbloghomepage();
    $data['careerview'] = $this->Login->careerview($i)[0];

    $this->load->view('career_page', $data);
  }
}
