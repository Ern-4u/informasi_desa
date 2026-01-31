<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelBerita;
use App\Models\ModelSetting;

class Berita extends BaseController
{
    protected $ModelBerita;
    protected $ModelSetting;


    public function __construct()
    {
        helper(['form', 'text']);
        $this->ModelBerita = new ModelBerita();
        $this->ModelSetting = new ModelSetting();
    }
    public function index()
    {
        // Pagination: show 6 berita per page
        $perPage = 6;
        $berita = $this->ModelBerita->orderBy('created_at', 'DESC')->paginate($perPage);

        $data = [
            'judul' => 'Berita',
            'page' => 'frontend/berita/v_index',
            'berita' => $berita,
            'pager' => $this->ModelBerita->pager,
            'setting' => $this->ModelSetting->DataDesa() ?? []
        ];
        return view('front/berita/v_index', $data);
    }

    public function detail($id_berita)
    {
        $berita = $this->ModelBerita->getDataById($id_berita);
        if (!$berita) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Berita tidak ditemukan');
        }

        $data = [
            'judul' => 'Detail Berita',
            'detail' => $berita,
            'setting' => $this->ModelSetting->DataDesa() ?? []
        ];

        return view('front/berita/v_detail', $data);
    }
}
