<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Company;

class ProductController extends Controller
{
    private function formatProduct($product)
    {
        return [
            "name" => [
                "en" => $product->name_en,
                "fr" => $product->name_fr
            ],
            "description" => [
                "en" => $product->description_en,
                "fr" => $product->description_fr
            ],
            "gtin" => $product->gtin,
            "brand" => $product->brand,
            "countryOfOrigin" => $product->country_of_origin,
            "weight" => [
                "gross" => (float) $product->gross_weight,
                "net" => (float) $product->net_content_weight,
                "unit" => $product->weight_unit
            ],
            "company" => [
                "companyName" => $product->company->name,
                "companyAddress" => $product->company->address,
                "companyTelephone" => $product->company->telephone,
                "companyEmail" => $product->company->email,
                "owner" => [
                    "name" => $product->company->owner_name,
                    "mobileNumber" => $product->company->owner_mobile,
                    "email" => $product->company->owner_email
                ],
                "contact" => [
                    "name" => $product->company->contact_name,
                    "mobileNumber" => $product->company->contact_mobile,
                    "email" => $product->company->contact_email
                ]
            ]
        ];
    }

    public function getProductsJson(Request $request)
    {
        $query = Product::with('company')->where('is_hidden', 0);

        if ($request->has('query')) {
            $keyword = $request->input('query');

            $query->where(function ($q) use ($keyword) {
                $q->where('name_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('name_fr', 'LIKE', "%{$keyword}%")
                    ->orWhere('description_en', 'LIKE', "%{$keyword}%")
                    ->orWhere('description_fr', 'LIKE', "%{$keyword}%");
            });
        }

        $paginator = $query->paginate(10);

        $formattedData = collect($paginator->items())->map(function ($product) {
            return $this->formatProduct($product);
        });

        return response()->json([
            "data" => $formattedData,
            "pagination" => [
                "current_page" => $paginator->currentPage(),
                "total_pages" => $paginator->lastPage(),
                "per_page" => $paginator->perPage(),
                "next_page_url" => $paginator->nextPageUrl(),
                "prev_page_url" => $paginator->previousPageUrl()
            ]
        ]);
    }

    public function getProductByGtin($gtin)
    {
        $product = Product::with('company')
            ->where('gtin', $gtin)
            ->where('is_hidden', 0)
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($this->formatProduct($product));
    }

    public function showProductsTable()
    {
        $products = Product::with('company')->where('is_hidden', 0)->get();
        return view('products', ['products' => $products]);
    }

    public function createProductForm()
    {
        $companies = Company::all();
        return view('products_insert', ['companies' => $companies]);
    }
    
    public function insertProduct(Request $request)
    {
        $product = new Product();
        $product->company_id = request('company_id');
        $product->name_en = request('name_en');
        $product->name_fr = request('name_fr');
        $product->description_en = request('description_en');
        $product->description_fr = request('description_fr');
        $product->gtin = request('gtin');
        $product->brand = request('brand');
        $product->country_of_origin = request('country_of_origin');
        $product->gross_weight = request('gross_weight');
        $product->net_content_weight = request('net_content_weight');
        $product->weight_unit = request('weight_unit');
        $product->is_hidden = request('is_hidden') ? true : false;

        if ($request->hasFile('image')){
            $path = $request->file('image')->store('products', 'public');
        }

        $product->save();
        return redirect('/XX_module_b/products');
    }

    public function deleteProduct($id)
        {
            $product = Product::findOrFail($id);
            $product->delete();

            return redirect('/XX_module_b/products');
        }

        public function showValidation()
        {
            $products = Product::with('company')->get();
            return view('validation', ['products' => $products]);
        }

        public function showProductPage()
        {
            $products = Product::with('company')->get();
            return view('product_page', ['products' => $products]);
        }
}

    