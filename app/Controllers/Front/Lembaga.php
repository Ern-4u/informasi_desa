<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelLembaga;

class Lembaga extends BaseController
{
    protected $ModelLembaga;
    public function __construct()
    {
        helper(['form', 'text']);
        $this->ModelLembaga = new ModelLembaga();
    }
    public function index()
    {
        $data = [
            'judul' => 'Lembaga Desa',
            'lembaga' => $this->ModelLembaga->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('front/lembaga/v_index', $data);
    }

    public function detail($id_lembaga)
    {
        $lembaga = $this->ModelLembaga->getDataById($id_lembaga);
        if (!$lembaga) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Lembaga tidak ditemukan');
        }

        $data = [
            'judul' => 'Detail Lembaga',
            'detail' => $lembaga,
        ];

        return view('front/lembaga/v_detail', $data);
    }
}
