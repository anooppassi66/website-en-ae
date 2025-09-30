<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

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
    public function __construct()
    {
        parent::__construct();
        header('HTTP/1.0 200 OK');
        header('HTTP/1.1 200 OK');
        header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        header('Cache-Control: no-cache');
        header('Cache-Control: post-check=0, pre-check=1');
        header('Pragma: no-cache');
    }

    public function login()
    {
        $this->load->model('Superadmin');
        if ($this->session->userdata('username')) {
            redirect(base_url() . 'admin/index');
        } else {
            redirect(base_url() . 'admin/login');
        }
    }
    public function adminlogin()
    {
        $this->load->model('Superadmin');
        $username = $_POST['username'];
        $password = $_POST['password'];
        if ($this->Superadmin->can_Login($username, $password)) {

            $data['records'] = $this->Superadmin->can_Login($username, $password);
            $this->session->set_userdata(
                array(
                    'username' => $data['records']['username'],
                )
            );
            echo 'yes';
        }
    }
    public function logout()
    {
        //removing session  
        $this->session->sess_destroy();
        redirect(base_url() . 'admin/index');
    }
    public function index()
    {
        $data['title'] = 'index';
        $this->load->model('Superadmin');
        $data['countinsights'] = $this->Superadmin->countinsights();
        $data['countblogs'] = $this->Superadmin->countblogs();
        $data['countnews'] = $this->Superadmin->countnews();
        var_dump($this->session->get_userdata);
        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/index', $data);
        }
    }
    public function insights()
    {

        $data['title'] = 'insights';
        $this->load->model('Insights');
        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/insights', $data);
        }
    }
    public function blogs()
    {
        $data['title'] = 'blogs';
        $this->load->model('Login');
        $data['fetchnavmainservices'] = $this->Login->fetchmainservices();
        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/blogs', $data);
        }
    }
    public function news()
    {
        $data['title'] = 'news';
        $this->load->model('Insights');
        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/news', $data);
        }
    }

    public function blogcomment()
    {
        $data['title'] = 'blogs';
        $this->load->model('Blogcomments');
        $blogid = $this->uri->segment(3);
        $data['blogname'] = $this->Blogcomments->blogname($blogid);
        $data['blogid'] = $this->uri->segment(3);
        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/blogcomments', $data);
        }
    }
    public function newsletter()
    {
        $data['title'] = 'newsletter';
        $this->load->model('Newsletter');
        $data['allnewsletter'] = $this->Newsletter->allnewsletter();
        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/newsletter', $data);
        }
    }


    public function editinsights()
    {
        $data['title'] = 'insights';
        $data['activelink'] = 'editinsights';
        $this->load->model('Insights');
        $this->load->view('admin/editinsights', $data);
    }
    public function fetchallinsights()
    {
        $this->load->model('Insights');
        $data = array();
        $data['editinsights'] = $this->Insights->editinsights();
        echo json_encode($data);
    }

    public function insightdata()
    {
        $data['title'] = 'insightdata';

        $this->load->model('Insights');

        $data['allinsightdata'] = $this->Insights->allinsightdata();

        if ($this->session->userdata('username') == '') {
            $this->load->view('admin/login');
        } else {
            $this->load->view('admin/insightdata', $data);
        }
    }

    /* Insert Insight User Data */
    public function insert_user()
    {
        $this->load->model('Insights');

        $userArray['email'] = $this->input->post('email');
        $userArray['contact'] = $this->input->post('contact');
        $userArray['link'] = $this->input->post('insight_link');
        $userArray['submitted_on'] = $this->input->post('added_on');

        if ($this->Insights->add_userdata($userArray)) {
            //Default Response
            $response = array(
                'status' => true,
                'message' => 'Form submitted'
            );
        } else {
            //Default Response
            $response = array(
                'status' => false,
                'message' => 'Form submission failed'
            );
        }

        echo json_encode($response);
    }

    public function insight_data()
    {
        $data = array();
        $this->load->model('Insights');
        $data = $this->Insights->editinsights();
        echo json_encode($data);
    }


    public function addinsight()
    {
        $this->load->model('Insights');
        $title = $_POST['title'];
        $short = $_POST['short'];
        if ($_POST['featuredcontent'] == '') {
            $featuredcontent = '0';
        } else {
            $featuredcontent = $_POST['featuredcontent'];
        }
        $a = $_POST['link'];
        $b = strtolower($a);
        $link = str_replace(' ', '-', $b);
        $content = $_POST['content'];
        $geography = implode(',', $_POST['geography']);
        $datetoday = $_POST['datetoday'];
        $response = array();
        $key = uniqid();
        $previous = $this->Insights->get_insightid();
        foreach ($previous as $insight) {
            $id = $insight->id;
        }
        if ($id == '') {
            $id = '1';
        } else {
            $id = $id + 1;
        }
        //        $num = rand(1000,9999);
        //        $key= uniqid();
        $insightid = 'insight' . $id;
        date_default_timezone_set('Asia/Kolkata');
        if (!file_exists('assets/img/insights/' . $insightid)) {
            mkdir('assets/img/insights/' . $insightid, 0777, true);
        }
        $created = date("Y-m-d H:i:s");
        if (!empty($_FILES['pimgthumb']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimgthumb']['name'];
            $config['file_type'] = $_FILES['pimgthumb']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimgthumb')) {
                $uploadData = $this->upload->data();
                $picturethumb = $uploadData['file_name'];
            } else {
                $picturethumb = '';
            }
        } else {
            $picturethumb = '';
        }
        if (!empty($_FILES['pimg']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimg']['name'];
            $config['file_type'] = $_FILES['pimg']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimg')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
            } else {
                $picture = '';
            }
        } else {
            $picture = '';
        }
        if (!empty($_FILES['pimgt']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimgt']['name'];
            $config['file_type'] = $_FILES['pimgt']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimgt')) {
                $uploadData = $this->upload->data();
                $picturet = $uploadData['file_name'];
            } else {
                $picturet = '';
            }
        } else {
            $picturet = '';
        }

        if (!empty($_FILES['pdf']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = $_FILES['pdf']['name'];

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pdf')) {
                $uploadData = $this->upload->data();
                $pdf = $uploadData['file_name'];
            } else {
                $pdf = '';
            }
        } else {
            $pdf = '';
        }
        $sav = array(
            'insightid' => $insightid,
            'title' => $title,
            'link' => $link,
            'short' => $short,
            'geography' => $geography,
            'uploaded' => $datetoday,
            'featuredcontent' => $featuredcontent,
            'content' => $content,
            'thumbimg' => $picturethumb,
            'coverimg' => $picture,
            'pdfcover' => $picturet,
            'pdf' => $pdf,
            'created' => $datetoday

        );
        if ($this->Insights->insightdata($sav)) {
            $response['status'] = true;
            $response['message'] = "success";
        } else {
            $response['status'] = false;
            $response['message'] = "error";
        }

        echo json_encode($response);
    }
    public function deleteinsight()
    {
        $this->load->model('Insights');
        $insightid = $_POST['insightid'];
        $this->Insights->deleteinsight($insightid);
        echo 'yes';
        $dirname = 'assets/img/insights/' . $insightid;
        if (is_dir($dirname))

            $dir_handle = opendir($dirname);
        if (!$dir_handle)
            return false;
        while ($file = readdir($dir_handle)) {
            if ($file != "." && $file != "..") {
                if (!is_dir($dirname . "/" . $file))
                    unlink($dirname . "/" . $file);
                else
                    delete_directory($dirname . '/' . $file);
            }
        }
        closedir($dir_handle);
        rmdir($dirname);
    }
    public function insightstatus()
    {
        $this->load->model('Insights');
        $status = $_POST['status'];
        $insightid = $_POST['insightid'];
        $this->Insights->insightstatus($insightid, $status);
        echo 'yes';
    }


    public function insightfetch()
    {

        $this->load->model('Insights');
        $enable = 'enable';
        $disable = 'disable';
        $list = $this->Insights->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $insight) {
            $no++;
            $row = array();
            $row[] = $insight->title;

            if ($insight->thumbimg)
                $row[] = '<a href="' . base_url('assets/img/insights/' . $insight->insightid . '/' . $insight->thumbimg) . '" target="_blank"><img src="' . base_url('assets/img/insights/' . $insight->insightid . '/' . $insight->thumbimg) . '" style="width:200px;height:200px;" class="img-responsive" /></a>';
            else
                $row[] = '(No photo)';
            if ($insight->status == 'enable')
                $row[] = '<a class="btn btn-md btn-success" href="javascript:void(0)" title="Enable" onclick="enable(' . "'" . $disable . "'" . ',' . "'" . $insight->insightid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Enable</a>';
            else
                $row[] = '<a class="btn btn-md btn-warning" href="javascript:void(0)" title="Disable" onclick="enable(' . "'" . $enable . "'" . ',' . "'" . $insight->insightid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Disable</a>';



            //add html for action
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="edit_insight(' . "'" . $insight->insightid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
				  <a class="btn btn-sm btn-danger" href="javascript:void(0)" title="Delete" onclick="deleteinsight(' . "'" . $insight->insightid . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Insights->count_all(),
            "recordsFiltered" => $this->Insights->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }
    public function fetchinsightdata($id)
    {
        $this->load->model('Insights');
        $data = $this->Insights->insightbyid($id);
        echo json_encode($data);
    }
    public function updateinsight()
    {
        $this->load->model('Insights');

        $title = $_POST['title1'];
        $insightid = $_POST['insightid'];
        if ($_POST['featuredcontent1'] == '') {
            $featuredcontent = '0';
        } else {
            $featuredcontent = $_POST['featuredcontent1'];
        }
        $a1 = $_POST['link1'];
        $b1 = strtolower($a1);
        $link1 = str_replace(' ', '-', $b1);
        $short = $_POST['short1'];
        $geography = implode(',', $_POST['geography1']);
        $img1 = $_POST['img1'];
        $img11 = $_POST['img11'];
        $img111 = $_POST['img111'];
        $img5 = $_POST['img5'];
        $content1 = $_POST['content1'];
        $created = $_POST['updateddate'];
        // date_default_timezone_set('Asia/Kolkata');
        // $created=date("Y-m-d H:i:s");
        $save = array(
            'title' => $title,
            'link' => $link1,
            'geography' => $geography,
            'short' => $short,
            'featuredcontent' => $featuredcontent,
            'content' => $content1,
            'created' => $created
        );

        if (!empty($_FILES['pimgthumb1']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimgthumb1']['name'];
            $config['file_type'] = $_FILES['pimgthumb1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimgthumb1')) {
                $uploadData = $this->upload->data();
                $picturethumb = $uploadData['file_name'];
                $sav5 = array(

                    'thumbimg' => $picturethumb,
                    'created' => $created

                );
                //unlink('assets/img/insights/' . $insightid . '/' . $img5);
            } else {
                $picturethumb = '';
                $sav5 = array(
                    'thumbimg' => $img5,
                );
            }
        } else {
            $picturethumb = '';
            $sav5 = array(
                'thumbimg' => $img5,
            );
        }

        if (!empty($_FILES['pimg1']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimg1']['name'];
            $config['file_type'] = $_FILES['pimg1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimg1')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
                $sav = array(

                    'coverimg' => $picture,
                    'created' => $created

                );
                //unlink('assets/img/insights/' . $insightid . '/' . $img1);
            } else {
                $picture = '';
                $sav = array(
                    'coverimg' => $img1,
                );
            }
        } else {
            $picture = '';
            $sav = array(
                'coverimg' => $img1,
            );
        }


        if (!empty($_FILES['pimgt1']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimgt1']['name'];
            $config['file_type'] = $_FILES['pimgt1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimgt1')) {
                $uploadData = $this->upload->data();
                $picturet1 = $uploadData['file_name'];
                $sav1 = array(

                    'pdfcover' => $picturet1,
                    'created' => $created

                );
                //unlink('assets/img/insights/' . $insightid . '/' . $img11);
            } else {
                $picturet1 = '';
                $sav1 = array(
                    'pdfcover' => $img11,
                );
            }
        } else {
            $picturet1 = '';
            $sav1 = array(
                'pdfcover' => $img11,
            );
        }

        if (!empty($_FILES['pdf1']['name'])) {
            $config['upload_path'] = 'assets/img/insights/' . $insightid;
            $config['allowed_types'] = 'pdf';
            $config['file_name'] = $_FILES['pdf1']['name'];

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pdf1')) {
                $uploadData = $this->upload->data();
                $picturet2 = $uploadData['file_name'];
                $sav2 = array(

                    'pdf' => $picturet2,
                    'created' => $created

                );
                //unlink('assets/img/insights/' . $insightid . '/' . $img111);
            } else {
                $picturet2 = '';
                $sav2 = array(
                    'pdf' => $img111,
                );
            }
        } else {
            $picturet2 = '';
            $sav2 = array(
                'pdf' => $img111,
            );
        }


        $this->Insights->insightcontent($save, $insightid);
        $this->Insights->insightthumbimg($sav5, $insightid);
        $this->Insights->insightimg($sav, $insightid);
        $this->Insights->insightimg1($sav1, $insightid);
        $this->Insights->insightpdf1($sav2, $insightid);
        echo json_encode(array("status" => TRUE));
    }

    public function addblog()
    {
        $this->load->model('Blogs');
        $title = $_POST['title'];
        $meta_title = $_POST['meta_title'];
        $meta_keywords = $_POST['meta_keywords'];
        $services = $_POST['services'] ? implode(',', $_POST['services']) : null;
        $meta_description = $_POST['meta_description'];
        $related_blogs = $_POST['related_blogs'];
        $short = $_POST['short'];
        if ($_POST['featuredcontent'] == '') {
            $featuredcontent = '0';
        } else {
            $featuredcontent = $_POST['featuredcontent'];
        }
        $a = $_POST['link'];
        $b = strtolower($a);
        $link = str_replace(' ', '-', $b);
        $content = $_POST['content'];
        $key = uniqid();
        $datetoday = $_POST['datetoday'];
        $geography = implode(',', $_POST['geography']);
        $previous = $this->Blogs->get_blogid();
        foreach ($previous as $blog) {
            $id = $blog->id;
        }
        if ($id == '') {
            $id = '1';
        } else {
            $id = $id + 1;
        }
        //        $num = rand(1000,9999);
        //        $key= uniqid();
        $blogid = 'blog' . $id;
        date_default_timezone_set('Asia/Kolkata');
        if (!file_exists('assets/img/blog/' . $blogid)) {
            mkdir('assets/img/blog/' . $blogid, 0777, true);
        }
        $created = date("Y-m-d H:i:s");
        if (!empty($_FILES['pimg']['name'])) {
            $config['upload_path'] = 'assets/img/blog/' . $blogid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimg']['name'];
            $config['file_type'] = $_FILES['pimg']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimg')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
            } else {
                $picture = '';
            }
        } else {
            $picture = '';
        }
        if (!empty($_FILES['pimgt']['name'])) {
            $config['upload_path'] = 'assets/img/blog/' . $blogid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimgt']['name'];
            $config['file_type'] = $_FILES['pimgt']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimgt')) {
                $uploadData = $this->upload->data();
                $picturet = $uploadData['file_name'];
            } else {
                $picturet = '';
            }
        } else {
            $picturet = '';
        }

        if (!empty($_FILES['mimg']['name'])) {
            $config['upload_path'] = 'assets/img/blog/' . $blogid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['mimg']['name'];
            $config['file_type'] = $_FILES['mimg']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('mimg')) {
                $uploadData = $this->upload->data();
                $picturem = $uploadData['file_name'];
            } else {
                $picturem = '';
            }
        } else {
            $picturem = '';
        }


        $sav = array(
            'blogid' => $blogid,
            'title' => $title,
            'meta_title' => $meta_title,
            'meta_keywords' => $meta_keywords,
            'services' => $services,
            'meta_description' => $meta_description,
            'related_blogs' => $related_blogs,
            'link' => $link,
            'uploaded' => $datetoday,
            'geography' => $geography,
            'featuredcontent' => $featuredcontent,
            'short' => $short,
            'content' => $content,
            'thumbimg' => $picturet,
            'coverimg' => $picture,
            'menuimg' => $picturem,
            'created' => $datetoday

        );

        if ($this->Blogs->blogdata($sav)) {
            $response['status'] = true;
            $response['message'] = "success";
        } else {
            $response['status'] = false;
            $response['message'] = "error";
        }

        echo json_encode($response);
    }

    public function blogfetch()
    {

        $this->load->model('Blogs');
        $enable = 'enable';
        $disable = 'disable';
        $list = $this->Blogs->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $blog) {
            $no++;
            $row = array();
            $row[] = $blog->title;

            if ($blog->thumbimg)
                $row[] = '<a href="' . base_url('assets/img/blog/' . $blog->blogid . '/' . $blog->thumbimg) . '" target="_blank"><img src="' . base_url('assets/img/blog/' . $blog->blogid . '/' . $blog->thumbimg) . '" style="width:200px;height:200px;" class="img-responsive" /></a>';
            else
                $row[] = '(No photo)';
            if ($blog->status == 'enable')
                $row[] = '<a class="btn btn-md btn-success" href="javascript:void(0)" title="Enable" onclick="enable(' . "'" . $disable . "'" . ',' . "'" . $blog->blogid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Enable</a>';
            else
                $row[] = '<a class="btn btn-md btn-warning" href="javascript:void(0)" title="Disable" onclick="enable(' . "'" . $enable . "'" . ',' . "'" . $blog->blogid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Disable</a>';



            $comment = $this->Blogs->getcount($blog->blogid);

            if ($comment) {
                foreach ($comment as $c) {

                    $row[] = '<a class="btn btn-md btn-primary" href="' . base_url('admin/blogcomment/' . $blog->blogid) . '" title="Comment"><i class="glyphicon glyphicon-pencil"></i> Comments <span class="badge badge-light">' . $c->countblog . '</span></a>';
                }
            }


            //add html for action
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="edit_blog(' . "'" . $blog->blogid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
				  <a class="btn btn-sm btn-danger" href="javascript:void(0)" title="Delete" onclick="deleteblog(' . "'" . $blog->blogid . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Blogs->count_all(),
            "recordsFiltered" => $this->Blogs->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }

    public function blogstatus()
    {
        $this->load->model('Blogs');
        $status = $_POST['status'];
        $blogid = $_POST['blogid'];
        $this->Blogs->blogstatus($blogid, $status);
        echo 'yes';
    }
    public function blogcommentstatus()
    {
        $this->load->model('Blogcomments');
        $status = $_POST['status'];
        $blogid = $_POST['blogid'];
        $id = $_POST['id'];
        $this->Blogcomments->blogcommentstatus($blogid, $status, $id);
        echo 'yes';
    }
    public function fetchblogdata($id)
    {
        $this->load->model('Blogs');
        $data = $this->Blogs->blogbyid($id);
        echo json_encode($data);
    }

    public function updateblog()
    {
        $this->load->model('Blogs');
        $key = uniqid();
        $title = $_POST['title1'];
        $meta_title = $_POST['meta_title1'];
        $meta_keywords = $_POST['meta_keywords1'];
        $services = $_POST['services1'] ? implode(',', $_POST['services1']) : null;
        $meta_description = $_POST['meta_description1'];
        $related_blogs = $_POST['related_blogs1'];
        $short = $_POST['short1'];
        if ($_POST['featuredcontent1'] == '') {
            $featuredcontent = '0';
        } else {
            $featuredcontent = $_POST['featuredcontent1'];
        }
        $blogid = $_POST['blogid'];
        $a = $_POST['link1'];
        $b = strtolower($a);
        $link = str_replace(' ', '-', $b);
        $img1 = $_POST['img1'];
        $img11 = $_POST['img11'];
        $img111 = $_POST['img111'];
        $content1 = $_POST['content1'];
        $geography1 = implode(',', $_POST['geography1']);
        // $datetoday = $_POST['datetoday1'];
        $created = $_POST['updateddate'];
        // if($updateddate==''){
        // $created=$datetoday;    
        // }
        // else{
        // $created=$updateddate;     
        // }
        // date_default_timezone_set('Asia/Kolkata');
        // $created=date("Y-m-d H:i:s");
        $save = array(
            'title' => $title,
            'meta_description' => $meta_description,
            'meta_keywords' => $meta_keywords,
            'meta_title' => $meta_title,
            'related_blogs' => $related_blogs,
            'short' => $short,
            'services' => $services,
            'link' => $link,
            'featuredcontent' => $featuredcontent,
            'content' => $content1,
            'geography' => $geography1,
            'created' => $created
        );
        if (!empty($_FILES['pimg1']['name'])) {
            $config['upload_path'] = 'assets/img/blog/' . $blogid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimg1']['name'];
            $config['file_type'] = $_FILES['pimg1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimg1')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
                $sav = array(

                    'thumbimg' => $picture,
                    'created' => $created

                );
                //unlink('assets/img/blog/' . $blogid . '/' . $img1);
            } else {
                $picture = '';
                $sav = array(
                    'thumbimg' => $img1,
                );
            }
        } else {
            $picture = '';
            $sav = array(
                'thumbimg' => $img1,
            );
        }


        if (!empty($_FILES['pimgt1']['name'])) {
            $config['upload_path'] = 'assets/img/blog/' . $blogid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimgt1']['name'];
            $config['file_type'] = $_FILES['pimgt1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimgt1')) {
                $uploadData = $this->upload->data();
                $picturet1 = $uploadData['file_name'];
                $sav1 = array(

                    'coverimg' => $picturet1,
                    'created' => $created

                );
                //unlink('assets/img/blog/' . $blogid . '/' . $img11);
            } else {
                $picturet1 = '';
                $sav1 = array(
                    'coverimg' => $img11,
                );
            }
        } else {
            $picturet1 = '';
            $sav1 = array(
                'coverimg' => $img11,
            );
        }


        if (!empty($_FILES['mimg1']['name'])) {
            $config['upload_path'] = 'assets/img/blog/' . $blogid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['mimg1']['name'];
            $config['file_type'] = $_FILES['mimg1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('mimg1')) {
                $uploadData = $this->upload->data();
                $picturet2 = $uploadData['file_name'];
                $sav2 = array(

                    'menuimg' => $picturet2,
                    'created' => $created

                );
                //unlink('assets/img/blog/' . $blogid . '/' . $img111);
            } else {
                $picturet2 = '';
                $sav2 = array(
                    'menuimg' => $img111,
                );
            }
        } else {
            $picturet2 = '';
            $sav2 = array(
                'menuimg' => $img111,
            );
        }



        $this->Blogs->blogcontent($save, $blogid);
        $this->Blogs->blogimg($sav, $blogid);
        $this->Blogs->blogimg1($sav1, $blogid);
        $this->Blogs->blogimg2($sav2, $blogid);
        echo json_encode(array("status" => TRUE));
    }

    public function deleteblog()
    {
        $this->load->model('Blogs');
        $blogid = $_POST['blogid'];
        $this->Blogs->deleteblog($blogid);
        echo 'yes';
        $dirname = 'assets/img/blog/' . $blogid;
        if (is_dir($dirname))

            $dir_handle = opendir($dirname);
        if (!$dir_handle)
            return false;
        while ($file = readdir($dir_handle)) {
            if ($file != "." && $file != "..") {
                if (!is_dir($dirname . "/" . $file))
                    unlink($dirname . "/" . $file);
                else
                    delete_directory($dirname . '/' . $file);
            }
        }
        closedir($dir_handle);
        rmdir($dirname);
    }

    public function deletecommentblog()
    {
        $this->load->model('Blogcomments');
        $blogid = $_POST['blogid'];
        $id = $_POST['id'];
        $this->Blogcomments->deletecommentblog($blogid, $id);
        echo 'yes';
    }

    public function insightallfetch()
    {

        $this->load->model('Insights');
        $output = '';
        $result_set = $this->Insights->insightallfetch();

        foreach ($result_set as $insights) {
            $output .= '
         <a href="' . base_url('insight/' . $insights->link) . '" class="col-lg-4 col-md-6 col-sm-6 col-xs-6 secmargin">
                        <div class="swiper-slide">
                            <div class="col-md-12 image-box"><img src="' . base_url('assets/img/insights/' . $insights->insightid . '/' . $insights->thumbimg) . '"></div>
                            <div class="article">
                                <div class="content">
                                    <span class="category">insight</span>
                                    <span class="title titlecut">' . $insights->title . '</span>
                                </div>
                                <div class="content-bottom">
                                    <span class="text cut">' . $insights->short . '..</span>
                                </div>
                            </div>
                        </div>
                    </a>';
        }

        echo json_encode($output);
    }



    public function blogallfetch()
    {

        $this->load->model('Blogs');
        $output = '';
        $result_set = $this->Blogs->blogallfetch();

        foreach ($result_set as $blog) {
            $day = date("d", strtotime($blog->created));
            $month = date("F", strtotime($blog->created));
            $year = date("Y", strtotime($blog->created));
            $output .= '
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mainblogdiv">
                                <div class="col-md-12 blogdiv">
                                    <a href="' . base_url('blog/' . $blog->link) . '">
                                        <div class="imgdiv">
                                            <img src="' . base_url('assets/img/blog/' . $blog->blogid . '/' . $blog->thumbimg) . '">
                                            <div class="overlay"></div>
                                            
                                        </div>
                                    </a>

                                    <div class="content">
                                        <span class="category">' . $blog->geography . '</span>
                                        <a href="' . base_url('blog/' . $blog->link) . '"><span class="title">' . $blog->title . '</span></a>
                                        <span class="date">' . $day . ' ' . $month . ', ' . $year . '</span>
                                        <p class="cut">' . $blog->short . '</p>
                                        <a href="' . base_url('blog/' . $blog->link) . '"><span class="readmore">read more ></span></a>
                                    </div>
                                </div>
                            </div>';
        }

        echo json_encode($output);
    }


    public function showcomment()
    {

        $this->load->model('Blogs');
        $blogid = $_POST['blogid'];
        $output = '';
        $result_set = $this->Blogs->blogcomment($blogid);

        foreach ($result_set as $blog) {
            $day = date("d", strtotime($blog->created));
            $month = date("F", strtotime($blog->created));
            $year = date("Y", strtotime($blog->created));
            $output .= '<div class="col-md-12 message">
                                        <span class="name">' . $blog->name . '</span>
                                        <span class="date"><i class="fas fa-clock"></i> ' . $month . ' ' . $day . ', ' . $year . '</span>
                                        <p>' . $blog->comment . '</p>
                                    </div>';
        }

        echo json_encode($output);
    }

    public function showcommentcount()
    {

        $this->load->model('Blogs');
        $blogid = $_POST['blogid'];
        $output = '';
        $result_set = $this->Blogs->blogcommentcount($blogid);

        foreach ($result_set as $blog) {
            $output .= '<i class="far fa-comment"></i>' . $blog->countblog . '';
        }

        echo json_encode($output);
    }

    public function showcomment1()
    {

        $this->load->model('Blogs');
        $blogid = $_POST['blogid'];
        $no = $_POST['no'];
        $no = $no + 2;
        $output = '';
        $result_set = $this->Blogs->blogcomment1($blogid, $no);

        foreach ($result_set as $blog) {
            $day = date("d", strtotime($blog->created));
            $month = date("F", strtotime($blog->created));
            $year = date("Y", strtotime($blog->created));
            $output .= '<div class="col-md-12 message">
                                        <span class="name">' . $blog->name . '</span>
                                        <span class="date"><i class="fas fa-clock"></i> ' . $month . ' ' . $day . ', ' . $year . '</span>
                                        <p>' . $blog->comment . '</p>
                                    </div>';
        }

        echo json_encode($output);
    }


    public function filterblog()
    {
        $this->load->model('Blogs');

        // Get filters
        $geography1 = $_POST['geography'];
        $month1 = $_POST['month'];
        $year1 = $_POST['year'];

        // Get the current page number or set to 1 if not present
        $page = isset($_POST['page']) ? $_POST['page'] : 1;
        $limit = 6; // Number of blogs per page
        $offset = ($page - 1) * $limit; // Calculate offset

        // Construct filters
        $geography = $geography1 != '' ? " AND geography LIKE '%$geography1%'" : "";
        $month = $month1 != '' ? " AND MONTH(created)='$month1'" : "";
        $year = $year1 != '' ? " AND YEAR(created)='$year1'" : "";
        $total = "$geography$month$year";

        // Get the total number of filtered blogs for pagination
        $total_blogs = $this->Blogs->count_filtered_blogs($total);
        $total_pages = ceil($total_blogs / $limit);

        // Get filtered blogs with pagination
        $result_set = $this->Blogs->filterblog($total, $limit, $offset);

        // Generate the HTML for the blogs
        $output = '';
        foreach ($result_set as $blog) {
            $day = date("d", strtotime($blog->created));
            $month = date("F", strtotime($blog->created));
            $year = date("Y", strtotime($blog->created));
            $output .= '
                <div class="lg:pr-4 lg:pb-4 lg:basis-1/3">
                    <div class="flex border border-black/15 p-4 flex flex-col gap-6">
                        <img src="' . base_url('assets/img/blog/' . $blog->blogid . '/' . $blog->thumbimg) . '" alt="" />
                        <h2 class="font-outfit font-bold text-sm">' . $blog->title . '</h2>
                        <span class="font-outfit font-light text-sm cut">' . $blog->short . '</span>
                        <div class="border-t border-black/15"></div>
                        <div class="flex justify-between items-center">
                            <div class="font-outfit font-bold text-sm">' . $day . ' ' . $month . ', ' . $year . '</div>
                            <a href="' . base_url('blog/' . $blog->link) . '">
                                <button class="border text-blue-light border-blue-light py-4 px-6 font-outfit font-semibold text-sm transition-all duration-300 hover:bg-blue-light hover:text-white hover:rounded-lg hover:shadow-xl group">Read full blog 
                                <img src="' . base_url('assets/icons/right-arrow.svg') . '" class="w-2 ml-2 inline group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" alt="" /></button>
                            </a>
                        </div>
                    </div>
                </div>';
        }

        $pagination = '';

        if ($page > 1) {
            $pagination .= '<button class="pagination-btn" data-page="1">First</button>';
        }

        if ($page > 1) {
            $pagination .= '<button class="pagination-btn" data-page="' . ($page - 1) . '">Previous</button>';
        }

        for ($i = 1; $i <= $total_pages; $i++) {
            $pagination .= '<button class="pagination-btn" data-page="' . $i . '">' . $i . '</button>';
        }

        if ($page < $total_pages) {
            $pagination .= '<button class="pagination-btn" data-page="' . ($page + 1) . '">Next</button>';
        }

        if ($page < $total_pages) {
            $pagination .= '<button class="pagination-btn" data-page="' . $total_pages . '">Last</button>';
        }

        echo json_encode(['output' => $output, 'pagination' => $pagination]);
    }

    public function filterinsight()
    {
        $this->load->model('Insights');
        $geography1 = $_POST['geography'];
        $month1 = $_POST['month'];
        $year1 = $_POST['year'];
        $page = isset($_POST['page']) ? $_POST['page'] : 1;

        // Define items per page
        $items_per_page_first = 7;
        $items_per_page_rest = 6;

        // Calculate offset based on page number
        if ($page == 1) {
            $items_per_page = $items_per_page_first;
            $offset = 0; // For the first page, start from 0
        } else {
            $items_per_page = $items_per_page_rest;
            $offset = $items_per_page_first + ($page - 2) * $items_per_page_rest;
        }

        // Build query conditions
        $geography = $geography1 != '' ? " AND geography LIKE '%$geography1%'" : "";
        $month = $month1 != '' ? " AND MONTH(created)='$month1'" : "";
        $year = $year1 != '' ? " AND YEAR(created)='$year1'" : "";
        $total = "$geography$month$year";

        // Fetch results with limit and offset
        $result_set = $this->Insights->filterinsight($total, $items_per_page, $offset);
        $total_results = $this->Insights->count_filtered_insights($total);

        // Adjust total pages based on the custom pagination
        $total_pages = ceil(($total_results - $items_per_page_first) / $items_per_page_rest) + 1;

        $output = '';
        $first = '';
        $firstFull = '';

        foreach ($result_set as $iter => $insights) {
            $day = date("d", strtotime($insights->created));
            $month = date("F", strtotime($insights->created));
            $year = date("Y", strtotime($insights->created));

            // Render the first item differently only on the first page
            if ($page == 1 && $iter == 0) {
                $first = '
                <img src="' . base_url('assets/img/insights/' . $insights->insightid . '/' . $insights->thumbimg) . '" class="lg:h-[60vh]" alt="" />
                <div class="flex border border-black/15 lg:flex-row lg:basis-2/3">
                    <div class="bg-blue-light min-w-6"></div>
                    <div class="p-6 flex flex-col gap-6 justify-around">
                        <h2 class="font-crimson font-bold text-base">' . $insights->title . '</h2>
                        <h3 class="font-outfit font-normal text-xs text-gray-500 lg:text-sm">' . $insights->short . '</h3>
                        <div class="flex flex-col gap-6 lg:flex-row lg:justify-between">
                            <h3 class="font-outfit font-medium text-sm text-gray-500 lg:text-sm">' . $day . ' ' . $month . ', ' . $year . '</h3>
                            <a href="' . base_url('insight/' . $insights->link) . '" class="flex gap-4">
                                <span class="font-outfit font-semibold text-xs">View full story</span>
                                <img src="' . base_url('assets/icons/right-arrow-black.svg') . '" class="w-4" alt="" />
                            </a>
                        </div>
                    </div>
                </div>';

                $firstFull = '
                <img src="' . base_url('assets/img/insights/' . $insights->insightid . '/' . $insights->thumbimg) . '" class="w-[30vw]" alt="" />
                <div class="flex border border-black/15 lg:flex-row lg:basis-2/3">
                    <div class="p-6 flex flex-col gap-6 justify-around items-start bg-white text-black">
                        <h2 class="font-crimson font-bold text-base">' . $insights->title . '</h2>
                        <h3 class="font-outfit font-normal text-start text-xs text-gray-500 lg:text-sm">' . $insights->short . '</h3>
                        <div class="flex flex-col gap-6 lg:flex-row w-full lg:justify-between">
                            <h3 class="font-outfit font-medium text-sm text-gray-500 lg:text-sm">' . $day . ' ' . $month . ', ' . $year . '</h3>
                            <a href="' . base_url('insight/' . $insights->link) . '" class="font-outfit font-semibold py-4 px-8 text-xs flex items-center gap-4 lg:gap-8 px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group"><span>View full story</span>
                                <img src="' . base_url('assets/icons/right-arrow.svg') . '" class="inline w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" />
                            </a>
                        </div>
                    </div>
                </div>';
            } else {
                $output .= '
                <div class="flex flex-col">
                <img src="' . base_url('assets/img/insights/' . $insights->insightid . '/' . $insights->thumbimg) . '" class="lg:h-[60vh]" alt="" />
                <div class="flex border border-black/15 lg:flex-row lg:basis-2/3">
                    <div class="bg-blue-light min-w-6"></div>
                    <div class="p-6 flex flex-col gap-10 justify-around">
                        <h2 class="font-outfit font-semibold text-sm lg:text-base">' . $insights->title . '</h2>
                        <span class="font-outfit font-light text-sm cut">' . $insights->short . '</span>
                        <div class="flex flex-row justify-between items-center">
                            <h3 class="font-outfit font-semibold text-xs lg:text-sm">' . $day . ' ' . $month . ', ' . $year . '</h3>
                            <a href="' . base_url('insight/' . $insights->link) . '" class="flex gap-4 font-outfit text-blue-light font-semibold py-4 px-8 text-xs items-center px-16 rounded-lg hover:shadow-lg text-blue-light cursor-pointer group transition-all duration-300 hover:bg-blue-light hover:text-white hover:scale-110 hover:shadow-lg group">
                                <span>View full story</span>
                                <img src="' . base_url('assets/icons/right-arrow.svg') . '" class="w-4 group-hover:[filter:brightness(0)_saturate(100%)_invert(100%)_sepia(0%)_saturate(7500%)_hue-rotate(168deg)_brightness(103%)_contrast(103%)]" alt="" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>';
            }
        }

        // Pagination logic: show 5 page numbers at a time
        $pagination = '';
        if ($total_pages > 1) {
            $pagination .= '<div class="pagination-container">';
            
            // Previous button
            if ($page > 1) {
                $pagination .= '<a href="#" class="pagination-btn" data-page="' . ($page - 1) . '">Previous</a>';
            }

            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);

            // Adjust when the user is near the first or last pages
            if ($page <= 3) {
                $start_page = 1;
                $end_page = min(5, $total_pages);
            } elseif ($page >= $total_pages - 2) {
                $start_page = max(1, $total_pages - 4);
                $end_page = $total_pages;
            }

            // Display the range of pages
            for ($i = $start_page; $i <= $end_page; $i++) {
                $pagination .= '<a href="#" class="pagination-btn ' . ($i == $page ? 'active' : '') . '" data-page="' . $i . '">' . $i . '</a>';
            }

            // Next button
            if ($page < $total_pages) {
                $pagination .= '<a href="#" class="pagination-btn" data-page="' . ($page + 1) . '">Next</a>';
            }

            $pagination .= '</div>';
        }

        $finalOutput = ["output" => $output, "first" => $first, "firstFull" => $firstFull, "pagination" => $pagination];
        echo json_encode($finalOutput);
    }    


    public function addnews()
    {
        $this->load->model('News');
        $title = $_POST['title'];
        $content = $_POST['content'];
        if ($_POST['featuredcontent'] == '') {
            $featuredcontent = '0';
        } else {
            $featuredcontent = $_POST['featuredcontent'];
        }
        $link = $_POST['link'];
        $datetoday = $_POST['datetoday'];
        $previous = $this->News->get_newsid();
        foreach ($previous as $news) {
            $id = $news->id;
        }
        if ($id == '') {
            $id = '1';
        } else {
            $id = $id + 1;
        }
        //        $num = rand(1000,9999);
        //        $key= uniqid();
        $newsid = 'news' . $id;
        date_default_timezone_set('Asia/Kolkata');
        if (!file_exists('assets/img/news/' . $newsid)) {
            mkdir('assets/img/news/' . $newsid, 0777, true);
        }
        $created = date("Y-m-d H:i:s");
        if (!empty($_FILES['pimg']['name'])) {
            $config['upload_path'] = 'assets/img/news/' . $newsid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimg']['name'];
            $config['file_type'] = $_FILES['pimg']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimg')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
            } else {
                $picture = '';
            }
        } else {
            $picture = '';
        }

        if (!empty($_FILES['mimg']['name'])) {
            $config['upload_path'] = 'assets/img/news/' . $newsid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['mimg']['name'];
            $config['file_type'] = $_FILES['mimg']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('mimg')) {
                $uploadData = $this->upload->data();
                $picture2 = $uploadData['file_name'];
            } else {
                $picture2 = '';
            }
        } else {
            $picture2 = '';
        }


        $created = date("Y-m-d H:i:s");

        $sav = array(
            'newsid' => $newsid,
            'title' => $title,
            'uploaded' => $datetoday,
            'featuredcontent' => $featuredcontent,
            'link' => $link,
            'content' => $content,
            'thumbimg' => $picture,
            'menuimg' => $picture2,
            'created' => $created

        );

        if ($this->News->newsdata($sav)) {
            $response['status'] = true;
            $response['message'] = "success";
        } else {
            $response['status'] = false;
            $response['message'] = "error";
        }

        echo json_encode($response);
    }
    public function newsfetch()
    {

        $this->load->model('News');
        $enable = 'enable';
        $disable = 'disable';
        $list = $this->News->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $news) {
            $no++;
            $row = array();
            $row[] = $news->title;

            if ($news->thumbimg)
                $row[] = '<a href="' . base_url('assets/img/news/' . $news->newsid . '/' . $news->thumbimg) . '" target="_blank"><img src="' . base_url('assets/img/news/' . $news->newsid . '/' . $news->thumbimg) . '" style="width:200px;height:200px;" class="img-responsive" /></a>';
            else
                $row[] = '(No photo)';
            if ($news->status == 'enable')
                $row[] = '<a class="btn btn-md btn-success" href="javascript:void(0)" title="Enable" onclick="enable(' . "'" . $disable . "'" . ',' . "'" . $news->newsid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Enable</a>';
            else
                $row[] = '<a class="btn btn-md btn-warning" href="javascript:void(0)" title="Disable" onclick="enable(' . "'" . $enable . "'" . ',' . "'" . $news->newsid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Disable</a>';



            //add html for action
            $row[] = '<a class="btn btn-sm btn-primary" href="javascript:void(0)" title="Edit" onclick="edit_news(' . "'" . $news->newsid . "'" . ')"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
				  <a class="btn btn-sm btn-danger" href="javascript:void(0)" title="Delete" onclick="deletenews(' . "'" . $news->newsid . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->News->count_all(),
            "recordsFiltered" => $this->News->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }
    public function newsstatus()
    {
        $this->load->model('News');
        $status = $_POST['status'];
        $newsid = $_POST['newsid'];
        $this->News->newsstatus($newsid, $status);
        echo 'yes';
    }
    public function fetchnewsdata($id)
    {
        $this->load->model('News');
        $data = $this->News->newsbyid($id);
        echo json_encode($data);
    }
    public function updatenews()
    {
        $this->load->model('News');
        $title = $_POST['title1'];
        $newsid = $_POST['newsid'];
        if ($_POST['featuredcontent1'] == '') {
            $featuredcontent = '0';
        } else {
            $featuredcontent = $_POST['featuredcontent1'];
        }
        $img1 = $_POST['img1'];
        $img11 = $_POST['img11'];
        $content1 = $_POST['content1'];
        $link1 = $_POST['link1'];
        date_default_timezone_set('Asia/Kolkata');
        $created = date("Y-m-d H:i:s");
        $save = array(
            'title' => $title,
            'content' => $content1,
            'featuredcontent' => $featuredcontent,
            'link' => $link1,
            'created' => $created
        );
        if (!empty($_FILES['pimg1']['name'])) {
            $config['upload_path'] = 'assets/img/news/' . $newsid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['pimg1']['name'];
            $config['file_type'] = $_FILES['pimg1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('pimg1')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
                $sav = array(

                    'thumbimg' => $picture,
                    'created' => $created

                );
                //unlink('assets/img/news/' . $newsid . '/' . $img1);
            } else {
                $picture = '';
                $sav = array(
                    'thumbimg' => $img1,
                );
            }
        } else {
            $picture = '';
            $sav = array(
                'thumbimg' => $img1,
            );
        }


        if (!empty($_FILES['mimg1']['name'])) {
            $config['upload_path'] = 'assets/img/news/' . $newsid;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['mimg1']['name'];
            $config['file_type'] = $_FILES['mimg1']['type'];
            $config['detect_mime'] = false;
            $config['overwrite'] = true;
            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('mimg1')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
                $sav1 = array(

                    'menuimg' => $picture,
                    'created' => $created

                );
                //unlink('assets/img/news/' . $newsid . '/' . $img11);
            } else {
                $picture = '';
                $sav1 = array(
                    'menuimg' => $img11,
                );
            }
        } else {
            $picture = '';
            $sav1 = array(
                'menuimg' => $img11,
            );
        }




        $this->News->newscontent($save, $newsid);
        $this->News->newsimg($sav, $newsid);
        $this->News->newsimg($sav1, $newsid);
        echo json_encode(array("status" => TRUE));
    }

    public function deletenews()
    {
        $this->load->model('News');
        $newsid = $_POST['newsid'];
        $this->News->deletenews($newsid);
        echo 'yes';
        $dirname = 'assets/img/news/' . $newsid;
        if (is_dir($dirname))

            $dir_handle = opendir($dirname);
        if (!$dir_handle)
            return false;
        while ($file = readdir($dir_handle)) {
            if ($file != "." && $file != "..") {
                if (!is_dir($dirname . "/" . $file))
                    unlink($dirname . "/" . $file);
                else
                    delete_directory($dirname . '/' . $file);
            }
        }
        closedir($dir_handle);
        rmdir($dirname);
    }
    public function insightsload()
    {
        $response = array();
        $this->load->model('Login');
        $response = $this->Login->insightsload();
        echo json_encode($response);
    }


    public function fetchallcomment()
    {

        $this->load->model('Blogcomments');
        $blogid = $this->uri->segment(3);
        $enable = 'approved';
        $disable = 'pending';
        $list = $this->Blogcomments->get_datatables($blogid);
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $blog) {
            $no++;
            $row = array();
            $row[] = $blog->name;
            $row[] = $blog->email;
            $row[] = $blog->comment;


            if ($blog->status == 'approved')
                $row[] = '<a class="btn btn-md btn-success" href="javascript:void(0)" title="Enable" onclick="enable(' . "'" . $disable . "'" . ',' . "'" . $blog->blogid . "'" . ',' . "'" . $blog->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Approved</a>';
            else
                $row[] = '<a class="btn btn-md btn-warning" href="javascript:void(0)" title="Disable" onclick="enable(' . "'" . $enable . "'" . ',' . "'" . $blog->blogid . "'" . ',' . "'" . $blog->id . "'" . ')"><i class="glyphicon glyphicon-pencil"></i>Pending</a>';



            //add html for action
            $row[] = ' <a class="btn btn-md btn-danger" href="javascript:void(0)" title="Delete" onclick="deletecomment(' . "'" . $blog->blogid . "'" . ',' . "'" . $blog->id . "'" . ')"><i class="glyphicon glyphicon-trash"></i> Delete</a>';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Blogcomments->count_all(),
            "recordsFiltered" => $this->Blogcomments->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }


    public function newsletterfetch()
    {

        $this->load->model('Newsletter');
        $list = $this->Newsletter->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $newsletter) {
            $no++;
            $row = array();
            $row[] = $newsletter->email;
            $row[] = $newsletter->created;


            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Newsletter->count_all(),
            "recordsFiltered" => $this->Newsletter->count_filtered(),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
    }



    public function newsletterfooter()
    {
        $this->load->model('Insights');
        $email = $_POST['footeremail'];
        date_default_timezone_set('Asia/Kolkata');
        $created = date("Y-m-d H:i:s");
        $save = array(

            'email' => $email,
            'created' => $created

        );
        if ($this->Insights->newsletterfooter($save)) {
            echo 'yes';
        } else {
            echo 'no';
        }
    }

    public function newslettermodal()
    {
        $this->load->model('Insights');
        $email = $_POST['modalemail'];
        date_default_timezone_set('Asia/Kolkata');
        $created = date("Y-m-d H:i:s");
        $save = array(

            'email' => $email,
            'created' => $created

        );
        if ($this->Insights->newsletterfooter($save)) {
            echo 'yes';
        } else {
            echo 'no';
        }
    }


    public function addcomment()
    {
        $this->load->model('Blogs');
        $comment = $_POST['comment'];
        $name = $_POST['fname'];
        $blogid = $_POST['blogid'];
        $email = $_POST['email'];
        date_default_timezone_set('Asia/Kolkata');
        $created = date("Y-m-d H:i:s");
        $save = array(

            'blogid' => $blogid,
            'name' => $name,
            'email' => $email,
            'comment' => $comment,
            'created' => $created

        );
        if ($this->Blogs->addcomment($save)) {
            echo 'yes';
        } else {
            echo 'no';
        }
    }

    public function careermail()
    {
        $this->load->model('Login');
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $experience = $_POST['experience'];
        $qualification = $_POST['qualification'];
        $key = uniqid();

        if (!empty($_FILES['cv']['name'])) {
            $config['upload_path'] = 'assets/img/pdf/';
            $config['allowed_types'] = 'pdf|doc|jpg|jpeg|png|gif';
            $config['file_name'] = $key;

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('cv')) {
                $uploadData = $this->upload->data();
                $picture = $uploadData['file_name'];
            } else {
                $picture = '';
            }
        }
        $to = 'info@waterandshark.com';

        //sender
        $from = $email;
        $fromName = $fname . '' . $lname;

        //email subject
        $subject = 'Career form';


        //attachment file path
        $file = "assets/img/pdf/" . $picture;

        //email body content
        $htmlContent = '<p>Name: ' . $fname . ' ' . $lname . '</p><br>
                <p>Email: ' . $email . '</p><br>
                <p>Phone number: ' . $phone . '</p><br>
                <p>Qualification: ' . $qualification . '</p><br>
                <p>Experience: ' . $experience . '</p><br>
                   ';

        //header for sender info
        $headers = "From: $fromName" . " <" . $from . ">";

        //boundary 
        $semi_rand = md5(time());
        $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";

        //headers for attachment 
        $headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\"";

        //multipart boundary 
        $message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
            "Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n";

        //preparing attachment
        if (!empty($file) > 0) {
            if (is_file($file)) {
                $message .= "--{$mime_boundary}\n";
                $fp = @fopen($file, "rb");
                $data = @fread($fp, filesize($file));

                @fclose($fp);
                $data = chunk_split(base64_encode($data));
                $message .= "Content-Type: application/octet-stream; name=\"" . basename($file) . "\"\n" .
                    "Content-Description: " . basename($file) . "\n" .
                    "Content-Disposition: attachment;\n" . " filename=\"" . basename($file) . "\"; size=" . filesize($file) . ";\n" .
                    "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
            }
        }
        $message .= "--{$mime_boundary}--";
        $returnpath = "-f" . $from;

        //send email
        $mail = @mail($to, $subject, $message, $headers, $returnpath);
        //unlink('assets/img/pdf/' . $picture);
        echo 'yes';
    }

    public function contactmail()
    {
        $this->load->model('Login');
        // $title = $_POST['title'];
        // $fname = $_POST['fname'];
        // $lname = $_POST['lname'];
        // $howcan = $_POST['howcan'];
        // $companyname = $_POST['companyname'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $message = $_POST['message'];
        $to = "<watercjt@waterandshark.com>";
        $subject = "Contact form";
        $message = "<html>

<head>
    <title>Waterandshark</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0 '>
    <meta name='format-detection' content='telephone=no'>
</head>
<body>

            <p>Name : $name.</p>
            <p>Contact no: $phone</p>
            <p>Email id: $email</p>
            <p>Message: $message</p>
            
</body>
</html>";

        // Always set content-type when sending HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers .= 'From: <' . $to . '>' . "\r\n";
        $headers .= 'Cc: watercjt@waterandshark.com' . "\r\n";

        $result = mail($to, $subject, $message, $headers);
        if ($result == true) {
            echo 'yes';
        } else {
            echo 'no';
        }
    }

    public function memberfirmmail()
    {
        $this->load->model('Login');
        $fname = $_POST['fname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $geography = $_POST['geography'];
        $to = "info@waterandshark.com";
        $subject = "Become our member firm";
        $message = "<html>

<head>
    <title>Waterandshark</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0 '>
    <meta name='format-detection' content='telephone=no'>
</head>
<body>
            <p>Name : $fname</p>
            <p>Contact no: $phone</p>
            <p>Email id: $email</p>
            <p>Country: $geography</p>
            
</body>
</html>";

        // Always set content-type when sending HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers .= 'From: <' . $email . '>' . "\r\n";
        $headers .= 'Cc: info@waterandshark.com' . "\r\n";

        mail($to, $subject, $message, $headers);
        echo 'yes';
    }
}
