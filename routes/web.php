<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\RolePermissionController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ExpenseController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\UnitController;
use App\Http\Controllers\Backend\StoreController;
use App\Http\Controllers\Backend\WarehouseController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\WarrantyController;
use App\Http\Controllers\Backend\POSController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\TransactionController;

use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});
// dashboard

// Route::middleware('guest')->group(function () {
// route::get('dashboard/login',[DashboardController::class,'showLogin'])->name('showLogin');
// route::post('login/checkLogin',[DashboardController::class,'login'])->name('login');
// });
Route::middleware('redirect.if.authenticated','guest')->group(function () {
    route::get('dashboard/login',[DashboardController::class,'showLogin'])->name('login');
    route::post('login/checkLogin',[DashboardController::class,'login'])->name('login.attempt');
});

route::prefix('/dashboard')
->middleware('auth')
->group(function(){
    route::get('panel',[DashboardController::class,'index'])->name('adminPanel');

    //updateProfile
    route::get('profile',[AdminController::class,'showProfile'])->name('showProfile');
    route::put('updateProfile',[AdminController::class,'updateProfile'])->name('updateProfile');
    // employe crud
    route::get('addEmployee',[AdminController::class,'empForm'])->name('addEmp');
    route::post('storeEmployee',[AdminController::class,'storeEmp'])->name('storeEmp');
    route::get('listEmployee',[AdminController::class,'listEmp'])->name('listEmp');
    Route::put('/updateEmployee/{id}', [AdminController::class, 'updateEmp'])->name('updateEmp');
    Route::delete('/deleteEmployee/{id}', [AdminController::class, 'deleteEmp'])->name('deleteEmp');
    // roles and permissions
    route::get('/listRole',[RolePermissionController::class,'showPage'])->name('listRole');
    route::post('/addRole',[RolePermissionController::class,'addRole'])->name('addRole');
    route::get('/listPermission',[RolePermissionController::class,'showPermission'])->name('showPermission');
    route::post('/addPermission',[RolePermissionController::class,'addPermission'])->name('addPermission');
    route::get('/assignPermission/{id}',[RolePermissionController::class,'assignPermission'])->name('showAssign');
    Route::post('/roles/{id}/assign', [RolePermissionController::class, 'storeAssignedPermission'])->name('storeAssign');
    Route::post('/update-role', [RolePermissionController::class, 'updateRole'])->name('updateRole');
    route::delete('/delete-role/{id}',[RolePermissionController::class,'roleDelete'])->name('deleteRole');
    Route::post('/update-permission', [RolePermissionController::class, 'updatePermission'])->name('updatePermission');
    route::delete('/delete-permisison/{id}',[RolePermissionController::class,'permissionDelete'])->name('deletePermission');
    // Supplier section
    route::get('/list-supplier',[SupplierController::class,'listSupply'])->name('listSupply');
    route::post('/add-supplier',[SupplierController::class,'addSupply'])->name('addSupply');
    route::put('/update-supplier/{id}',[SupplierController::class,'updateSupply'])->name('updateSupply');
    route::delete('/delete-supplier/{id}',[SupplierController::class,'deleteSupply'])->name('deleteSupply');
    route::get('/detail-supplier/{id}',[SupplierController::class,'detailSupplier'])->name('detailSupply');

    // users
    Route::get('/users/add', [UserController::class, 'create'])->name('addUser');
    Route::post('/users/store', [UserController::class, 'store'])->name('storeUser');
    route::get('/user/index',[UserController::class,'indexUser'])->name('indexUser');
    route::delete('/user/delete/{id}',[UserController::class,'deleteUser'])->name('deleteUser');
    // category
    route::get('/category',[CategoryController::class,'categoryList'])->name('categoryList');
    route::post('/addCategory',[CategoryController::class,'addCategory'])->name('addCategory');
    route::put('/updateCategory',[CategoryController::class,'updateCategory'])->name('updateCategory');
    route::delete('/deleteCategory/{id}',[CategoryController::class,'deleteCategory'])->name('deleteCategory');
    // expense category
    route::get('/expense-category',[ExpenseController::class,'expenseCategory'])->name('expanCat');
    route::post('/add-expense-category',[ExpenseController::class,'addExpCat'])->name('addEC');
    route::put('/update-expense-category',[ExpenseController::class,'updateExpCat'])->name('updateEC');
    route::delete('/delete-expense-category/{id}',[ExpenseController::class,'deleteExpCat'])->name('deleteEC');

    route::get('/expense-list',[ExpenseController::class,'expenseList'])->name('expanList');
    route::post('/add-expense',[ExpenseController::class,'addExp'])->name('addExp');
    route::put('/update-expense',[ExpenseController::class,'updateExp'])->name('updateExp');
    route::delete('/delete-expense/{id}',[ExpenseController::class,'deleteExp'])->name('deleteExp');
    // subcategory
    route::get('/subCategory',[SubCategoryController::class,'indexSubCategory'])->name('subCategory');
    route::post('/add-subCategory',[SubCategoryController::class,'addSubCat'])->name('addSub');
    route::put('/update-subCategory',[SubCategoryController::class,'updateSubCat'])->name('updateSub');
    route::delete('/delete-subCategory/{id}',[SubCategoryController::class,'deleteSubCat'])->name('deleteSub');
    // brand
    route::get('/brand',[BrandController::class,'indexBrand'])->name('brand');
    route::post('/add-brand',[BrandController::class,'addBrand'])->name('addbrand');
    route::put('/update-brand',[BrandController::class,'updateBrand'])->name('updatebrand');
    route::delete('/delete-brand/{id}',[BrandController::class,'deleteBrand'])->name('deletebrand');
    // units
    route::get('/units',[UnitController::class,'indexUnit'])->name('unit');
    route::post('/add-units',[UnitController::class,'addUnit'])->name('addUnit');
    route::put('/update-units',[UnitController::class,'updateUnit'])->name('updateUnit');
    route::delete('/delete-units/{id}',[UnitController::class,'deleteUnit'])->name('deleteUnit');
    // store
    route::get('/store',[StoreController::class,'indexStore'])->name('indexStore');
    route::post('/add-store',[StoreController::class,'addStore'])->name('addStore');
    route::put('/update-store',[StoreController::class,'updateStore'])->name('updateStore');
    route::delete('/delete-store/{id}',[StoreController::class,'deleteStore'])->name('deleteStore');
    // waranties
    route::get('/index-warranty',[WarrantyController::class,'indexWarranty'])->name('indexWarranty');
    route::post('/add-warranty',[WarrantyController::class,'addWarranty'])->name('addWarranty');
    route::put('/update-warranty',[WarrantyController::class,'updateWarranty'])->name('updateWarranty');
    route::delete('/delete-warranty/{id}',[WarrantyController::class,'deleteWarranty'])->name('deleteWarranty');


    // warehouse
    route::get('/warehouse',[WarehouseController::class,'indexWarehouse'])->name('warehouse');
    route::post('/add-warehouse',[WarehouseController::class,'addWarehouse'])->name('addWarehouse');
    route::put('/update-warehouse',[WarehouseController::class,'updateWarehouse'])->name('updateWarehouse');
    route::get('/detail-warehouse/{id}',[WarehouseController::class,'detailWarehouse'])->name('detailWarehouse');
    route::delete('/delete-warehouse/{id}',[WarehouseController::class,'deleteWarehouse'])->name('deleteWarehouse');
    //customer
    route::get('/customers',[CustomerController::class,'customer'])->name('customer');
    route::post('/add-customers',[CustomerController::class,'addCustomer'])->name('addCustomer');
    route::put('/update-customers',[CustomerController::class,'updateCustomer'])->name('updateCustomer');
    route::delete('/delete-customer/{id}',[CustomerController::class,'deleteCustomer'])->name('deleteCustomer');
    route::get('/detail-customer/{id}',[CustomerController::class,'customerDetail'])->name('detailCustomer');



    // product
    route::get('products',[ProductController::class,'product'])->name('product');
    route::get('/add-products',[ProductController::class,'addProduct'])->name('addProduct');
    Route::get('/getSubcategories/{category_id}', [ProductController::class, 'getSubcategories']); // filter
    Route::get('/getStores/{warehouse_id}', [ProductController::class, 'getStores']);
    Route::post('/store-product',[ProductController::class,'storeProduct'])->name('storeProduct');
    route::get('product-detail/{id}',[ProductController::class,'productDetail'])->name('productDetail');
    route::get('edit-product/{id}',[ProductController::class,'editProduct'])->name('editProduct');
    Route::put('/update-product/{id}', [ProductController::class, 'updateProduct'])->name('update.product');
    Route::delete('/remove-product-image/{id}', [ProductController::class, 'removeProductImage'])->name('remove.product.image');
    Route::get('/product-export-pdf',[ProductController::class,'export_product'])->name('exportProduct');
    Route::delete('/dashboard/delete-product/{id}', [ProductController::class, 'deleteProduct'])->name('delete.product');
    // POS
    Route::get('/pos',[POSController::class,'posPage'])->name('posPage');
    Route::get('/pos/get-products/{category_id}',[POSController::class,'getProductsByCategory'])->name('pos.getProducts');

// POS Routes - FIXED
Route::get('/pos/active-transaction', [POSController::class, 'getActiveTransaction'])->name('pos.active-transaction');
Route::post('/pos/new-transaction', [POSController::class, 'createNewTransaction'])->name('pos.new-transaction');
Route::post('/pos/cart/add', [POSController::class, 'addToCart'])->name('pos.cart.add');
Route::get('/pos/cart', [POSController::class, 'getCart'])->name('pos.cart.list');
Route::post('/pos/cart/update', [POSController::class, 'updateCart'])->name('pos.cart.update');
Route::post('/pos/cart/remove', [POSController::class, 'removeFromCart'])->name('pos.cart.remove');
Route::post('/pos/cart/clear', [POSController::class, 'clearCart'])->name('pos.cart.clear');

// Transaction Routes - FIXED
Route::post('/transaction/complete', [TransactionController::class, 'completeTransaction'])->name('transaction.complete');
Route::post('/transaction/void', [TransactionController::class, 'voidTransaction'])->name('transaction.void');
Route::get('/transaction/history', [TransactionController::class, 'getTransactionHistory'])->name('transaction.history');
    // logout
    route::get('logout',[DashboardController::class,'logout'])->name('logout');
});
