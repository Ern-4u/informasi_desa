<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ModelSetting;

class Setting extends BaseController
{
    protected $ModelSetting;
    
    public function __construct()
    {
        helper('form');
        $this->ModelSetting = new ModelSetting();
    }

    public function desa()
    {
        $setting = $this->ModelSetting->DataKampus() ?? [];
        
        $data = [
            'judul' => 'Setting',
            'subjudul' => 'Pengaturan Desa',
            'menu' => 'setting',
            'submenu' => 'desa',
            'page' => 'admin/setting/v_desa',
            'setting' => $setting
        ];
        
        return view('v_back_end', $data);
    }

    public function update_desa()
    {
        $nama_desa = $this->request->getPost('nama_desa');
        $file = $this->request->getFile('foto_desa');
        
        $data = [];
        // Update nama_desa jika ada
        if (!empty($nama_desa)) {
            $data['nama_desa'] = $nama_desa;
        }
        
        
        // Update logo header jika ada file
        if ($file && $file->getError() !== 4) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/foto/', $namaFile);
            $data['foto_desa'] = $namaFile;
        }
        
        // Jika ada data yang diupdate
        if (!empty($data)) {
            $this->ModelSetting->update(1, $data);
            return redirect()->to(base_url('admin/setting/desa'))->with('sukses', 'Desa berhasil diupdate');
        } else {
            return redirect()->to(base_url('admin/setting/desa'))->with('error', 'Tidak ada data yang diubah');
        }
    }

    // ===== HEADER =====
    public function header()
    {
        $setting = $this->ModelSetting->DataKampus() ?? [];
        
        $data = [
            'judul' => 'Setting',
            'subjudul' => 'Pengaturan Header',
            'menu' => 'setting',
            'submenu' => 'header',
            'page' => 'admin/setting/v_header',
            'setting' => $setting
        ];
        
        return view('v_back_end', $data);
    }

    public function update_header()
    {
        $header = $this->request->getPost('header');
        $file = $this->request->getFile('logo_desa');
        
        $data = [];
        // Update header jika ada
        if (!empty($header)) {
            $data['header'] = $header;
        }
        
        
        // Update logo header jika ada file
        if ($file && $file->getError() !== 4) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/logo/', $namaFile);
            $data['logo_desa'] = $namaFile;
        }
        
        // Jika ada data yang diupdate
        if (!empty($data)) {
            $this->ModelSetting->update(1, $data);
            return redirect()->to(base_url('admin/setting/header'))->with('sukses', 'Header berhasil diupdate');
        } else {
            return redirect()->to(base_url('admin/setting/header'))->with('error', 'Tidak ada data yang diubah');
        }
    }
   
    public function detail_desa()
    {
        $setting = $this->ModelSetting->DataKampus() ?? [];
        
        $data = [
            'judul' => 'Setting',
            'subjudul' => 'Data Desa',
            'menu' => 'setting',
            'submenu' => 'detail_desa',
            'page' => 'admin/setting/v_detail_desa',
            'setting' => $setting
        ];
        
        return view('v_back_end', $data);
    }

    public function update_detail_desa()
    {
        $nama_desa = $this->request->getPost('nama_desa');
        $alamat = $this->request->getPost('alamat');
        $no_telp = $this->request->getPost('no_telp');
        $email = $this->request->getPost('email');
        $operasional = $this->request->getPost('operasional');
        $instagram = $this->request->getPost('instagram');
        $facebook = $this->request->getPost('facebook');
        $file = $this->request->getFile('foto_desa');
       
        
        $data = [];

        // Update logo header jika ada file
        if ($file && $file->getError() !== 4) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/foto/', $namaFile);
            $data['foto_desa'] = $namaFile;
        }

        // Update nama desa jika ada
        if (!empty($nama_desa)) {
            $data['nama_desa'] = $nama_desa;
        }
        
        // Update alamat jika ada
        if (!empty($alamat)) {
            $data['alamat'] = $alamat;
        }
        
        // Update no telp jika ada
        if (!empty($no_telp)) {
            $data['no_telp'] = $no_telp;
        }
        
        // Update email jika ada
        if (!empty($email)) {
            $data['email'] = $email;
        }
        
        // Update jam operasional jika ada
        if (!empty($operasional)) {
            $data['operasional'] = $operasional;
        }
        
        // Update social media jika ada
        if (!empty($instagram)) {
            $data['instagram'] = $instagram;
        }
        if (!empty($facebook)) {
            $data['facebook'] = $facebook;
        }
        
        
        // Jika ada data yang diupdate
        if (!empty($data)) {
            $this->ModelSetting->update(1, $data);
            return redirect()->to(base_url('admin/setting/detail_desa'))->with('sukses', 'Data Desa berhasil diupdate');
        } else {
            return redirect()->to(base_url('admin/setting/detail_desa'))->with('error', 'Tidak ada data yang diubah');
        }
    }

    

    // ===== SAMBUTAN =====
    public function sambutan()
    {
        $setting = $this->ModelSetting->DataKampus() ?? [];
        
        $data = [
            'judul' => 'Setting',
            'subjudul' => 'Sambutan Kades',
            'menu' => 'profile',
            'submenu' => 'sambutan',
            'page' => 'admin/setting/v_sambutan',
            'setting' => $setting
        ];
        
        return view('v_back_end', $data);
    }

    public function update_sambutan()
    {
        $nama_kades = $this->request->getPost('nama_kades');
        $sambutan = $this->request->getPost('sambutan');
        $file = $this->request->getFile('foto_kades');

        $data = [];

        if (!empty($nama_kades)) {
            $data['nama_kades'] = $nama_kades;
        }

        if (!empty($sambutan)) {
            $data['sambutan'] = $sambutan;
        }

        if ($file && $file->getError() !== 4) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/foto/', $namaFile);
            $data['foto_kades'] = $namaFile;
        }

        if (!empty($data)) {
            $this->ModelSetting->update(1, $data);
            return redirect()->to(base_url('admin/setting/sambutan'))->with('sukses', 'Sambutan berhasil diupdate');
        }

        return redirect()->to(base_url('admin/setting/sambutan'))->with('error', 'Tidak ada data yang diubah');
    }

    
}
