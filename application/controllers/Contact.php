<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {

  public function index()
    {
        $data['title'] = 'contact';
        $this->load->model('Login');
        $data['fetchnavnews']=$this->Login->fetchnavnews();
        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
        $data['fetchnavblog']=$this->Login->fetchnavblog();
        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
        $data['offices']=$this->Login->fetchoffices();
        $this->load->view('contact',$data);
    }  
//  public function news1()
//    {
//        $i= $this->uri->segment(2);
//        $data['title'] = 'news';
//        $this->load->model('Login');
//        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
//        $data['fetchnavblog']=$this->Login->fetchnavblog();
//        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
//        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
//        $data['fetchoneinsight']=$this->Login->fetchoneinsight();
//        $data['fetchoneblog']=$this->Login->fetchoneblog(); 
//        $data['fetchonenews']=$this->Login->fetchonenews(); 
//        $data['fetchinsighthomepage']=$this->Login->fetchinsighthomepage();
//        $data['fetchbloghomepage']=$this->Login->fetchbloghomepage();
//        $data['blogview']=$this->Login->blogview($i);
//        $data['blogrecent']=$this->Login->blogrecent();  
//        $this->load->view('blogpost',$data);  
//         
//    } 
    
          
}