<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelBerita;

class Berita extends BaseController
{
    protected $ModelBerita;

    // Validation Rules
    protected $BeritaInsertRules = [
        'judul_berita' => 'required|string|min_length[3]|max_length[100]|is_unique[tbl_berita.judul_berita]',
        'deskripsi' => 'required',
        'tgl_postingan' => 'required',
        'foto_berita' => 'uploaded[foto_berita]|mime_in[foto_berita,image/jpg,image/jpeg,image/gif,image/png]|max_size[foto_berita,5120]',
    ];

    protected $BeritaInsertMessages = [
        'judul_berita' => [
            'required'   => 'Judul Berita harus diisi',
            'string'     => 'Judul Berita harus berupa teks',
            'min_length' => 'Judul Berita minimal 3 karakter',
            'max_length' => 'Judul Berita maksimal 100 karakter',
            'is_unique'  => 'Judul Berita sudah terdaftar',
        ],
        'deskripsi' => [
            'required'   => 'Deskripsi Berita harus diisi',
        ],
        'tgl_postingan' => [
            'required'   => 'Tanggal Postingan harus diisi',
        ],
        
        'foto_berita' => [
            'uploaded'  => 'Foto Berita harus diupload',
            'mime_in'   => 'Foto harus berformat JPG, JPEG, GIF, atau PNG',
            'max_size'  => 'Ukuran foto maksimal 5MB',
        ],
    ];
       
    protected $BeritaUpdateRules = [
        'judul_berita' => 'required|string|min_length[3]|max_length[100]',
        'deskripsi' => 'required',
        'tgl_postingan' => 'required',
        'foto_berita' => 'mime_in[foto_berita,image/jpg,image/jpeg,image/gif,image/png]|max_size[foto_berita,5120]',
    ];

    protected $BeritaUpdateMessages = [
        'judul_berita' => [
            'required'   => 'Judul Berita harus diisi',
            'string'     => 'Judul Berita harus berupa teks',
            'min_length' => 'Judul Berita minimal 3 karakter',
            'max_length' => 'Judul Berita maksimal 100 karakter',
        ],
        'deskripsi' => [
            'required'   => 'Deskripsi Berita harus diisi',
        ],
        'tgl_postingan' => [
            'required'   => 'Tanggal Postingan harus diisi',
        ],
        
        'foto_berita' => [
            'mime_in'   => 'Foto harus berformat JPG, JPEG, GIF, atau PNG',
            'max_size'  => 'Ukuran foto maksimal 5MB',
        ],
    ];

    public function __construct()
    {
        $this->ModelBerita = new ModelBerita();
    }

    public function index()
    {
        $data = [
            'judul' => 'Berita',
            'subjudul' => 'Berita',
            'menu' => 'berita',
            'submenu' => 'berita',
            'page' => 'admin/berita/v_index',
            'berita' => $this->ModelBerita->allData(),
        ];
        
        return view('v_back_end', $data);
    }

    public function input()
    {
        $data = [
            'judul' => 'Berita',
            'subjudul' => 'Berita',
            'menu' => 'berita',
            'submenu' => 'berita',
            'page' => 'admin/berita/v_input',
            'berita' => $this->ModelBerita->allData(),
        ];
        
        return view('v_back_end', $data);
    }

    public function insert()
    {
        // Validasi input
        if (!$this->validate($this->BeritaInsertRules, $this->BeritaInsertMessages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto_berita');
        $newName = null;

        // Siapkan nama file dulu (BELUM move)
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
        }

        // Prepare data untuk database
        $data = [
            'judul_berita' => $this->request->getPost('judul_berita'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tgl_postingan' => $this->request->getPost('tgl_postingan'),
            'foto' => $newName
        ];

        // Insert ke database
        $this->ModelBerita->insertData($data);
        // Move file ke folder public/berita
        $file->move(FCPATH . 'foto/berita', $newName);
        
        Session()->setFlashdata('insert', 'Berita Berhasil Ditambahkan !');

        return redirect()->to('Admin/Berita');
    }
    public function edit($id_berita)
    {
        $data = [
            'judul' => 'Edit Berita',
            'subjudul' => 'Berita',
            'menu' => 'berita',
            'submenu' => 'berita',
            'page' => 'admin/berita/v_edit',
            'berita' => $this->ModelBerita->getDataById($id_berita),
        ];
        
        return view('v_back_end', $data);
    }

    public function update($id_berita)
    {
        // Ambil data lama
        $beritaLama = $this->ModelBerita->getDataById($id_berita);

        // Validasi nama unik jika berubah
        $rules = $this->BeritaUpdateRules;
        if ($this->request->getPost('judul_berita') !== $beritaLama['judul_berita']) {
            $rules['judul_berita'] .= '|is_unique[tbl_berita.judul_berita]';
        }

        if (!$this->validate($rules, $this->BeritaUpdateMessages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto_berita');
        $newName = null;

        // Siapkan nama file dulu (BELUM move)
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
        }

        // Data untuk DB
        $data = [
            'id_berita'        => $id_berita,
            'judul_berita'      => $this->request->getPost('judul_berita'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tgl_postingan'     => $this->request->getPost('tgl_postingan'),
        ];

        if ($newName !== null) {
            $data['foto'] = $newName;
        }

        //  SIMPAN KE DATABASE DULU
        $this->ModelBerita->updateData($data);
        //  JIKA ADA FOTO BARU, BARU MOVE
        if ($newName !== null) {

            // Move file baru
            $file->move(FCPATH . 'foto/berita', $newName);

            // Hapus foto lama
            if (!empty($beritaLama['foto'])) {
                $oldPath = FCPATH . 'foto/berita/' . $beritaLama['foto'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        session()->setFlashdata('update', 'Berita Berhasil Diupdate!');
        return redirect()->to('Admin/Berita');
    }
    public function delete($id_berita)
    {
        // Dapatkan data berita untuk hapus file foto
        $berita = $this->ModelBerita->getDataById($id_berita);

        if ($berita && !empty($berita['foto'])) {
            $filePath = FCPATH . 'foto/berita/' . $berita['foto'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $data = [
            'id_berita' => $id_berita,
        ];

        $this->ModelBerita->deleteData($data);
        Session()->setFlashdata('delete', 'Berita Berhasil Dihapus !');
        return redirect()->to('Admin/Berita');
    }

    public function detail($id_berita)
    {
        $berita = $this->ModelBerita->getDataById($id_berita);
        if (!$berita) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Berita tidak ditemukan');
        }

        $data = [
            'judul' => 'Detail Berita',
            'subjudul' => 'Berita',
            'menu' => 'berita',
            'submenu' => 'berita',
            'page' => 'admin/berita/v_detail',
            'berita' => $berita,
        ];

        return view('v_back_end', $data);
    }
}
