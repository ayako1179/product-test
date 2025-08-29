<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('q', '');
        $sortKey = $request->input('sort');

        $productsQuery = Product::query();
        
        if ($keyword !== '') {
            $productsQuery->where('name', 'like', "%{$keyword}%");
        }

        // 並び替え（価格の安い順/高い順/新着）
        if ($sortKey === 'price_asc') {
            $productsQuery->orderBy('price', 'asc');
        } elseif ($sortKey === 'price_desc') {
            $productsQuery->orderBy('price', 'desc');
        } else {
            $productsQuery->latest();
        }        

        $products = $productsQuery->paginate(6)->appends($request->query());
        
        return view('product', [
            'products' => $products,
            'keyword' => $keyword,
            'sortKey' => $sortKey,
        ]);
    }

    public function show($productId)
    {
        $product = Product::with('seasons')->findOrFail($productId);

        $seasons = Season::all();

        return view('show', compact('product', 'seasons'));
    }

    public function update(ProductUpdateRequest $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $product->name = $request->input('name');
        $product->price = $request->input('price');
        $product->description = $request->input('description');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        $product->seasons()->sync($request->input('season_ids', []));

        return redirect('/products');
    }

    public function destroy($productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->seasons()->detach();

        $product->delete();

        return redirect('/products');
    }

    public function create()
    {
        return view('register');
    }

    public function store(ProductStoreRequest $request)
    {
        $path = $request->file('image')->store('products', 'public');

        $product = Product::create([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'image' => $path,
        ]);

        $product->seasons()->attach($request->input('seasons'));

        return redirect('/products');
    }
}
