<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KATALOG PELANGGAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Product::query();

        // ---------- KATA KUNCI (nama atau deskripsi) ----------
        $keyword = trim((string) $request->query('q', ''));
        $keyword = mb_substr($keyword, 0, 100);

        if ($keyword !== '') {
            // Escape karakter khusus LIKE agar pencarian aman
            $safe = addcslashes($keyword, '%_\\');

            $query->where(function ($q) use ($safe) {
                $q->where('name', 'like', "%{$safe}%")
                  ->orWhere('description', 'like', "%{$safe}%");
            });
        }

        // ---------- RENTANG HARGA ----------
        $minPrice = $this->parsePrice($request->query('min_price'));
        $maxPrice = $this->parsePrice($request->query('max_price'));

        // Jika terbalik (min > max), tukar otomatis
        if (
            $minPrice !== null &&
            $maxPrice !== null &&
            $minPrice > $maxPrice
        ) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }

        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        // ---------- STATUS STOK ----------
        $stock = $request->query('stock');

        if (! in_array($stock, ['tersedia', 'habis'], true)) {
            $stock = null;
        }

        if ($stock !== null) {
            $query->where('stock_status', $stock);
        }

        // ---------- URUTAN ----------
        $sort = $request->query('sort', 'terbaru');

        if (! in_array($sort, ['terbaru', 'termurah', 'termahal'], true)) {
            $sort = 'terbaru';
        }

        switch ($sort) {
            case 'termurah':
                $query->orderBy('price', 'asc')->orderByDesc('id');
                break;

            case 'termahal':
                $query->orderBy('price', 'desc')->orderByDesc('id');
                break;

            default:
                $query->latest();
        }

        $products = $query->get();

        $isFiltered =
            $keyword !== '' ||
            $minPrice !== null ||
            $maxPrice !== null ||
            $stock !== null;

        return view('products.index', compact(
            'products',
            'keyword',
            'minPrice',
            'maxPrice',
            'stock',
            'sort',
            'isFiltered'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | UBAH INPUT HARGA MENJADI ANGKA
    |--------------------------------------------------------------------------
    */

    private function parsePrice($value): ?int
    {
        if ($value === null) {
            return null;
        }

        // Buang semua karakter selain angka
        $digits = preg_replace('/\D/', '', (string) $value);

        return $digits === '' ? null : (int) $digits;
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PRODUK (PELANGGAN)
    |--------------------------------------------------------------------------
    */

    public function show(Product $product)
    {
        return view(
            'products.show',
            compact('product')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - DAFTAR PRODUK
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $products = Product::latest()->get();

        return view(
            'admin.products.index',
            compact('products')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view(
            'admin.products.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PRODUK
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'price' => [
                'required',
                'numeric',
                'min:0'
            ],

            'description' => [
                'required',
                'string'
            ],

            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:204800'
            ],

            // STATUS STOK
            'stock_status' => [
                'required',
                'in:tersedia,habis'
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO PRODUK
        |--------------------------------------------------------------------------
        */

        $data['image'] =
            $request
                ->file('image')
                ->store(
                    'products',
                    'public'
                );


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PRODUK
        |--------------------------------------------------------------------------
        */

        Product::create($data);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        return view(
            'admin.products.edit',
            compact('product')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Product $product
    ) {

        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'price' => [
                'required',
                'numeric',
                'min:0'
            ],

            'description' => [
                'required',
                'string'
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:512000'
            ],

            // STATUS STOK
            'stock_status' => [
                'required',
                'in:tersedia,habis'
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | GANTI FOTO PRODUK JIKA ADA FOTO BARU
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            if ($product->image) {

                Storage::disk('public')
                    ->delete(
                        $product->image
                    );
            }


            $data['image'] =
                $request
                    ->file('image')
                    ->store(
                        'products',
                        'public'
                    );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA PRODUK
        |--------------------------------------------------------------------------
        */

        $product->update($data);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(Product $product)
    {
        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO PRODUK
        |--------------------------------------------------------------------------
        */

        if ($product->image) {

            Storage::disk('public')
                ->delete(
                    $product->image
                );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS DATA PRODUK
        |--------------------------------------------------------------------------
        */

        $product->delete();


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil dihapus.'
            );
    }
}