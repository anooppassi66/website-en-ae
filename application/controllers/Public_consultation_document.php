<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_consultation_document extends CI_Controller {

   
   
   
     public function index()
    {    $i= 'public_consultation_document';
        $data['title'] = 'public_consultation_document';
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
        $data['insightsview']=$this->Login->insightsview($i); 
         
           
           
        $this->load->view('insights_page/public_consultation_document',$data);
    }  
   
          
}