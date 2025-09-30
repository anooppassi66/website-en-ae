<?php
class Blogs extends CI_Model
{
  var $table = 'blogs';
  var $column_order = array('title', 'status', null); //set column field database for datatable orderable
  var $column_search = array('title', 'status'); //set column field database for datatable searchable just firstname , lastname , address are searchable
  var $order = array('id' => 'desc'); // default order 


  private function _get_datatables_query()
  {

    $this->db->from($this->table);

    $i = 0;

    foreach ($this->column_search as $item) // loop column 
    {
      if ($_POST['search']['value']) // if datatable send POST for search
      {

        if ($i === 0) // first loop
        {
          $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
          $this->db->like($item, $_POST['search']['value']);
        } else {
          $this->db->or_like($item, $_POST['search']['value']);
        }

        if (count($this->column_search) - 1 == $i) //last loop
          $this->db->group_end(); //close bracket
      }
      $i++;
    }

    if (isset ($_POST['order'])) // here order processing
    {
      $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
    } else if (isset ($this->order)) {
      $order = $this->order;
      $this->db->order_by(key($order), $order[key($order)]);
    }
  }

  function get_datatables()
  {
    $this->_get_datatables_query();
    if ($_POST['length'] != -1)
      $this->db->limit($_POST['length'], $_POST['start']);
    $query = $this->db->get();
    return $query->result();
  }

  function count_filtered()
  {
    $this->_get_datatables_query();
    $query = $this->db->get();
    return $query->num_rows();
  }

  public function count_all()
  {
    $this->db->from($this->table);
    return $this->db->count_all_results();
  }
  public function blogbyid($id)
  {
    $this->db->from($this->table);
    $this->db->where('blogid', $id);
    $query = $this->db->get();

    return $query->row();
  }

  function blogstatus($blogid, $status)
  {
    $query = $this->db->query("UPDATE blogs SET status='$status' where blogid='$blogid'");
    return $query;
  }
  public function blogdata($data)
  { {
      $this->db->insert('blogs', $data);
      $query = $this->db->insert_id();
    }
    return $query;

  }


  public function blogcontent($save, $blogid)
  { {

      $this->db->where('blogid', $blogid);
      $this->db->update('blogs', $save);
      $query = $this->db->insert_id();
    }
    return $query;

  }
  public function blogimg($sav, $blogid)
  { {

      $this->db->where('blogid', $blogid);
      $this->db->update('blogs', $sav);
      $query = $this->db->insert_id();
    }
    return $query;

  }
  public function blogimg1($sav1, $blogid)
  { {
      $this->db->where('blogid', $blogid);
      $this->db->update('blogs', $sav1);

      $query = $this->db->insert_id();
    }
    return $query;

  }

  public function blogimg2($sav2, $blogid)
  { {
      $this->db->where('blogid', $blogid);
      $this->db->update('blogs', $sav2);

      $query = $this->db->insert_id();
    }
    return $query;

  }
  public function getcount($blogid)
  {
    $query = $this->db->query("SELECT COUNT(id) as countblog FROM `blogcomment` where blogid='$blogid' and status='pending';");
    return $query->result();
  }
  public function deleteblog($blogid)
  {
    $query = $this->db->query("DELETE FROM blogs where blogid='$blogid';");
    return $query;
  }
  public function get_blogid()
  {
    $query = $this->db->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 1;");
    return $query->result();
  }
  public function blogallfetch()
  {
    $query = $this->db->query("SELECT * FROM blogs where status='enable' ORDER BY created DESC;");
    return $query->result();
  }
  public function filterblog($total, $limit, $offset)
  {
      $query = $this->db->query("SELECT * FROM blogs WHERE status='enable' $total ORDER BY created DESC LIMIT $limit OFFSET $offset;");
      return $query->result();
  }

  public function count_filtered_blogs($total)
  {
      $query = $this->db->query("SELECT COUNT(*) as total FROM blogs WHERE status='enable' $total;");
      return $query->row()->total;
  }
  public function blogcomment($blogid)
  {
    $query = $this->db->query("SELECT * FROM blogcomment where status='approved' and blogid='$blogid' ORDER BY created DESC LIMIT 2;");
    return $query->result();
  }
  public function blogcomment1($blogid, $no)
  {
    $query = $this->db->query("SELECT * FROM blogcomment where status='approved' and blogid='$blogid' ORDER BY created DESC LIMIT $no;");
    return $query->result();
  }

  public function blogcommentcount($blogid)
  {
    $query = $this->db->query("SELECT COUNT(id) as countblog FROM blogcomment where status='approved' and blogid='$blogid';");
    return $query->result();
  }
  public function addcomment($data)
  { {
      $this->db->insert('blogcomment', $data);
      $query = $this->db->insert_id();
    }
    return $query;

  }
}
?>