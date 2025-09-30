<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {

  public function index()
    {
        $data['title'] = 'about';
        $data['title1'] = '';
        $data['topic'] = 'about';
        $this->load->model('Login');
        $data['fetchnavnews']=$this->Login->fetchnavnews(); 
        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
        $data['fetchnavblog']=$this->Login->fetchnavblog();
        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
        $data['fetchoneinsight']=$this->Login->fetchoneinsight();
        $data['fetchoneblog']=$this->Login->fetchoneblog(); 
        $data['fetchonenews']=$this->Login->fetchonenews(); 
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchinsighthomepage']=$this->Login->fetchinsighthomepage();
        $data['fetchbloghomepage']=$this->Login->fetchbloghomepage();
        $this->load->view('who-we-are-our-journey',$data);
    }  
  public function about1()
    {
        $i= $this->uri->segment(2);
        $data['title'] = 'about';
        $data['topic'] = $i;
        $this->load->model('Login');
        $data['fetchnavnews']=$this->Login->fetchnavnews();
        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
        $data['fetchnavblog']=$this->Login->fetchnavblog();
        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
        $data['fetchoneinsight']=$this->Login->fetchoneinsight();
        $data['fetchoneblog']=$this->Login->fetchoneblog(); 
        $data['fetchonenews']=$this->Login->fetchonenews(); 
        $data['fetchinsighthomepage']=$this->Login->fetchinsighthomepage();
        $data['fetchbloghomepage']=$this->Login->fetchbloghomepage();
        $data['keypeople']=$this->Login->fetchkeypeople();
        $this->load->view($i,$data);
    }  
          
}