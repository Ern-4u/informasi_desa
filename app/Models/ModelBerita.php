<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelBerita extends Model
{
    protected $table      = 'tbl_berita';
    protected $primaryKey = 'id_berita';
    protected $allowedFields = [
        'judul_berita',
        'deskripsi',
        'tgl_postingan',
        'foto',
    ];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';
    public function allData()
    {
        return $this->db->table('tbl_berita')->get()->getResultArray();
    }

    public function getDataById($id_berita)
    {
        return $this->db->table('tbl_berita')
                        ->where('id_berita', $id_berita)
                        ->get()
                        ->getRowArray();
    }

    public function insertData($data)
    {
        $this->insert($data);
    }

    public function updateData($data)
    {
        $this->update($data['id_berita'], $data);
    }

    public function deleteData($data)
    {
        $this->delete($data['id_berita']);
    }

    // / Ambil kegiatan hari ini
    public function getHariIni()
    {
        return $this->where('tanggal', date('Y-m-d'))->findAll();
    }

    // Filter rentang tanggal
    public function getByRangeTanggal($mulai, $sampai)
    {
        return $this->where('tanggal >=', $mulai)
                    ->where('tanggal <=', $sampai)
                    ->findAll();
    }

}
