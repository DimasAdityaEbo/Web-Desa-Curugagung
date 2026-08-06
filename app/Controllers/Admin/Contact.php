<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contact extends BaseController
{
    protected $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    public function index()
    {
        $contact = $this->contactModel->orderBy('id', 'DESC')->first();

        $data = [
            'title'    => 'Manajemen Kontak Desa',
            'contact'  => $contact,
        ];

        return view('admin/contact/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kontak Desa',
        ];

        return view('admin/contact/form', $data);
    }

    public function save()
    {
        $postData = $this->request->getPost();
        $postData['created_at'] = date('Y-m-d H:i:s');
        $postData['updated_at'] = date('Y-m-d H:i:s');

        $this->contactModel->insert($postData);

        return redirect()->to('/admin/contact')->with('success', 'Data kontak berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $contact = $this->contactModel->find($id);
        if (!$contact) {
            return redirect()->to('/admin/contact');
        }

        $data = [
            'title'   => 'Edit Kontak Desa',
            'contact' => $contact,
        ];

        return view('admin/contact/form', $data);
    }

    public function update($id = null)
    {
        $postData = $this->request->getPost();
        $postData['updated_at'] = date('Y-m-d H:i:s');

        $this->contactModel->update($id, $postData);

        return redirect()->to('/admin/contact')->with('success', 'Data kontak berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $this->contactModel->delete($id);
        return redirect()->to('/admin/contact')->with('success', 'Data kontak berhasil dihapus.');
    }
}
