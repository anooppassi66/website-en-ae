<?php
class Login extends CI_Model
{
    public function fetchoneinsight()
    {
        $query = $this->db->query("SELECT * FROM `insights` where status='enable' and featuredcontent='1' order by created DESC;");
        return $query;
    }
    public function fetchoneblog()
    {
        $query = $this->db->query("SELECT * FROM `blogs` where status='enable' and featuredcontent='1' order by created DESC;");
        return $query;
    }
    public function fetchonenews()
    {
        $query = $this->db->query("SELECT * FROM `news` where status='enable' and featuredcontent='1' order by created DESC;");
        return $query;
    }
    public function fetchinsighthomepage()
    {
        $query = $this->db->query("SELECT * FROM `insights` where status='enable' order by created DESC LIMIT 3;");
        return $query;
    }
    public function fetchbloghomepage()
    {
        $query = $this->db->query("SELECT * FROM `blogs` where status='enable' order by created DESC LIMIT 3;");
        return $query;
    }
    public function fetchnavnews()
    {
        $query = $this->db->query("SELECT * FROM `news` where status='enable' order by created DESC LIMIT 2;");
        return $query;
    }

    public function fetchkeypeople() {
        $query = $this->db->query("SELECT * FROM `people` where status='enable';");
        return $query->result();
    }

    public function fetchoffices() {
        $query = $this->db->query("SELECT * FROM `offices` where status='enable';");
        return $query->result();
    }
    public function fetchnavinsight()
    {
        $query = $this->db->query("SELECT * FROM `insights` where status='enable' AND insightid='insight17';");
        return $query;
    }
    public function fetchnavinsight1()
    {
        $query = $this->db->query("SELECT * FROM `insights` where status='enable' order by created DESC LIMIT 2;");
        return $query;
    }
    public function fetchnavblog()
    {
        $query = $this->db->query("SELECT * FROM `blogs` where status='enable' order by created DESC LIMIT 2;");
        return $query;
    }

    public function fetchnavblog1()
    {
        $query = $this->db->query("SELECT * FROM `blogs` where status='enable' order by created DESC LIMIT 1;");
        return $query;
    }
    public function insightsall()
    {
        $query = $this->db->query("SELECT * FROM `insights` where status='enable' order by created DESC;");
        return $query;
    }
    public function insightsview($i)
    {
        $query = $this->db->query("SELECT * FROM `insights` where link='$i';");
        return $query;
    }
    public function blogsall()
    {
        $query = $this->db->query("SELECT * FROM `blogs` where status='enable' order by created DESC;");
        return $query;
    }
    public function blogview($i)
    {
        $query = $this->db->query("SELECT * FROM `blogs` where link='$i';");
        return $query->result()[0];
    }

    public function careersall()
    {
        $query = $this->db->query("SELECT * FROM `careers` where status='enable';");
        return $query->result();
    }
    public function careerview($i)
    {
        $query = $this->db->query("SELECT * FROM `careers` where link='$i';");
        return $query->result();
    }
    public function blogrecent()
    {
        $query = $this->db->query("SELECT * FROM `blogs` where status='enable' order by created DESC LIMIT 5;");
        return $query;
    }

    public function fetchmainservices()
    {
        $query = $this->db->query("SELECT * FROM services s left join sub_services ss on s.service_id=ss.service_id;");
        $result = $query->result();
        $arr = array();

        foreach ($result as $key => $item) {
            if (!$arr[$item->service]) {
                $arr[$item->service] = [];
            }
            array_push($arr[$item->service], $item);
        }

        $query2 = $this->db->query("WITH RankedBlogs AS (
            SELECT b.blogid, b.title, b.menuimg, b.coverimg,b.thumbimg, b.short, b.link, b.services,b.created,
                   ROW_NUMBER() OVER (PARTITION BY b.services ORDER BY b.created DESC) AS rn
            FROM blogs b
        )
        SELECT s.service, s.service_display_name,
               CASE 
                   WHEN COUNT(rb.blogid) > 0 THEN
                       JSON_ARRAYAGG(
                           JSON_OBJECT(
                               'blogid', rb.blogid,
                               'title', rb.title,
                               'menuimg', rb.menuimg,
                               'coverimg', rb.coverimg,
                               'thumbimg', rb.thumbimg,
                               'short', rb.short,
                               'link', rb.link,
                               'created',rb.created
                           )
                       )
                   ELSE
                       NULL
               END AS mapped_blogs
        FROM services s
        LEFT JOIN RankedBlogs rb ON FIND_IN_SET(s.service, rb.services) > 0 AND rb.rn <= 2
        GROUP BY s.service, s.service_display_name;");


        $result2 = $query2->result();

        foreach ($result2 as $key => $value) {
            $blogutf=iconv('UTF-8', 'UTF-8//IGNORE', utf8_encode($value->mapped_blogs));
            $arr[$value->service][0]->blogs = json_decode($blogutf);
        }

        return $arr;
    }
    public function fetchmainservice($service)
    {
        $query = $this->db->query("SELECT s.*, ss.sub_service_display_name, ss.sub_service, ss.sub_service_short_text FROM services s left join sub_services ss on s.service_id=ss.service_id where s.service ='" . $service . "'");
        $result = $query->result();
        $arr = array();

        foreach ($result as $key => $item) {
            if (!$arr[$item->service]) {
                $arr[$item->service] = [];
            }
            array_push($arr[$item->service], $item);
        }

        $query2 = $this->db->query("WITH RankedBlogs AS (
            SELECT b.blogid, b.title, b.menuimg, b.coverimg,b.thumbimg, b.short, b.link, b.services,b.created,
                   ROW_NUMBER() OVER (PARTITION BY b.services ORDER BY b.created DESC) AS rn
            FROM blogs b
        )
        SELECT s.service, s.service_display_name,
               CASE 
                   WHEN COUNT(rb.blogid) > 0 THEN
                       JSON_ARRAYAGG(
                           JSON_OBJECT(
                               'blogid', rb.blogid,
                               'title', rb.title,
                               'menuimg', rb.menuimg,
                               'coverimg', rb.coverimg,
                               'thumbimg', rb.thumbimg,
                               'short', rb.short,
                               'link', rb.link,
                               'created',rb.created
                           )
                       )
                   ELSE
                       NULL
               END AS mapped_blogs
        FROM services s
        LEFT JOIN RankedBlogs rb ON FIND_IN_SET(s.service, rb.services) > 0 AND rb.rn <= 2
        GROUP BY s.service, s.service_display_name;");


        $result2 = $query2->result();
        foreach ($result2 as $key => $value) {
            if ($service == $value->service && $value->mapped_blogs) {
                $blogutf=iconv('UTF-8', 'UTF-8//IGNORE', utf8_encode($value->mapped_blogs));
            $arr[$value->service][0]->blogs = json_decode($blogutf);
            }
        }


        return $arr;
    }

    public function fetchsubservice($service)
    {
        $query = $this->db->query("SELECT * FROM sub_services s where s.sub_service ='" . $service . "'");
        $result = $query->result();
        return $result;
    }

    public function fetchallindustries()
    {
        $query = $this->db->query("SELECT * FROM industries");
        $result = $query->result();
        return $result;
    }

    public function fetchindustry($industry)
    {
        $query = $this->db->query("SELECT * FROM industries i where i.industry ='" . $industry . "'");
        $result = $query->result();
        return $result;
    }
    public function newsall()
    {
        $query = $this->db->query("SELECT * FROM `news` where status='enable' order by created DESC;");
        return $query;
    }

    public function insightsload()
    {
        $query = $this->db->query('SELECT * from insights');
        return $query->result_array();
    }
    public function banner()
    {
        $query = $this->db->query("SELECT * FROM `banner` where enable='enable' order by addon DESC;");
        return $query;
    }
    public function homebannerfetch()
    {
        $query = $this->db->query("SELECT * FROM `banner` where enable='enable'  order by addon ASC LIMIT 1;");
        return $query;
    }
    public function homebannerfetch1()
    {
        //             SELECT * FROM banner limit 10 OFFSET 1;
        $query = $this->db->query("SELECT * FROM banner where  enable='enable' order by addon ASC limit 10 OFFSET 1 ;");
        return $query;
    }
    function album()
    {
        $query = $this->db->query("SELECT * FROM album,albumimg where album.albumid=albumimg.albumid and albumimg.coverimg='1' and album.albumstatus='enable' order by album.created DESC;");
        return $query;
    }
    function albumcover($pid)
    {
        $query = $this->db->query("SELECT * FROM album,albumimg where album.albumid=albumimg.albumid and albumimg.coverimg='1' and album.albumstatus='enable' and album.albumid='$pid';");
        return $query;
    }
    function albumextra($pid)
    {
        $query = $this->db->query("SELECT * FROM album,albumimg where album.albumid=albumimg.albumid and albumimg.coverimg='0' and album.albumstatus='enable' and album.albumid='$pid';");
        return $query;
    }
}
