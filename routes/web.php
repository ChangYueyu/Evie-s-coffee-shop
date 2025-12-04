<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Product;

Route::get('/', function () {
    return redirect()->route('menu');
});


Route::get('/menu', function (Request $request) {
    if (Product::count() === 0) {
        Product::insert([
             ['name' => 'Espresso',        'description' => 'Rich single shot espresso.',                               'price' => 2.20, 'category' => 'Coffee'],
            ['name' => 'Americano',       'description' => 'Espresso with hot water for a clean, long coffee.',       'price' => 2.60, 'category' => 'Coffee'],
            ['name' => 'Caffè Latte',     'description' => 'Espresso with steamed milk and a light layer of foam.',   'price' => 3.50, 'category' => 'Coffee'],
            ['name' => 'Cappuccino',      'description' => 'Espresso with steamed milk and thick milk foam.',         'price' => 3.60, 'category' => 'Coffee'],
            ['name' => 'Flat White',      'description' => 'Velvety micro-foam with a strong espresso base.',         'price' => 3.70, 'category' => 'Coffee'],
            ['name' => 'Caramel Macchiato','description' => 'Espresso with vanilla, milk and caramel drizzle.',      'price' => 3.95, 'category' => 'Coffee'],
            ['name' => 'Mocha',           'description' => 'Chocolate, espresso and steamed milk topped with cream.', 'price' => 4.10, 'category' => 'Coffee'],

            ['name' => 'Earl Grey Tea',    'description' => 'Classic black tea with bergamot aroma.',                  'price' => 2.80, 'category' => 'Tea'],
            ['name' => 'Jasmine Green Tea','description' => 'Light green tea scented with jasmine flowers.',          'price' => 2.80, 'category' => 'Tea'],
            ['name' => 'Japanese Matcha',  'description' => 'Whisked Japanese matcha with a gentle bitterness.',      'price' => 3.80, 'category' => 'Tea'],

            ['name' => 'Tiramisu',        'description' => 'Classic Italian coffee-flavoured dessert.',               'price' => 4.50, 'category' => 'Dessert'],
            ['name' => 'Cheesecake',      'description' => 'Baked vanilla cheesecake with berry sauce.',              'price' => 4.20, 'category' => 'Dessert'],
            ['name' => 'Donut',           'description' => 'Soft ring donut with sugar glaze.',                       'price' => 2.00, 'category' => 'Dessert'],
            ['name' => 'Brownie',         'description' => 'Rich chocolate brownie with a fudgy centre.',             'price' => 2.80, 'category' => 'Dessert'],
            ['name' => 'Cookie',          'description' => 'Freshly baked chocolate chip cookie.',                    'price' => 1.80, 'category' => 'Dessert'],
            ['name' => 'Egg Tart',        'description' => 'Buttery pastry with silky egg custard.',                  'price' => 2.20, 'category' => 'Dessert'],
            ['name' => 'Scone',           'description' => 'Served with jam and clotted cream.',                      'price' => 3.20, 'category' => 'Dessert'],
            ['name' => 'Croissant',       'description' => 'Flaky French butter croissant.',                          'price' => 2.60, 'category' => 'Dessert'],
            ['name' => 'Waffle',          'description' => 'Crispy waffle served with syrup.',                        'price' => 3.90, 'category' => 'Dessert'],
        ]);
    }

    $query = Product::query();

    
    if ($request->filled('category') && $request->category !== 'All') {
        $query->where('category', $request->category);
    }

    
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    
    $sort = $request->get('sort');
    if ($sort === 'price_asc') {
        $query->orderBy('price', 'asc');
    } elseif ($sort === 'price_desc') {
        $query->orderBy('price', 'desc');
    } else {
        $query->orderBy('id', 'asc'); 
    }

    $products = $query->get();
    $categories = ['All', 'Coffee', 'Tea', 'Dessert'];

    return view('menu', [
        'products'        => $products,
        'categories'      => $categories,
        'activeCategory'  => $request->get('category', 'All'),
        'activeSort'      => $sort ?? 'recommended',
        'search'          => $request->get('search', ''),
    ]);
})->name('menu');

Route::view('/orders',  'orders')->name('orders');
Route::view('/story',   'story')->name('story');
Route::view('/rewards', 'rewards')->name('rewards');

Route::middleware('auth')->group(function () {

   
    Route::get('/products/manage', function () {
        $products = Product::orderBy('category')
            ->orderBy('name')
            ->paginate(10);

        return view('products.index', [
            'products' => $products,
        ]);
    })->name('products.manage');

    
    Route::get('/products/create', function () {
        return view('products.create');
    })->name('products.create');

    Route::post('/products', function (Request $request) {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'category'    => ['required', 'in:Coffee,Tea,Dessert'],
        ]);

        Product::create($data);

        return redirect()->route('products.manage')
            ->with('status', 'Product created successfully.');
    })->name('products.store');

    Route::get('/products/{product}/edit', function (Product $product) {
        return view('products.edit', [
            'product' => $product,
        ]);
    })->name('products.edit');

    Route::put('/products/{product}', function (Request $request, Product $product) {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'category'    => ['required', 'in:Coffee,Tea,Dessert'],
        ]);

        $product->update($data);

        return redirect()->route('products.manage')
            ->with('status', 'Product updated successfully.');
    })->name('products.update');

    Route::delete('/products/{product}', function (Product $product) {
        $product->delete();

        return redirect()->route('products.manage')
            ->with('status', 'Product deleted successfully.');
    })->name('products.destroy');

    Route::get('/admin/menu/upload', function () {
        
        abort_unless(auth()->user()->is_admin ?? false, 403);

        $currentMenuUrl = null;
        if (file_exists(storage_path('app/public/menu.pdf'))) {
           
            $currentMenuUrl = asset('storage/menu.pdf');
        }

        return view('admin.menu-upload', [
            'currentMenuUrl' => $currentMenuUrl,
        ]);
    })->name('admin.menu.upload');

    Route::post('/admin/menu/upload', function (Request $request) {
       
        abort_unless(auth()->user()->is_admin ?? false, 403);

        $data = $request->validate([
            'menu_pdf' => ['required', 'file', 'mimes:pdf', 'max:5120'], // 最大 5MB
        ]);

       
        $request->file('menu_pdf')->storeAs('public', 'menu.pdf');

        return back()->with('status', 'Menu PDF uploaded successfully.');
    })->name('admin.menu.upload.store');
});

Route::get('/products/{product}', function (Product $product) {
    return view('product-show', [
        'product' => $product,
    ]);
})->name('products.show');

require __DIR__.'/auth.php';

Route::get('/dashboard', function () {
    return redirect()->route('menu');
})->name('dashboard');