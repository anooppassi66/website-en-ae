<?php
defined('BASEPATH') or exit ('No direct script access allowed');

class Services extends CI_Controller
{

  public function index()
  {
    $data['title'] = 'services';
    $this->load->model('Login');
    $data['fetchnavnews'] = $this->Login->fetchnavnews();
    $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
    $data['fetchnavblog'] = $this->Login->fetchnavblog();
    $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
    $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
    $data['mainservices'] = $this->Login->fetchmainservices();
    $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
    $this->load->view('services', $data);
  }
  public function services1()
  {
    $i = $this->uri->segment(2);
    $i1 = $this->uri->segment(3);
    $i2 = $this->uri->segment(4);
    $data['title'] = 'services';
    $data['topic'] = $i;
    $this->load->model('Login');
    $data['fetchnavnews'] = $this->Login->fetchnavnews();
    $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
    $data['fetchnavblog'] = $this->Login->fetchnavblog();
    $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
    $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
    $data['fetchoneinsight'] = $this->Login->fetchoneinsight();
    $data['fetchoneblog'] = $this->Login->fetchoneblog();
    $data['fetchonenews'] = $this->Login->fetchonenews();
    $data['fetchinsighthomepage'] = $this->Login->fetchinsighthomepage();
    $data['fetchbloghomepage'] = $this->Login->fetchbloghomepage();
    $data['selectedmainservice'] = $this->Login->fetchmainservice(urldecode($i));
    $data['allservices'] = $this->Login->fetchmainservices();
    $data['fetchnavmainservices'] = $this->Login->fetchmainservices();

    if ($i2!=null) {
      $this->load->view($i2, $data);
    }
    else if (!$i1) {
      $this->load->view('services-details', $data);
    } else {
      $data['selectedsubservice'] = $this->Login->fetchsubservice(urldecode($i1));
      $this->load->view('sub-service-details',$data);
    }
  }


}