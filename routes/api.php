<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SubCategoryController;
use App\Http\Controllers\Api\WarrantyController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\PosController;
use App\Http\Controllers\Api\TransactionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

route::post('login',[AuthController::class,'login']);
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('get-profile', [AuthController::class, 'getProfile']);
    Route::put('update-profile', [AuthController::class, 'updateProfile']);
    // category
    route::get('all-category',[CategoryController::class,'indexCategory']);
    route::post('add-category',[CategoryController::class,'addCategory']);
    route::get('edit-category/{id}',[CategoryController::class,'editCategory']);
    route::put('update-category/{id}',[CategoryController::class,'updateCategory']);
    route::delete('delete-category/{id}',[CategoryController::class,'deleteCategory']);
    // brand
    route::get('all-brand',[CategoryController::class,'indexBrand']);
    route::post('add-brand',[CategoryController::class,'addBrand']);
    route::get('edit-brand/{id}',[CategoryController::class,'editBrand']);
    route::put('update-brand/{id}',[CategoryController::class,'updateBrand']);
    route::delete('delete-brand/{id}',[CategoryController::class,'deleteBrand']);
     // units
     route::get('all-unit',[CategoryController::class,'indexUnit']);
     route::post('add-unit',[CategoryController::class,'addUnit']);
     route::get('edit-unit/{id}',[CategoryController::class,'editUnit']);
     route::put('update-unit/{id}',[CategoryController::class,'updateUnit']);
     route::delete('delete-unit/{id}',[CategoryController::class,'deleteUnit']);
    // sub category
    route::get('all-subcategory',[SubCategoryController::class,'indexSubCategory']);
    route::get('/category-subForm',[SubCategoryController::class,'categoryForSubCatForm']);
    route::post('add-subcategory',[SubCategoryController::class,'addSubCategory']);
    route::get('edit-subcategory/{id}',[SubCategoryController::class,'editSubCategory']);
    route::put('update-subcategory/{id}',[SubCategoryController::class,'updateSubCategory']);
    route::delete('delete-subcategory/{id}',[SubCategoryController::class,'deleteSubCategory']);
    //waranty
    route::get('all-warranty',[WarrantyController::class,'indexWarranty']);
    route::post('add-warranty',[WarrantyController::class,'addWarranty']);
    route::get('edit-warranty/{id}',[WarrantyController::class,'editWarranty']);
    route::put('update-warranty/{id}',[WarrantyController::class,'updateWarranty']);
    route::delete('delete-warranty/{id}',[WarrantyController::class,'deleteWarranty']);
    // warehouse
    route::get('all-warehouse',[WarehouseController::class,'indexWarehouse']);
    route::post('add-warehouse',[WarehouseController::class,'addWarehouse']);
    route::get('edit-warehouse/{id}',[WarehouseController::class,'editWarehouse']);
    route::put('update-warehouse/{id}',[WarehouseController::class,'updateWarehouse']);
    route::delete('delete-warehouse/{id}',[WarehouseController::class,'deleteWarehouse']);
    route::get('detail-warehouse/{id}',[WarehouseController::class,'detailWarehouse']);
    // store
    route::get('all-store',[StoreController::class,'indexStore']);
    route::get('/warehouse-storeForm',[StoreController::class,'warehouseForStoreForm']);
    route::post('add-store',[StoreController::class,'addStore']);
    route::get('edit-store/{id}',[StoreController::class,'editStore']);
    route::put('update-store/{id}',[StoreController::class,'updateStore']);
    route::delete('delete-store/{id}',[StoreController::class,'deleteStore']);
    //Product
    route::get('all-product',[ProductController::class,'product']);
    Route::get('/categories', [ProductController::class, 'categoryList']);
    Route::get('/warehouses', [ProductController::class, 'warehouseList']);
    Route::get('/brands', [ProductController::class, 'brandList']);
    Route::get('/units', [ProductController::class, 'unitList']);
    Route::get('/warranties', [ProductController::class, 'warrantyList']);
    Route::get('/subcategories/{category_id}', [ProductController::class, 'getSubcategories']);
    Route::get('/stores/{warehouse_id}', [ProductController::class, 'getStores']);
    Route::post('add-product', [ProductController::class, 'storeProductApi']);
    Route::get('edit-product/{id}', [ProductController::class, 'editProduct']);
    Route::put('update-product/{id}', [ProductController::class, 'updateProduct']);
    Route::delete('delete-product/{id}', [ProductController::class, 'deleteProduct']);
    Route::delete('delete-product-image/{id}', [ProductController::class, 'removeProductImage']);
    route::get('detail-product/{id}',[ProductController::class,'productDetail']);
    // supplier
    route::get('all-supplier',[SupplierController::class,'listSupply']);
    route::get('/warehouse-supplierForm',[SupplierController::class,'warehouseForSupplierForm']);
    route::post('add-supplier',[SupplierController::class,'addSupply']);
    route::get('edit-supplier/{id}',[SupplierController::class,'editSupplier']);
    route::put('update-supplier/{id}',[SupplierController::class,'updateSupply']);
    route::delete('delete-supplier/{id}',[SupplierController::class,'deleteSupply']);
    route::get('detail-supplier/{id}',[SupplierController::class,'detailSupplier']);
    // expense category
    route::get('all-expenseCategory',[ExpenseController::class,'expenseCategory']);
    route::post('add-expenseCategory',[ExpenseController::class,'addExpCat']);
    route::get('edit-expenseCategory/{id}',[ExpenseController::class,'editExpCat']);
    route::put('update-expenseCategory/{id}',[ExpenseController::class,'updateExpCat']);
    route::delete('delete-expenseCategory/{id}',[ExpenseController::class,'deleteExpCat']);
    // expense
    route::get('all-expense',[ExpenseController::class,'expenseList']);
    route::get('expenseCategory-expense',[ExpenseController::class,'categoryExpList']);
    route::post('add-expense',[ExpenseController::class,'addExpense']);
    route::get('edit-expense/{id}',[ExpenseController::class,'editExpense']);
    route::put('update-expense/{id}',[ExpenseController::class,'updateExpense']);
    route::delete('delete-expense/{id}',[ExpenseController::class,'deleteExpense']);

    // Roles
    Route::get('/all-roles', [RolePermissionController::class, 'listRoles']);
    Route::post('/add-roles', [RolePermissionController::class, 'addRole']);
    Route::get('/edit-roles/{id}', [RolePermissionController::class, 'editRole']);
    Route::put('/update-roles/{id}', [RolePermissionController::class, 'updateRole']);
    Route::delete('/delete-roles/{id}', [RolePermissionController::class, 'deleteRole']);
    // Permissions
    Route::get('/all-permissions', [RolePermissionController::class, 'listPermissions']);
    Route::post('/add-permissions', [RolePermissionController::class, 'addPermission']);
    Route::get('/edit-permissions/{id}', [RolePermissionController::class, 'editPermission']);
    Route::put('/update-permissions/{id}', [RolePermissionController::class, 'updatePermission']);
    Route::delete('/delete-permissions/{id}', [RolePermissionController::class, 'deletePermission']);
    // Role  Permissions
    Route::post('/roles/{id}/assign-permissions', [RolePermissionController::class, 'assignPermissions']);
    Route::get('/roles/{id}/permissions', [RolePermissionController::class, 'getRolePermissions']);
    // user
    Route::get('/all-users', [UserController::class, 'index']);
    Route::get('/roles', [UserController::class, 'getRoles']);
    Route::post('/add-users', [UserController::class, 'store']);
    Route::delete('/delete-users/{id}', [UserController::class, 'destroy']);
    // employee
    Route::get('/all-employees', [EmployeeController::class, 'listEmp']);
    Route::post('/add-employees', [EmployeeController::class, 'storeEmp']);
    Route::get('/edit-employees/{id}', [EmployeeController::class, 'editEmp']);
    Route::put('/update-employees/{id}', [EmployeeController::class, 'updateEmp']);
    Route::delete('/delete-employees/{id}', [EmployeeController::class, 'deleteEmp']);
    // customer
    Route::get('/all-customer',[CustomerController::class,'allCustomer']);
    Route::post('/add-customer',[CustomerController::class,'addCustomer']);
    Route::get('/edit-customer/{id}',[CustomerController::class,'editCustomer']);
    Route::put('/update-customer/{id}',[CustomerController::class,'updateCustomer']);
    Route::delete('/delete-customer/{id}',[CustomerController::class,'deleteCustomer']);
    Route::get('/detail-customer/{id}',[CustomerController::class,'customerDetail']);
    // POS
    Route::get('/pos-data',[PosController::class,'posPageApi']);
    Route::get('/pos/get-products/{category_id}',[PosController::class,'getProductsByCategory']);
    Route::post('/pos/new-transaction', [PosController::class, 'createNewTransaction']);
    Route::get('/pos/active-transaction', [PosController::class, 'getActiveTransaction']);
    Route::post('/pos/cart/add', [PosController::class, 'addToCart'])->name('pos.cart.add');
    Route::get('/pos/cart', [PosController::class, 'getCart']);
    Route::post('/pos/cart/update', [PosController::class, 'updateCart']);
    Route::post('/pos/cart/remove', [PosController::class, 'removeFromCart']);
    Route::post('/pos/cart/clear', [PosController::class, 'clearCart']);
    Route::post('/transaction/complete', [TransactionController::class, 'completeTransaction']);
    Route::post('/transaction/void', [TransactionController::class, 'voidTransaction']);
    Route::get('all-transaction',[PosController::class,'transactions']);

    // logout
    Route::post('logout', [AuthController::class, 'logout']);
});

