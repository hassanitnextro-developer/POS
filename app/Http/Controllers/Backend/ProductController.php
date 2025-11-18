<?php

namespace App\Http\Controllers\Backend;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Warehouse;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Warranty;
use App\Models\ProductInfo;
use App\Models\PriceAndStock;
use App\Models\ProductImage;
use App\Models\ProductCustom;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    public function product()
    {
        $user = Auth::user();

        if ($user->role->has_full_access) {
            $product = ProductInfo::with(['category','brand','price_and_stock','productImages','productCustom'])
                ->latest()->get();
        } else {
            $product = ProductInfo::where('user_id', $user->id)
                ->with(['category','brand','price_and_stock','productImages','productCustom'])
                ->latest()->get();
        }
        return view('dashboard-Pages.products.product-list', compact('product'));
    }
    public function pdf_product(){
        $product = ProductInfo::with(['category','brand','price_and_stock','productImages','productCustom'])->latest()->get();
        return view('table-pdf.pdf-product',compact('product'));
    }
    public function export_product(){
        $product = ProductInfo::with(['category','brand','price_and_stock','productImages','productCustom'])->latest()->get();
        $pdf=Pdf::loadview('table-pdf.pdf-product',compact('product'));
        return $pdf->download('products-list.pdf');
    }
    public function addProduct(){
        // $store=Store::latest()->get();
        $user=Auth::user();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $warehouse=Warehouse::where('user_id',$admin->id)->get();
        }else{
            $warehouse=Warehouse::where('user_id',$user->id)->get();
        }
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $category = Category::where('user_id', $admin->id)->latest()->get();
        }else{
            $category = Category::where('user_id', $user->id)->latest()->get();
        }
        // $subCategory=SubCategory::latest()->get();
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $brand = Brand::where('user_id', $admin->id)->latest()->get();
        }else{
            $brand = Brand::where('user_id', $user->id)->latest()->get();
        }
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $unit = Unit::where('user_id', $admin->id)->latest()->get();
        }else{
            $unit = Unit::where('user_id', $user->id)->latest()->get();
        }
        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $warranty = Warranty::where('user_id', $admin->id)->latest()->get();
        }else{
            $warranty = Warranty::where('user_id', $user->id)->latest()->get();
        }
        return view('dashboard-Pages.products.add-product',[
            'warehouses'=>$warehouse,
            'category'=>$category,
            'brand'=>$brand,
            'unit'=>$unit,
            'warranty'=>$warranty
        ]);
    }
    public function getSubcategories($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)->get();
        return response()->json($subcategories);
    }
    public function getStores($warehouse_id)
    {
        $stores = Store::where('warehouse_id', $warehouse_id)->get();
        return response()->json($stores);
    }
    public function storeProduct(Request $request)
    {
        // ✅ Validation
        $validatedData = $request->validate([
            'warehouse_id'   => 'required|exists:warehouses,id',
            'store_id'       => 'required|exists:stores,id',
            'pName'          => 'required|string|max:255',
            'slug'           => 'required|string|max:255|unique:product_infos,slug',
            'sku'            => 'required|string|max:255|unique:product_infos,sku',
            'category_id'    => 'required|exists:categories,id',
            'subCategory_id' => 'required|exists:sub_categories,id',
            'brand_id'       => 'required|exists:brands,id',
            'unit_id'        => 'required|exists:units,id',
            'selling_type'   => 'required|in:transactional,solution',
            'barcode_number' => 'required|string|max:255',
            'item_code'      => 'required|numeric|digits_between:1,20',
            'description'    => 'nullable|string|max:2000',
            'color'          =>'nullable',
            'price'          =>'required|integer',
            'quantity'       =>'required|integer',
            'tax_type'       =>'required|in:0,1',
            'discount_type'  =>'required|in:0,1',
            'discount_value' =>'required|numeric',
            'quantity_alert' =>'required|integer',
            'warranty_id'   =>'required|exists:warranties,id',
            'manu_date'     =>'required|date',
            'exp_date'      =>'nullable|date'
        ]);

        // ✅ Product Create
        $product = new ProductInfo();
        $product->user_id=Auth::user()->id;
        $product->warehouse_id   = $validatedData['warehouse_id'];
        $product->store_id       = $validatedData['store_id'];
        $product->pName          = $validatedData['pName'];
        $product->slug           = $validatedData['slug'];
        $product->sku            = $validatedData['sku'];
        $product->category_id    = $validatedData['category_id'];
        $product->subcategory_id = $validatedData['subCategory_id'];
        $product->brand_id       = $validatedData['brand_id'];
        $product->unit_id        = $validatedData['unit_id'];
        $product->selling_type   = strtolower($validatedData['selling_type']); // to match enum
        $product->barcodeNumber  = $validatedData['barcode_number'];
        $product->item_code      = $validatedData['item_code'];
        $product->description    = $validatedData['description'] ?? null;
        $product->save();
        $pstock=new PriceAndStock();
        $pstock->product_info_id=$product->id;
        $pstock->color=$request->color;
        $pstock->quantity=$request->quantity;
        $pstock->quantity_alert=$request->quantity_alert;
        $pstock->price=$request->price;
        $pstock->discount_type=$request->discount_type;
        $pstock->discount_value=$request->discount_value;
        $pstock->tax_type=$request->tax_type;
        $pstock->save();
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('upload/product'), $imageName);

                ProductImage::create([
                    'product_info_id' => $product->id,
                    'image' => 'upload/product/' . $imageName,
                ]);
            }
        }
        $proCustom=new ProductCustom();
        $proCustom->product_info_id=$product->id;
        $proCustom->warranty_id=$request->warranty_id;
        $proCustom->manu_date=$request->manu_date;
        $proCustom->exp_date=$request->exp_date;
        $proCustom->save();

        // ✅ Redirect with message
        return redirect()->route('product')->with('success', 'Product Info Added Successfully!');
    }
    public function productDetail($id){
        $product = ProductInfo::with(['category','subcategory','brand','unit','price_and_stock','productImages'])->findOrFail($id);
        return view('dashboard-Pages.products.product-details', [
            'product' => $product
        ]);
    }
    public function editProduct($id)
    {
        $product = ProductInfo::with(['price_and_stock', 'category', 'subcategory', 'brand', 'unit', 'store', 'warehouse', 'productImages'])->findOrFail($id);
        $warehouses = Warehouse::all();
        $category   = Category::all();
        $brand      = Brand::all();
        $unit       = Unit::all();
        $warranty   = Warranty::all(); // Make sure this line exists

        return view('dashboard-Pages.products.edit-product', compact('product', 'warehouses', 'category', 'brand', 'unit', 'warranty')); // Add warranty here
    }
// ProductController.php mein yeh method add karo
public function updateProduct(Request $request, $id)
{
    // ✅ Validation
    $validatedData = $request->validate([
        'warehouse_id'   => 'required|exists:warehouses,id',
        'store_id'       => 'required|exists:stores,id',
        'pName'          => 'required|string|max:255',
        'slug'           => 'required|string|max:255|unique:product_infos,slug,' . $id,
        'sku'            => 'required|string|max:255|unique:product_infos,sku,' . $id,
        'category_id'    => 'required|exists:categories,id',
        'subCategory_id' => 'required|exists:sub_categories,id',
        'brand_id'       => 'required|exists:brands,id',
        'unit_id'        => 'required|exists:units,id',
        'selling_type'   => 'required|in:transactional,solution',
        'barcode_number' => 'required|string|max:255',
        'item_code'      => 'required|numeric|digits_between:1,20',
        'description'    => 'nullable|string|max:2000',
        'color'          => 'nullable',
        'price'          => 'required|integer',
        'quantity'       => 'required|integer',
        'tax_type'       => 'required|in:0,1',
        'discount_type'  => 'required|in:0,1',
        'discount_value' => 'required|numeric',
        'quantity_alert' => 'required|integer',
        'warranty_id'    => 'required|exists:warranties,id',
        'manu_date'      => 'required|date',
        'exp_date'       => 'nullable|date',
        'images.*'       => 'image|mimes:jpeg,png,jpg,gif'
    ]);

    // ✅ Product Update
    $product = ProductInfo::findOrFail($id);
    $product->user_id=Auth::user()->id;
    $product->warehouse_id   = $validatedData['warehouse_id'];
    $product->store_id       = $validatedData['store_id'];
    $product->pName          = $validatedData['pName'];
    $product->slug           = $validatedData['slug'];
    $product->sku            = $validatedData['sku'];
    $product->category_id    = $validatedData['category_id'];
    $product->subcategory_id = $validatedData['subCategory_id'];
    $product->brand_id       = $validatedData['brand_id'];
    $product->unit_id        = $validatedData['unit_id'];
    $product->selling_type   = strtolower($validatedData['selling_type']);
    $product->barcodeNumber  = $validatedData['barcode_number'];
    $product->item_code      = $validatedData['item_code'];
    $product->description    = $validatedData['description'] ?? null;
    $product->save();

    // ✅ Price and Stock Update
    $pstock = PriceAndStock::where('product_info_id', $product->id)->first();
    if (!$pstock) {
        $pstock = new PriceAndStock();
        $pstock->product_info_id = $product->id;
    }
    $pstock->color = $request->color;
    $pstock->quantity = $request->quantity;
    $pstock->quantity_alert = $request->quantity_alert;
    $pstock->price = $request->price;
    $pstock->discount_type = $request->discount_type;
    $pstock->discount_value = $request->discount_value;
    $pstock->tax_type = $request->tax_type;
    $pstock->save();

    // ✅ New Images Upload
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload/product'), $imageName);

            ProductImage::create([
                'product_info_id' => $product->id,
                'image' => 'upload/product/' . $imageName,
            ]);
        }
    }

    // ✅ Product Custom Update
    $proCustom = ProductCustom::where('product_info_id', $product->id)->first();
    if (!$proCustom) {
        $proCustom = new ProductCustom();
        $proCustom->product_info_id = $product->id;
    }
    $proCustom->warranty_id = $request->warranty_id;
    $proCustom->manu_date = $request->manu_date;
    $proCustom->exp_date = $request->exp_date;
    $proCustom->save();

    return redirect()->route('product')->with('success', 'Product Updated Successfully!');
}

// ✅ Image Remove ke liye method add karo
public function removeProductImage($id)
{
    try {
        $image = ProductImage::findOrFail($id);

        // Physical file delete karo
        if (file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image removed successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error removing image: ' . $e->getMessage()
        ], 500);
    }
}
// ProductController.php mein yeh method add karo

public function deleteProduct($id)
{
    try {
        // Product ko related data ke saath find karo
        $product = ProductInfo::with(['productImages', 'price_and_stock', 'productCustom'])->find($id);

        // Check karo product exist karta hai ya nahi
        if (!$product) {
            return redirect()->route('product')->with('error', 'Product not found!');
        }

        // 1. Pehle product images delete karo
        if ($product->productImages->isNotEmpty()) {
            foreach ($product->productImages as $image) {
                // Physical file delete karo
                $imagePath = public_path($image->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                // Database record delete karo
                $image->delete();
            }
        }

        // 2. Price and stock delete karo
        if ($product->price_and_stock) {
            $product->price_and_stock->delete();
        }

        // 3. Product custom delete karo
        if ($product->productCustom) {
            $product->productCustom->delete();
        }

        // 4. Finally product delete karo
        $product->delete();

        return redirect()->route('product')->with('success', 'Product deleted successfully!');

    } catch (\Exception $e) {
        return redirect()->route('product')->with('error', 'Error deleting product: ' . $e->getMessage());
    }
}
}
