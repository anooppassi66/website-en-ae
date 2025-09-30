<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Privacy_policy extends CI_Controller {

  public function index()
    {
        $data['title'] = 'index';
        $data['title1'] = '';
        $this->load->model('Login');
        $data['fetchnavnews']=$this->Login->fetchnavnews();
        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
        $data['fetchnavblog']=$this->Login->fetchnavblog();
        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
        $data['fetchoneinsight']=$this->Login->fetchoneinsight();
        $data['fetchoneblog']=$this->Login->fetchoneblog(); 
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchonenews']=$this->Login->fetchonenews(); 
        $data['fetchinsighthomepage']=$this->Login->fetchinsighthomepage();
        $data['fetchbloghomepage']=$this->Login->fetchbloghomepage();
        $this->load->view('privacy',$data);
    }  
   
          
}