<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Paket_model extends CI_Model {
    const TABLE = 'pakets';
    public static $status = array('Pending', 'Diproses', 'Selesai');

    public function get_all()             { return $this->db->order_by('id', 'DESC')->get(self::TABLE)->result_array(); }
    public function get($id)              { return $this->db->get_where(self::TABLE, array('id' => (int) $id))->row_array(); }
    public function insert(array $d)      { $d['created_at'] = date('Y-m-d H:i:s'); return $this->db->insert(self::TABLE, $d); }
    public function update($id, array $d) { return $this->db->where('id', (int) $id)->update(self::TABLE, $d); }
    public function delete($id)           { return $this->db->delete(self::TABLE, array('id' => (int) $id)); }

    public function generate_resi()
    {
        do {
            $resi = 'NXP'.date('ymd').str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT);
        } while ($this->db->where('no_resi', $resi)->count_all_results(self::TABLE) > 0);
        return $resi;
    }
}
