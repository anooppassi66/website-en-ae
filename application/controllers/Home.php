<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
    {
        $data['title'] = 'index';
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
        // Fetch user's country code based on IP
        $user_ip = $this->input->ip_address(); // Get user's IP
        // $user_ip = "80.227.201.128"; // Get user's IP
        $user_country_code = $this->get_country_by_ip($user_ip);
        if ($user_country_code != null) {
            $data['user_countrycode'] = $user_country_code[1];
            $data['user_country'] = $user_country_code[0];
        }
        $this->load->view('index',$data);
    }

    function get_country_by_ip($ip) {
        //151.101.1.69
        // $api_url = "https://ipapi.co/{$ip}/json/";
        $api_url = "http://ip-api.com/json/{$ip}";
        // Call IP Geolocation API
        $response = file_get_contents($api_url);
        if ($response) {
            $data = json_decode($response, true);
            $countrycode = strtolower($data['countryCode']);
            $country = strtolower($data['country']);
            $countries = [
                "australia",
                "india",
                "hongkong",
                "singapore",
                "south africa",
                "united arab emirates",
                "united kingdom",
                "qatar",
                "egypt",
                "saudi arabia",
                "canada",
                "united states"
            ];
            if (in_array($country,$countries)) {
                return [$country, "en-".$countrycode];
            }
        }
        return null;
    }
    public function portfolio()
    {
        $data['title'] = 'portfolio';
        $this->load->model('Login');
        $data['photos']=$this->Login->photos(); 
        $this->load->view('portfolio',$data);
    }
    public function contact()
    {
        $data['title'] = 'contact';
        $this->load->view('contact',$data);
    }
    public function album()
    {
        $data['title'] = 'album';
        $this->load->model('Login');
        $data['album']=$this->Login->album();
        $this->load->view('album',$data);
    }
    public function viewalbum()
    { 
        $data['title'] = 'album';
        $this->load->model('Login');
        $pid= $this->uri->segment(3);
        $data['albumcover']=$this->Login->albumcover($pid);
        $data['albumextra']=$this->Login->albumextra($pid);
        $this->load->view('viewalbum',$data);
    }
}
?>