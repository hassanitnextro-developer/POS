<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Warehouse;
use App\Models\Store;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\ProductInfo;
use App\Models\PriceAndStock;
use App\Models\ProductImage;
use App\Models\ProductCustom;
use App\Models\Warranty;
use App\Models\User;
class ProductController extends Controller
{
    public function product()
    {
        $user = Auth::user();
        if ($user->role->has_full_access) {
            $product = ProductInfo::with([
                'category',
                'subcategory',
                'brand',
                'price_and_stock',
                'productImages',
                'productCustom',
                'user'
            ])->latest()->get();
        } else {
            $product = ProductInfo::where('user_id', $user->id)
                ->with([
                    'category',
                    'subcategory',
                    'brand',
                    'price_and_stock',
                    'productImages',
                    'productCustom',
                    'user'
                ])
                ->latest()
                ->get();
        }
        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ]);
        }
        $product->each(function ($item) {
            if ($item->productImages) {
                $item->productImages->transform(function ($img) {
                    $img->image = asset($img->image);
                    return $img;
                });
            }
            if ($item->brand && $item->brand->brand_logo) {
                $item->brand->brand_logo = asset($item->brand->brand_logo);
            }
            if ($item->user && $item->user->image) {
                $item->user->image = asset($item->user->image);
            }
        });
        return response()->json([
            'status' => true,
            'message' => 'All product fetched',
            'product' => $product
        ]);
    }
    public function categoryList()
    {
        $user = Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();

            $categories = Category::where('user_id', $admin->id)->latest()->get();
        }else{
            $categories = Category::where('user_id', $user->id)->latest()->get();
        }

        return response()->json([
            'status' => true,
            'categories' => $categories
        ]);
    }
    public function warehouseList()
    {
        $user = Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $warehouse = Warehouse::where('user_id', $admin->id)->latest()->get();
        }else{
            $warehouse = Warehouse::where('user_id', $user->id)->latest()->get();
        }
        return response()->json([
            'status' => true,
            'warehouse' => $warehouse
        ]);
    }
    public function brandList()
    {
        $user = Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $brand = Brand::where('user_id', $admin->id)->latest()->get();
        }else{
            $brand = Brand::where('user_id', $user->id)->latest()->get();
        }
        return response()->json([
            'status' => true,
            'brand' => $brand
        ]);
    }

    public function unitList()
    {
        $user = Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $unit = Unit::where('user_id', $admin->id)->latest()->get();
        }else{
            $unit = Unit::where('user_id', $user->id)->latest()->get();
        }
        return response()->json([
            'status' => true,
            'units' => $unit
        ]);
    }
    public function warrantyList()
    {
        $user = Auth::user();

        if($user->role->has_full_access){
            $admin = User::whereHas('role', function($q){
                $q->where('role', 'admin');
            })->first();
            $warranty = Warranty::where('user_id', $admin->id)->latest()->get();
        }else{
            $warranty = Warranty::where('user_id', $user->id)->latest()->get();
        }
        return response()->json([
            'status' => true,
            'warranty' => $warranty
        ]);
    }

    public function getSubcategories($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)->get();
        return response()->json([
            'status'=>true,
            'message'=>'SubCategory Fetched',
            'subcategories'=>$subcategories

        ]);
    }
    public function getStores($warehouse_id)
    {
        $stores = Store::where('warehouse_id', $warehouse_id)->get();
        return response()->json([
            'status'=>true,
            'message'=>'Store Fetched',
            'stores'=>$stores
        ]);
    }
    // POST /api/products
    public function storeProductApi(Request $request)
    {
        $validator=Validator::make($request->all(),[
            'warehouse_id' => 'required|exists:warehouses,id',
            'store_id' => 'required|exists:stores,id',
            'pName' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:product_infos,slug', // ✅ Remove ,$id
            'sku' => 'required|string|max:255|unique:product_infos,sku',
            'color' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'subCategory_id' => 'required|exists:sub_categories,id',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'selling_type' => 'required|in:transactional,solution',
            'barcode_number' => 'required|string|max:255',
            'item_code' => 'required|numeric|digits_between:1,20',
            'price' => 'required|integer',
            'quantity' => 'required|integer',
            'tax_type' => 'required|in:0,1',
            'discount_type' => 'required|in:0,1',
            'discount_value' => 'required|numeric',
            'quantity_alert' => 'required|integer',
            'warranty_id' => 'required|exists:warranties,id',
            'manu_date' => 'required|date',
            'exp_date' => 'nullable|date'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        $product = new ProductInfo($request->all());
        $product->user_id = $user->id;
        $product->subcategory_id = $request->subCategory_id;
        $product->barcodeNumber = $request->barcode_number;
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

        ProductCustom::create([
            'product_info_id' => $product->id,
            'warranty_id' => $request->warranty_id,
            'manu_date' => $request->manu_date,
            'exp_date' => $request->exp_date
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product added successfully!',
            'data' => $product
        ]);
    }
    public function editProduct($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $product = ProductInfo::with([
                'category',
                'subcategory',
                'unit',
                'store',
                'warehouse',
                'brand',
                'price_and_stock',
                'productImages',
                'productCustom.warranty'
            ])->find($id);
        }else{
            $product = ProductInfo::where('user_id',$user->id)->with([
                'category',
                'subcategory',
                'unit',
                'store',
                'warehouse',
                'brand',
                'price_and_stock',
                'productImages',
                'productCustom.warranty'
            ])->find($id);
        }

        if(!$product){
            return response()->json([
                'status'=>false,
                'message'=>'Product not found'
            ]);
        }
        return response()->json([
            'status'=>true,
            'message'=>"Product is fetched",
            'product'=>$product
        ]);
    }
    public function updateProduct(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->role->has_full_access) {
            $product = ProductInfo::with(['category','brand','price_and_stock','productImages','productCustom','store','warehouse','unit','subcategory'])->find($id);
        } else {
            $product = ProductInfo::where('user_id', $user->id)->with(['category','brand','price_and_stock','productImages','productCustom','store','warehouse','unit','subcategory'])->find($id);
        }

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found'
            ]);
        }
        $validator=Validator::make($request->all(),[
            'warehouse_id' => 'required|exists:warehouses,id',
            'store_id' => 'required|exists:stores,id',
            'pName' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:product_infos,slug,' . $id,
            'sku' => 'required|string|max:255|unique:product_infos,sku,' . $id,
            'color' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'subCategory_id' => 'required|exists:sub_categories,id',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'selling_type' => 'required|in:transactional,solution',
            'barcode_number' => 'required|string|max:255',
            'item_code' => 'required|numeric|digits_between:1,20',
            'price' => 'required|integer',
            'quantity' => 'required|integer',
            'tax_type' => 'required|in:0,1',
            'discount_type' => 'required|in:0,1',
            'discount_value' => 'required|numeric',
            'quantity_alert' => 'required|integer',
            'warranty_id' => 'required|exists:warranties,id',
            'manu_date' => 'required|date',
            'exp_date' => 'nullable|date',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $validator->errors()
            ], 422);
        }


        $product->update([
            'warehouse_id' => $request->warehouse_id,
            'store_id' => $request->store_id,
            'pName' => $request->pName,
            'slug' => $request->slug,
            'sku' => $request->sku,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subCategory_id,
            'brand_id' => $request->brand_id,
            'unit_id' => $request->unit_id,
            'selling_type' => $request->selling_type,
            'barcodeNumber' => $request->barcode_number,
            'item_code' => $request->item_code,
            'description' => $request->description,
            'user_id' => $user->id,
        ]);

        // 🔹 Update PriceAndStock
        $pstock = PriceAndStock::where('product_info_id', $product->id)->first();
        if ($pstock) {
            $pstock->update([
                'color' => $request->color,
                'quantity' => $request->quantity,
                'quantity_alert' => $request->quantity_alert,
                'price' => $request->price,
                'discount_type' => $request->discount_type,
                'discount_value' => $request->discount_value,
                'tax_type' => $request->tax_type,
            ]);
        } else {
            PriceAndStock::create([
                'product_info_id' => $product->id,
                'color' => $request->color,
                'quantity' => $request->quantity,
                'quantity_alert' => $request->quantity_alert,
                'price' => $request->price,
                'discount_type' => $request->discount_type,
                'discount_value' => $request->discount_value,
                'tax_type' => $request->tax_type,
            ]);
        }

        $custom = ProductCustom::where('product_info_id', $product->id)->first();
        if ($custom) {
            $custom->update([
                'warranty_id' => $request->warranty_id,
                'manu_date' => $request->manu_date,
                'exp_date' => $request->exp_date,
            ]);
        } else {
            ProductCustom::create([
                'product_info_id' => $product->id,
                'warranty_id' => $request->warranty_id,
                'manu_date' => $request->manu_date,
                'exp_date' => $request->exp_date,
            ]);
        }


        $images = $request->file('images');

        if ($images) {
            foreach ($product->productImages as $oldImage) {
                if (file_exists(public_path($oldImage->image))) {
                    unlink(public_path($oldImage->image));
                }
                $oldImage->delete();
            }

            if (!is_array($images)) {
                $images = [$images];
            }

            foreach ($images as $image) {
                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('upload/product'), $imageName);

                ProductImage::create([
                    'product_info_id' => $product->id,
                    'image' => 'upload/product/' . $imageName,
                ]);
            }
        }


        return response()->json([
            'status' => true,
            'message' => 'Product updated successfully!',
            'product' => $product
        ]);
    }
    public function removeProductImage($id)
{
    try {
        $image = ProductImage::find($id);

        if (!$image) {
            return response()->json([
                'status' => false,
                'message' => 'Image not found'
            ], 404);
        }
        $imagePath = public_path($image->image);
        if (!empty($image->image) && file_exists($imagePath)) {
            unlink($imagePath);
        }
        $image->delete();
        return response()->json([
            'status' => true,
            'message' => 'Image removed successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Error removing image: ' . $e->getMessage()
        ], 500);
    }
}

    public function deleteProduct($id)
    {
        try {
            $product = ProductInfo::with(['productImages', 'price_and_stock', 'productCustom'])->find($id);
            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found!'
                ], 404);
            }
            if ($product->productImages->isNotEmpty()) {
                foreach ($product->productImages as $image) {
                    $imagePath = public_path($image->image);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    $image->delete();
                }
            }

            if ($product->price_and_stock) {
                $product->price_and_stock->delete();
            }

            if ($product->productCustom) {
                $product->productCustom->delete();
            }
            $product->delete();

            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting product: ' . $e->getMessage()
            ], 500);
        }
    }
    public function productDetail($id){
        $user=Auth::user();
        if($user->role->has_full_access){
            $product = ProductInfo::with(['productCustom.warranty','category','subcategory','brand','unit','price_and_stock','productImages','user'])->find($id);
        }else{
            $product = ProductInfo::where('user_id',$user->id)->with(['productCustom.warranty','category','subcategory','brand','unit','price_and_stock','productImages','user'])->find($id);
        }
        if(!$product){
            return response()->json([
                'status'=>false,
                'message'=>'Product Not found',
            ]);
        }
        return response()->json([
            'status'=>true,
            'messsage'=>'Product Detail',
            'Product'=>$product
        ]);
    }

}
