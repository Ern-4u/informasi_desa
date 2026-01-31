<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelSetting extends Model
{
    protected $table = 'tbl_desa';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'logo_desa',
        'header',
        'nama_desa',
        'foto_desa',
        'alamat',
        'operasional',
        'no_telp',
        'email',
        'instagram',
        'facebook',
        'twiter',
        'linkedin',
        'youtube',
        'foto_kades',
        'nama_kades',
        'sambutan',
        'visi',
        'misi',
        'organisasi',
        
    ];

    public function DataDesa()
    {
        return $this->db->table('tbl_desa')->where('id','1')->get()->getRowArray();
    }

}
