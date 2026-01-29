<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelLembaga extends Model
{
    protected $table = 'tbl_lembaga';
    protected $primaryKey = 'id_lembaga';

    public function allData()
    {
        return $this->db->table('tbl_lembaga')->get()->getResultArray();
    }

    public function getDataById($id_lembaga)
    {
        return $this->db->table('tbl_lembaga')
                        ->where('id_lembaga', $id_lembaga)
                        ->get()
                        ->getRowArray();
    }

    public function insertData($data)
    {
        $this->db->table('tbl_lembaga')->insert($data);
    }

    public function updateData($data)
    {
        $this->db->table('tbl_lembaga')->where('id_lembaga', $data['id_lembaga'])->update($data);
    }

    public function deleteData($data)
    {
        $this->db->table('tbl_lembaga')->where('id_lembaga', $data['id_lembaga'])->delete($data);
    }

}
