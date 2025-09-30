<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {

    public function index()
    {
        $data['title'] = 'blog';
        $this->load->model('Login');
        $data['fetchnavnews']=$this->Login->fetchnavnews();
        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
        $data['fetchnavblog']=$this->Login->fetchnavblog();
        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['blogsall']=$this->Login->blogsall();
        $this->load->view('blog',$data);
    }  
    

    
    public function blog1()
    {    
        $i= $this->uri->segment(2);
        $data['title'] = 'blog';

        // $i= 'representative-office-in-singapore';
        // $data['title'] = 'representative-office-in-singapore';
        $this->load->model('Login');
        $data['fetchnavnews']=$this->Login->fetchnavnews();
        $data['fetchnavinsight']=$this->Login->fetchnavinsight();
        $data['fetchnavblog']=$this->Login->fetchnavblog();
        $data['fetchnavinsight1']=$this->Login->fetchnavinsight1();
        $data['fetchnavblog1']=$this->Login->fetchnavblog1();
        $data['fetchoneinsight']=$this->Login->fetchoneinsight();
        $data['mainservices'] = $this->Login->fetchmainservices();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchoneblog']=$this->Login->fetchoneblog();  
        $data['fetchonenews']=$this->Login->fetchonenews(); 
        $data['fetchinsighthomepage']=$this->Login->fetchinsighthomepage();
        $data['fetchbloghomepage']=$this->Login->fetchbloghomepage();
        $blogview=$this->Login->blogview($i);
        $data['blogview']=$blogview;
        $data['blogrecent']=$this->Login->blogrecent(); 

        if ($blogview->related_blogs != null) {
            $related_blogs_str = explode(",",$blogview->related_blogs);
            $related_blogs = [];
            foreach($related_blogs_str as $blog) {
                $blog_str = explode("/",$blog);
                $blog_str = end($blog_str);
                array_push($related_blogs,$this->Login->blogview($blog_str));
            };
            $data['related_blogs']=$related_blogs;
        }

        $this->load->view('blog-details',$data);
    }
    
    
    
    
    
          
}