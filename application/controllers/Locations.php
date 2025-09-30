<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Locations extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'contact';
        $this->load->model('Login');
        $data['fetchnavnews'] = $this->Login->fetchnavnews();
        $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
        $data['fetchnavblog'] = $this->Login->fetchnavblog();
        $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
        $this->load->view('locations', $data);
    }

    private function load_location_view($view)
    {
        $data['title'] = 'contact';
        $this->load->model('Login');
        $data['fetchnavnews'] = $this->Login->fetchnavnews();
        $data['fetchnavinsight'] = $this->Login->fetchnavinsight();
        $data['fetchnavblog'] = $this->Login->fetchnavblog();
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        $data['fetchnavinsight1'] = $this->Login->fetchnavinsight1();
        $data['fetchnavblog1'] = $this->Login->fetchnavblog1();
        $this->load->view($view, $data);
    }

    public function australia()
    {
        $this->load_location_view('country_australia');
    }

    public function india()
    {
        $this->load_location_view('country_india');
    }

    public function hongkong()
    {
        $this->load_location_view('country_hongkong');
    }

    public function singapore()
    {
        $this->load_location_view('country_singapore');
    }

    public function africa()
    {
        $this->load_location_view('country_africa');
    }

    public function uae()
    {
        $this->load_location_view('country_uae');
    }

    public function uk()
    {
        $this->load_location_view('country_uk');
    }

    public function qatar()
    {
        $this->load_location_view('country_qatar');
    }

    public function egypt()
    {
        $this->load_location_view('country_egypt');
    }

    public function ksa()
    {
        $this->load_location_view('country_ksa');
    }

    public function canada()
    {
        $this->load_location_view('country_canada');
    }

    public function usa()
    {
        $this->load_location_view('country_usa');
    }
}
