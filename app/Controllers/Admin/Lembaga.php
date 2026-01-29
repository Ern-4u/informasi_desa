<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelLembaga;

class Lembaga extends BaseController
{
    protected $ModelLembaga;

    // Validation Rules
    protected $LembagaInsertRules = [
        'nama_lembaga' => 'required|string|min_length[3]|max_length[100]|is_unique[tbl_lembaga.nama_lembaga]',
        'deskripsi_lembaga' => 'required',
        'nama_ketua' => 'required',
        'periode_ketua' => 'required',
        'foto_lembaga' => 'uploaded[foto_lembaga]|mime_in[foto_lembaga,image/jpg,image/jpeg,image/gif,image/png]|max_size[foto_lembaga,5120]',
    ];

    protected $LembagaInsertMessages = [
        'nama_lembaga' => [
            'required'   => 'Nama Lembaga harus diisi',
            'string'     => 'Nama Lembaga harus berupa teks',
            'min_length' => 'Nama Lembaga minimal 3 karakter',
            'max_length' => 'Nama Lembaga maksimal 100 karakter',
            'is_unique'  => 'Nama Lembaga sudah terdaftar',
        ],
        'deskripsi_lembaga' => [
            'required'   => 'Deskripsi Lembaga harus diisi',
        ],
        'nama_ketua' => [
            'required'   => 'Nama Ketua harus diisi',
        ],
        'periode_ketua' => [
            'required'   => 'Periode Ketua harus diisi',
        ],
        'foto_lembaga' => [
            'uploaded'  => 'Foto Lembaga harus diupload',
            'mime_in'   => 'Foto harus berformat JPG, JPEG, GIF, atau PNG',
            'max_size'  => 'Ukuran foto maksimal 5MB',
        ],
    ];
       
    

    protected $LembagaUpdateRules = [
        'nama_lembaga' => 'required|string|min_length[3]|max_length[100]',
        'deskripsi_lembaga' => 'required',
        'nama_ketua' => 'required',
        'periode_ketua' => 'required',
        'foto_lembaga' => 'mime_in[foto_lembaga,image/jpg,image/jpeg,image/gif,image/png]|max_size[foto_lembaga,5120]',
    ];

    protected $LembagaUpdateMessages = [
        'nama_lembaga' => [
            'required'   => 'Nama Lembaga harus diisi',
            'string'     => 'Nama Lembaga harus berupa teks',
            'min_length' => 'Nama Lembaga minimal 3 karakter',
            'max_length' => 'Nama Lembaga maksimal 100 karakter',
        ],
        'deskripsi_lembaga' => [
            'required'   => 'Deskripsi Lembaga harus diisi',
        ],
        'nama_ketua' => [
            'required'   => 'Nama Ketua harus diisi',
        ],
        'periode_ketua' => [
            'required'   => 'Periode Ketua harus diisi',
        ],
        'foto_lembaga' => [
            'mime_in'   => 'Foto harus berformat JPG, JPEG, GIF, atau PNG',
            'max_size'  => 'Ukuran foto maksimal 5MB',
        ],
    ];

    public function __construct()
    {
        $this->ModelLembaga = new ModelLembaga();
    }

    public function index()
    {
        $data = [
            'judul' => 'Lembaga',
            'subjudul' => 'Lembaga',
            'menu' => 'lembaga',
            'submenu' => 'lembaga',
            'page' => 'admin/lembaga/v_index',
            'lembaga' => $this->ModelLembaga->allData(),
        ];
        
        return view('v_back_end', $data);
    }

    public function input()
    {
        $data = [
            'judul' => 'Lembaga',
            'subjudul' => 'Lembaga',
            'menu' => 'lembaga',
            'submenu' => 'lembaga',
            'page' => 'admin/lembaga/v_input',
            'lembaga' => $this->ModelLembaga->allData(),
        ];
        
        return view('v_back_end', $data);
    }

    public function insert()
    {
        // Validasi input
        if (!$this->validate($this->LembagaInsertRules, $this->LembagaInsertMessages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto_lembaga');
        $newName = $file->getRandomName();
        
        // Prepare data untuk database
        $data = [
            'nama_lembaga' => $this->request->getPost('nama_lembaga'),
            'deskripsi_lembaga' => $this->request->getPost('deskripsi_lembaga'),
            'nama_ketua' => $this->request->getPost('nama_ketua'),
            'periode_ketua' => $this->request->getPost('periode_ketua'),
            'foto_lembaga' => $newName
        ];

        // Insert ke database
        $this->ModelLembaga->insertData($data);

        // Move file ke folder public/lembaga
        $file->move(FCPATH . 'foto/lembaga', $newName);
        
        Session()->setFlashdata('insert', 'Lembaga Berhasil Ditambahkan !');

        return redirect()->to('Admin/Lembaga');
    }
    public function edit($id_lembaga)
    {
        $data = [
            'judul' => 'Edit Lembaga',
            'subjudul' => 'Lembaga',
            'menu' => 'lembaga',
            'submenu' => 'lembaga',
            'page' => 'admin/lembaga/v_edit',
            'lembaga' => $this->ModelLembaga->getDataById($id_lembaga),
        ];
        
        return view('v_back_end', $data);
    }

    public function update($id_lembaga)
    {
        // Ambil data lama
        $lembagaLama = $this->ModelLembaga->getDataById($id_lembaga);

        // Validasi nama unik jika berubah
        $rules = $this->LembagaUpdateRules;
        if ($this->request->getPost('nama_lembaga') !== $lembagaLama['nama_lembaga']) {
            $rules['nama_lembaga'] .= '|is_unique[tbl_lembaga.nama_lembaga]';
        }

        if (!$this->validate($rules, $this->LembagaUpdateMessages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto_lembaga');
        $newName = null;

        // Siapkan nama file dulu (BELUM move)
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
        }

        // Data untuk DB
        $data = [
            'id_lembaga'        => $id_lembaga,
            'nama_lembaga'      => $this->request->getPost('nama_lembaga'),
            'deskripsi_lembaga' => $this->request->getPost('deskripsi_lembaga'),
            'nama_ketua'        => $this->request->getPost('nama_ketua'),
            'periode_ketua'     => $this->request->getPost('periode_ketua'),
        ];

        if ($newName !== null) {
            $data['foto_lembaga'] = $newName;
        }

        //  SIMPAN KE DATABASE DULU
        $this->ModelLembaga->updateData($data);

        //  JIKA ADA FOTO BARU, BARU MOVE
        if ($newName !== null) {

            // Move file baru
            $file->move(FCPATH . 'foto/lembaga', $newName);

            // Hapus foto lama
            if (!empty($lembagaLama['foto_lembaga'])) {
                $oldPath = FCPATH . 'foto/lembaga/' . $lembagaLama['foto_lembaga'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        session()->setFlashdata('update', 'Lembaga Berhasil Diupdate!');
        return redirect()->to('Admin/Lembaga');
    }
    public function delete($id_lembaga)
    {
        // Dapatkan data lembaga untuk hapus file foto
        $lembaga = $this->ModelLembaga->getDataById($id_lembaga);
        
        if ($lembaga && !empty($lembaga['foto_lembaga'])) {
            $filePath = FCPATH . 'foto/lembaga/' . $lembaga['foto_lembaga'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $data = [
            'id_lembaga' => $id_lembaga,
        ];

        $this->ModelLembaga->deleteData($data);
        Session()->setFlashdata('delete', 'Lembaga Berhasil Dihapus !');

        return redirect()->to('Admin/Lembaga');
    }

    public function detail($id_lembaga)
    {
        $lembaga = $this->ModelLembaga->getDataById($id_lembaga);
        if (!$lembaga) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Lembaga tidak ditemukan');
        }

        $data = [
            'judul' => 'Detail Lembaga',
            'subjudul' => 'Lembaga',
            'menu' => 'lembaga',
            'submenu' => 'lembaga',
            'page' => 'admin/lembaga/v_detail',
            'lembaga' => $lembaga,
        ];

        return view('v_back_end', $data);
    }
}
