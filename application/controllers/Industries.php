<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Industries extends CI_Controller
{

  public function index()
  {
    $data['title'] = 'industries';
    $this->load->model('Login');
    $data['fetchnavnews'] = $this->Login->fetchnavnews();
    $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
    $data['fetchnavblog'] = $this->Login->fetchnavblog();
    $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
    $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
    $data['industries'] = $this->Login->fetchallindustries();
    $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
    $this->load->view('industries', $data);
  }
  public function industries1()
  {
    $i = $this->uri->segment(2);
    $i1 = $this->uri->segment(3);
    $data['title'] = 'industries';
    $data['topic'] = $i;
    $this->load->model('Login');
    $data['fetchnavnews'] = $this->Login->fetchnavnews();
    $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
    $data['fetchnavblog'] = $this->Login->fetchnavblog();
    $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
    $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
    $data['fetchoneinsight'] = $this->Login->fetchoneinsight();
    $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
    $data['fetchoneblog'] = $this->Login->fetchoneblog();
    $data['fetchonenews'] = $this->Login->fetchonenews();
    $data['fetchinsighthomepage'] = $this->Login->fetchinsighthomepage();
    $data['fetchbloghomepage'] = $this->Login->fetchbloghomepage();
    $data['industry'] = $this->Login->fetchindustry($i)[0];

    $this->load->view('industry-details', $data);
  }
}
