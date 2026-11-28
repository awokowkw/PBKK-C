<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data['products'] = $this->productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->findAll();

        return view('admin/products/index', $data);
    }

    public function create()
    {
        $data['categories'] = $this->categoryModel->findAll();
        return view('admin/products/create', $data);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]',
            'category_id' => 'required|is_natural_no_zero',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'image'       => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $imageName = $this->handleUpload();

        $this->productModel->insert([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $imageName,
            'status'      => 'active',
        ]);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/admin/products')
                ->with('error', 'Produk tidak ditemukan');
        }

        return view('admin/products/edit', [
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/admin/products')
                ->with('error', 'Produk tidak ditemukan');
        }

        $rules = [
            'name'        => 'required|min_length[3]',
            'category_id' => 'required|is_natural_no_zero',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            'image'       => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $imageName = $product['image'];
        $newImage  = $this->handleUpload();
        if ($newImage) {
            // Hapus gambar lama
            if ($imageName && is_file(FCPATH . 'uploads/products/' . $imageName)) {
                unlink(FCPATH . 'uploads/products/' . $imageName);
            }
            $imageName = $newImage;
        }

        $this->productModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status'),
            'image'       => $imageName,
        ]);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil diubah');
    }

    /**
     * Nonaktifkan produk (soft), bukan hapus fisik,
     * karena produk bisa sudah masuk di order_items.
     */
    public function deactivate($id)
    {
        $this->productModel->update($id, ['status' => 'inactive']);
        return redirect()->to('/admin/products')
            ->with('success', 'Produk dinonaktifkan');
    }

    private function handleUpload(): ?string
    {
        $image = $this->request->getFile('image');

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/products', $imageName);
            return $imageName;
        }

        return null;
    }
}