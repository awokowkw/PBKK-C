<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    // Katalog: pencarian + filter kategori + urutan + pagination
    public function catalog()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $q          = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('category');
        $sort       = (string) $this->request->getGet('sort');
        if (!in_array($sort, ['newest', 'price_asc', 'price_desc'], true)) {
            $sort = 'newest';
        }

        $productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active');

        if ($q !== '') {
            $productModel->like('products.name', $q);
        }
        if ($categoryId > 0) {
            $productModel->where('products.category_id', $categoryId);
        }

        if ($sort === 'price_asc') {
            $productModel->orderBy('products.price', 'ASC');
        } elseif ($sort === 'price_desc') {
            $productModel->orderBy('products.price', 'DESC');
        } else {
            $productModel->orderBy('products.id', 'DESC');
        }

        $products = $productModel->paginate(8);
        $pager    = $productModel->pager;

        $categories = $categoryModel->findAll();
        $activeCategoryName = '';
        foreach ($categories as $cat) {
            if ((int) $cat['id'] === $categoryId) {
                $activeCategoryName = $cat['name'];
                break;
            }
        }

        $data = [
            'title'              => 'Katalog Produk',
            'products'           => $products,
            'pager'              => $pager,
            'totalProducts'      => $pager->getTotal(),
            'categories'         => $categories,
            'q'                  => $q,
            'categoryId'         => $categoryId,
            'activeCategoryName' => $activeCategoryName,
            'sort'               => $sort,
        ];

        return view('frontend/catalog', $data);
    }

    // Detail satu produk + produk terkait
    public function detail($id)
    {
        $productModel = new ProductModel();

        $product = $productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('products.id', $id)
            ->first();

        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan');
        }

        $relatedProducts = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->orderBy('products.id', 'DESC')
            ->limit(4)
            ->findAll();

        return view('frontend/product_detail', [
            'title'           => $product['name'],
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
