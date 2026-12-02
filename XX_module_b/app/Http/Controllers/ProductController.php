<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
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

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name_en' => 'required|string|max:255',
            'name_fr' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_fr' => 'required|string',
            'gtin' => [
                'required',
                'digits_between:13,14',
                Rule::unique('products', 'gtin')->ignore($product?->id),
            ],
            'brand' => 'required|string|max:255',
            'country_of_origin' => 'required|string|max:255',
            'gross_weight' => 'required|numeric|min:0',
            'net_content_weight' => 'required|numeric|min:0',
            'weight_unit' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);
    }

    private function assignProductAttributes(Product $product, array $validated, Request $request): void
    {
        $product->company_id = $validated['company_id'];
        $product->name_en = $validated['name_en'];
        $product->name_fr = $validated['name_fr'];
        $product->description_en = $validated['description_en'];
        $product->description_fr = $validated['description_fr'];
        $product->gtin = $validated['gtin'];
        $product->brand = $validated['brand'];
        $product->country_of_origin = $validated['country_of_origin'];
        $product->gross_weight = $validated['gross_weight'];
        $product->net_content_weight = $validated['net_content_weight'];
        $product->weight_unit = $validated['weight_unit'];
        $product->is_hidden = $request->boolean('is_hidden');

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $product->image_path = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image') && $product->image_path) {
            Storage::disk('public')->delete($product->image_path);
            $product->image_path = null;
        }
    }

    public function showProductsTable()
    {
        $products = Product::with('company')->get();
        return view('products', ['products' => $products]);
    }

    public function createProductForm()
    {
        $companies = Company::all();
        return view('products_insert', ['companies' => $companies]);
    }

    public function insertProduct(Request $request)
    {
        $validated = $this->validateProduct($request);

        $product = new Product();
        $this->assignProductAttributes($product, $validated, $request);
        $product->save();

        return redirect('/XX_module_b/products')->with('status', 'Product created.');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if (!$product->is_hidden) {
            return redirect('/XX_module_b/products')
                ->with('error', 'Only hidden products can be permanently deleted.');
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect('/XX_module_b/products')->with('status', 'Product permanently deleted.');
    }

    public function toggleHidden($gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();
        $product->is_hidden = !$product->is_hidden;
        $product->save();

        return redirect('/XX_module_b/products');
    }

    public function showValidation()
    {
        return view('validation', [
            'rawInput' => '',
            'results' => null,
            'allValid' => false,
        ]);
    }

    public function verifyBulkGtins(Request $request)
    {
        $rawInput = (string) $request->input('gtins', '');
        $lines = preg_split('/\r\n|\r|\n/', $rawInput);
        $gtins = array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));

        $validLookup = [];
        if (!empty($gtins)) {
            $validGtins = Product::whereIn('gtin', $gtins)
                ->where('is_hidden', 0)
                ->pluck('gtin')
                ->all();
            $validLookup = array_flip($validGtins);
        }

        $results = array_map(fn ($gtin) => [
            'gtin' => $gtin,
            'valid' => isset($validLookup[$gtin]),
        ], $gtins);

        $allValid = !empty($results) && collect($results)->every(fn ($row) => $row['valid']);

        return view('validation', [
            'rawInput' => $rawInput,
            'results' => $results,
            'allValid' => $allValid,
        ]);
    }

    public function showPublicProduct(Request $request, $gtin)
    {
        $product = Product::with('company')
            ->where('gtin', $gtin)
            ->where('is_hidden', 0)
            ->firstOrFail();

        $lang = $request->query('lang') === 'fr' ? 'fr' : 'en';

        return view('public_product', [
            'product' => $product,
            'lang' => $lang,
        ]);
    }

    public function showProductPage()
    {
        $products = Product::with('company')->where('is_hidden', 0)->get();
        return view('product_page', ['products' => $products]);
    }

    public function showProduct($gtin)
    {
        $product = Product::with('company')->where('gtin', $gtin)->firstOrFail();
        $companies = Company::all();
        return view('product_detail', compact('product', 'companies'));
    }

    public function updateProduct(Request $request, $gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();
        $validated = $this->validateProduct($request, $product);

        $this->assignProductAttributes($product, $validated, $request);
        $product->save();

        return redirect('/XX_module_b/products')->with('status', 'Product updated.');
    }
}
