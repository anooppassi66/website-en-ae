<?php
class Insights extends CI_Model
{
    var $table = 'insights';
    var $column_order = array('title', null, 'status', null); //set column field database for datatable orderable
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

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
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
    public function insightbyid($id)
    {
        $this->db->from($this->table);
        $this->db->where('insightid', $id);
        $query = $this->db->get();

        return $query->row();
    }

    function insightstatus($insightid, $status)
    {
        $query = $this->db->query("UPDATE insights SET status='$status' where insightid='$insightid'");
        return $query;
    }
    public function insightdata($data)
    { {
            $this->db->insert('insights', $data);
            $query = $this->db->insert_id();
        }
        return $query;

    }

    public function add_userdata($userArray)
    {
        $query = $this->db->insert('insight_user_data', $userArray);
        return $query;
    }

    public function allinsightdata()
    {
        $query = $this->db->query("SELECT * FROM `insight_user_data` order by id DESC;");
        return $query;
    }

    public function insightcontent($save, $insightid)
    { {

            $this->db->where('insightid', $insightid);
            $this->db->update('insights', $save);
            $query = $this->db->insert_id();
        }
        return $query;

    }
    public function insightimg($sav, $insightid)
    { {

            $this->db->where('insightid', $insightid);
            $this->db->update('insights', $sav);
            $query = $this->db->insert_id();
        }
        return $query;

    }
    public function insightthumbimg($sav5, $insightid)
    { {

            $this->db->where('insightid', $insightid);
            $this->db->update('insights', $sav5);
            $query = $this->db->insert_id();
        }
        return $query;

    }
    public function insightimg1($sav1, $insightid)
    { {
            $this->db->where('insightid', $insightid);
            $this->db->update('insights', $sav1);

            $query = $this->db->insert_id();
        }
        return $query;

    }
    public function insightpdf1($sav2, $insightid)
    { {
            $this->db->where('insightid', $insightid);
            $this->db->update('insights', $sav2);

            $query = $this->db->insert_id();
        }
        return $query;

    }
    public function deleteinsight($insightid)
    {
        $query = $this->db->query("DELETE FROM insights where insightid='$insightid';");
        return $query;
    }
    public function get_insightid()
    {
        $query = $this->db->query("SELECT * FROM insights ORDER BY id DESC LIMIT 1;");
        return $query->result();
    }
    public function newsletterfooter($data)
    { {
            $this->db->insert('newsletter', $data);
            $query = $this->db->insert_id();
        }
        return $query;

    }

    public function insightallfetch()
    {
        $query = $this->db->query("SELECT * FROM insights where status='enable' ORDER BY created DESC;");
        return $query->result();
    }
    public function filterinsight($total, $limit, $offset)
    {
        $query = $this->db->query("SELECT * FROM insights WHERE status='enable' $total ORDER BY created DESC LIMIT $limit OFFSET $offset;");
        return $query->result();
    }

    public function count_filtered_insights($total)
    {
        $query = $this->db->query("SELECT COUNT(*) as count FROM insights WHERE status='enable' $total;");
        return $query->row()->count;
    }
}
?>