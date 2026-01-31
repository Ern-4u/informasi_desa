<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ModelSetting;
use App\Models\ModelProdi;
use App\Models\ModelBerita;
use App\Models\ModelLembaga;

class Home extends BaseController
{
    
    protected $ModelSetting;
    protected $ModelProdi;
    protected $ModelBerita;
    protected $ModelLembaga;
    
    
    public function __construct()
    {
        helper(['form', 'text']);
        $this->ModelSetting = new ModelSetting();
        $this->ModelProdi = new ModelProdi();
        $this->ModelBerita = new ModelBerita();
        $this->ModelLembaga = new ModelLembaga();
    }
    public function index()
    {
       $berita = $this->ModelBerita->orderBy('created_at', 'DESC')->findAll(3);
       $lembaga = $this->ModelLembaga->findAll(6);

        $data = [
            'berita' => $berita,
            'lembaga' => $lembaga,
            'setting' => $this->ModelSetting->DataDesa(),
        ];

        return view('index', $data);
    }

    public function detail($id_berita)
    {
        $berita = $this->ModelBerita->getDataById($id_berita);
        if (!$berita) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Berita tidak ditemukan');
        }

        $data = [
            'detail' => $berita,
        ];

        return view('index', $data);
    }
    

}
