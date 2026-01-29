<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelBerita;

class Berita extends BaseController
{
    protected $ModelBerita;

    public function __construct()
    {
        helper(['form', 'text']);
        $this->ModelBerita = new ModelBerita();
    }
    public function index()
    {
        $data = [
            'judul' => 'Berita',
            'page' => 'frontend/berita/v_index',
            'berita' => $this->ModelBerita->orderBy('created_at', 'DESC')->findAll(),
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
        ];

        return view('front/berita/v_detail', $data);
    }
}
