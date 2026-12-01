<?php
namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index() { return ProductResource::collection(Product::with(['category','shop','variants.inventory','images'])->paginate(20)); }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $product = DB::transaction(function () use ($data) {
            $product = Product::create($data);
            $variant = $product->variants()->create([
                'sku' => 'PRODUCT-'.$product->id.'-DEFAULT',
                'name' => 'Standard',
                'price' => $product->price,
                'is_active' => true,
            ]);
            $variant->inventory()->create(['quantity' => $product->stock]);
            return $product;
        });
        return (new ProductResource($product->load(['category','shop','variants.inventory','images'])))->response()->setStatusCode(201);
    }

    public function show(Product $product) { return new ProductResource($product->load(['category','shop','variants.inventory','images'])); }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules($product));
        DB::transaction(function () use ($product, $data) {
            $product->update($data);
            $variant = $product->variants()->where('sku', 'PRODUCT-'.$product->id.'-DEFAULT')->first();
            if ($variant) {
                if (array_key_exists('price', $data)) $variant->update(['price' => $data['price']]);
                if (array_key_exists('stock', $data)) $variant->inventory?->update(['quantity' => $data['stock']]);
            }
        });
        return new ProductResource($product->refresh()->load(['category','shop','variants.inventory','images']));
    }

    public function destroy(Product $product) { $product->delete(); return response()->noContent(); }

    private function rules(?Product $product = null): array
    {
        $required = $product ? ['sometimes','required'] : ['required'];
        return [
            'shop_id' => [...$required,'exists:shops,id'],
            'category_id' => [...$required,'exists:categories,id'],
            'name' => [...$required,'string','max:255'],
            'slug' => [...$required,'string','max:255',Rule::unique('products','slug')->ignore($product?->id)],
            'description' => 'nullable|string',
            'price' => [...$required,'numeric','min:0'],
            'stock' => [...$required,'integer','min:0'],
            'image' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'status' => 'sometimes|in:active,inactive,draft',
        ];
    }
}
