<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductStoreRequest;
use App\Http\Requests\Admin\ProductUpdateRequest;
use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\VariationRepository;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productRepository;
    protected $categoryRepository;
    protected $variationRepository;

    public function __construct(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        VariationRepository $variationRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->variationRepository = $variationRepository;
    }

    public function index()
    {
        $products = $this->productRepository->getProductsWithRelations();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = $this->categoryRepository->getParentCategories();
        $variations = $this->variationRepository->getVariationsWithOptions();

        return view('admin.products.create', compact('categories', 'variations'));
    }

    public function store(ProductStoreRequest $request)
    {
        try {
            $product = $this->productRepository->createProduct($request->validated());

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $product = $this->productRepository->find($id);
        $categories = $this->categoryRepository->getParentCategories();
        $variations = $this->variationRepository->getVariationsWithOptions();

        return view('admin.products.edit', compact('product', 'categories', 'variations'));
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        try {
            $product = $this->productRepository->updateProduct($request->validated(), $id);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->productRepository->deleteProduct($id);

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|string',
            'ids' => 'required|string'
        ]);

        try {
            $this->productRepository->bulkAction($request->action, $request->ids);

            return response()->json([
                'success' => true,
                'message' => 'Bulk action completed successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
