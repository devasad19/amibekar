<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class EntrepreneurProductController extends Controller
{
    /**
     * নিজের পণ্য ও সেবা তালিকা
     */
    public function index(Request $request)
    {
        $query = Product::where('user_id', auth()->id());

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('item_type')) {
            $query->where('item_type', $request->item_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query
            ->with('category')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::whereIn('type', [
                'business_product',
                'business_service',
            ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $counts = [
            'all' => Product::where('user_id', auth()->id())->count(),

            'products' => Product::where('user_id', auth()->id())
                ->where('item_type', 'product')->count(),

            'services' => Product::where('user_id', auth()->id())
                ->where('item_type', 'service')->count(),

            'published' => Product::where('user_id', auth()->id())
                ->where('status', 'published')->count(),

            'draft' => Product::where('user_id', auth()->id())
                ->where('status', 'draft')->count(),
        ];

        return view(
            'dashboard.entrepreneur.products.index',
            compact('products', 'categories', 'counts')
        );
    }


    /**
     * নতুন পণ্য / সেবা Form
     */
    public function create()
    {
        $product = new Product();

        $categories = $this->getCategories('product');
       
        

        return view(
            'dashboard.entrepreneur.products.create',
            compact('product', 'categories')
        );
    }


    /**
     * পণ্য / সেবা সংরক্ষণ
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated['user_id'] = auth()->id();

        $validated['slug'] = $this->generateSlug(
            $validated['name']
        );

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('entrepreneur/products', 'public');
        }

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        Product::create($validated);

        return redirect()
            ->route('dashboard.entrepreneur.products.index')
            ->with('success', 'পণ্য/সেবা সফলভাবে সংরক্ষণ করা হয়েছে।');
    }


    /**
     * Edit Form
     */
    public function edit(Product $product)
    {
        $this->authorizeProduct($product);

        $categories = $this->getCategories($product->item_type);

        return view(
            'dashboard.entrepreneur.products.edit',
            compact('product', 'categories')
        );
    }


    /**
     * Update Product / Service
     */
    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $validated = $this->validateProduct($request, $product);

        // নাম পরিবর্তন হলে Slug পরিবর্তন
        if ($product->name !== $validated['name']) {
            $validated['slug'] = $this->generateSlug(
                $validated['name'],
                $product->id
            );
        }

        // নতুন ছবি
        if ($request->hasFile('image')) {

            $newImage = $request->file('image')
                ->store('entrepreneur/products', 'public');

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $newImage;
        }

        // প্রকাশের সময়
        if ($validated['status'] === 'published' && !$product->published_at) {
            $validated['published_at'] = now();
        }

        $product->update($validated);

        return redirect()
            ->route('dashboard.entrepreneur.products.index')
            ->with('success', 'পণ্য/সেবার তথ্য আপডেট করা হয়েছে।');
    }


    /**
     * Delete Product
     */
    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('dashboard.entrepreneur.products.index')
            ->with('success', 'পণ্য/সেবা মুছে ফেলা হয়েছে।');
    }


    /**
     * Publish / Pause
     */
    public function updateStatus(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'paused']),
            ],
        ]);

        $data = [
            'status' => $validated['status'],
        ];

        if (
            $validated['status'] === 'published'
            && !$product->published_at
        ) {
            $data['published_at'] = now();
        }

        $product->update($data);

        return back()->with(
            'success',
            'পণ্য/সেবার অবস্থা পরিবর্তন করা হয়েছে।'
        );
    }


    /**
     * Validation
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:180',
            ],

            'item_type' => [
                'required',
                Rule::in(['product', 'service']),
            ],

            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where(function ($query) use ($request) {
                    $type = $request->input('item_type') === 'service'
                        ? 'business_service'
                        : 'business_product';

                    $query->where('type', $type)
                        ->where('is_active', true);
                }),
            ],

            'sku' => [
                'nullable',
                'string',
                'max:80',
            ],

            'short_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'description' => [
                'nullable',
                'string',
                'max:15000',
            ],

            'price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999',
            ],

            'compare_at_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999',
            ],

            'pricing_type' => [
                'required',
                Rule::in(['fixed', 'starting_from', 'negotiable', 'free']),
            ],

            'unit_label' => [
                'nullable',
                'string',
                'max:50',
            ],

            'track_inventory' => [
                'nullable',
                'boolean',
            ],

            'stock_quantity' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'paused']),
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:3072',
            ],

        ], [

            'name.required' => 'পণ্য/সেবার নাম লিখুন।',
            'item_type.required' => 'পণ্য অথবা সেবা নির্বাচন করুন।',
            'category_id.exists' => 'সঠিক ক্যাটাগরি নির্বাচন করুন।',
            'price.numeric' => 'সঠিক মূল্য লিখুন।',
            'image.image' => 'সঠিক ছবি নির্বাচন করুন।',
            'image.max' => 'ছবির সাইজ সর্বোচ্চ ৩ MB হতে পারবে।',

        ]);


        // Service-এর জন্য Stock Tracking প্রযোজ্য নয়
        if ($validated['item_type'] === 'service') {
            $validated['track_inventory'] = false;
            $validated['stock_quantity'] = null;
        } else {
            $validated['track_inventory'] =
                $request->boolean('track_inventory');

            if (!$validated['track_inventory']) {
                $validated['stock_quantity'] = null;
            }
        }

        if ($validated['pricing_type'] === 'free') {
            $validated['price'] = 0;
        }

        return $validated;
    }


    /**
     * Category List
     */
    private function getCategories(string $itemType)
    {
        $categoryType = $itemType === 'service'
            ? 'business_service'
            : 'business_product';

        return Category::where('type', $categoryType)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }


    /**
     * Ownership Check
     */
    private function authorizeProduct(Product $product): void
    {
        abort_unless(
            $product->user_id === auth()->id(),
            403
        );
    }


    /**
     * Unique Slug
     */
    private function generateSlug(
        string $name,
        ?int $ignoreId = null
    ): string {

        $baseSlug = Str::slug($name);

        if (!$baseSlug) {
            $baseSlug = 'item';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
