<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    public function index()
    {
        $data['categories'] = $this->model->findAll();
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $rules = ['name' => 'required|min_length[3]'];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->model->insert([
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $category = $this->model->find($id);
        if (!$category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan');
        }
        return view('admin/categories/edit', ['category' => $category]);
    }

    public function update($id)
    {
        $rules = ['name' => 'required|min_length[3]'];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->model->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil diubah');
    }

    public function delete($id)
    {
        // Cegah hapus jika masih dipakai produk (relasi FK)
        $productModel = new ProductModel();
        if ($productModel->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak bisa dihapus karena masih dipakai produk');
        }

        $this->model->delete($id);
        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil dihapus');
    }
}