<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $categories = $categoryModel
            ->select('categories.*, COUNT(products.id) AS product_count')
            ->join('products', "products.category_id = categories.id AND products.status = 'active'", 'left')
            ->groupBy('categories.id')
            ->findAll();

        $latestProducts = $productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->orderBy('products.id', 'DESC')
            ->limit(8)
            ->findAll();

        return view('frontend/home', [
            'title'          => 'ShopEase Online Store',
            'categories'     => $categories,
            'latestProducts' => $latestProducts,
        ]);
    }

    public function about()
    {
        return view('frontend/about', ['title' => 'Tentang ShopEase']);
    }

    public function contact()
    {
        return view('frontend/contact', ['title' => 'Kontak ShopEase']);
    }

    public function sendContact()
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'email'   => 'required|valid_email|max_length[100]',
            'message' => 'required|min_length[10]|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Form demo: tidak menyimpan ke database
        return redirect()->to('/contact')
            ->with('success', 'Terima kasih! Pesan Anda telah kami terima (mode demo).');
    }
}
