<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductInfo;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionMethod;
use App\Models\User;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function posPageApi()
    {
        try {
            $user = Auth::user();

            if ($user->role->has_full_access) {
                $customer = Customer::latest()->get();
                $admin = User::whereHas('role', function ($q) {
                    $q->where('role', 'admin');
                })->first();
                $category = Category::where('user_id', $admin->id)->get();

                $product = ProductInfo::with(['category', 'price_and_stock', 'productImages'])
                    ->whereIn('user_id', [$user->id, $admin->id])
                    ->latest()
                    ->get();

            } else {
                $customer = Customer::where('user_id', $user->id)->latest()->get();
                $category = Category::where('user_id', $user->id)->latest()->get();
                $product = ProductInfo::where('user_id', $user->id)
                    ->with(['category', 'price_and_stock', 'productImages'])
                    ->latest()
                    ->get();

            }
            $products = $product->map(function($product) {
                return [
                    'id' => $product->id,
                    'pName' => $product->pName,
                    'item_code' => $product->item_code,
                    'category' => $product->category ? ['id' => $product->category->id, 'category' => $product->category->category] : null,
                    'price_and_stock' => [
                        'price' => $product->price_and_stock->price ?? 0,
                        'selling_price' => $product->price_and_stock->selling_price ?? 0,
                        'quantity' => $product->price_and_stock->quantity ?? 0
                    ],
                    'productImages' => $product->productImages->map(function($img) {
                        return [
                            'image' => $img->image
                        ];
                    })
                ];
            });

            return response()->json([
                'status' => true,
                'customers' => $customer,
                'categories' => $category,
                'products' => $products,
                'message' => 'POS data loaded successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('POS API Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to load POS data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getProductsByCategory($category_id)
{
    try {
        $user = auth()->user();
        $admin = User::whereHas('role', function($q){
            $q->where('role', 'admin');
        })->first();

        $userIds = [$user->id];
        if($user->role->has_full_access){
            $userIds[] = $admin->id;
        }

        if ($category_id === 'all') {
            $products = ProductInfo::with(['category', 'price_and_stock', 'productImages'])
                ->whereIn('user_id', $userIds)
                ->latest()
                ->get();
        } else {
            $products = ProductInfo::with(['category', 'price_and_stock', 'productImages'])
                ->whereIn('user_id', $userIds)
                ->where('category_id', $category_id)
                ->latest()
                ->get();
        }

        // Transform products for POS frontend
        $products = $products->map(function($product) {
            return [
                'id' => $product->id,
                'pName' => $product->pName,
                'item_code' => $product->item_code,
                'category' => $product->category ? ['id' => $product->category->id, 'category' => $product->category->category] : null,
                'price_and_stock' => [
                    'price' => $product->price_and_stock->price ?? 0,
                    'selling_price' => $product->price_and_stock->selling_price ?? 0,
                    'quantity' => $product->price_and_stock->quantity ?? 0
                ],
                'productImages' => $product->productImages->map(function($img) {
                    return [
                        'image' => $img->image
                    ];
                })
            ];
        });

        \Log::info("Products loaded: " . $products->count() . " for category: " . $category_id);

        return response()->json([
            'status' => true,
            'products' => $products,
            'message' => 'Products loaded successfully'
        ]);

    } catch (\Exception $e) {
        \Log::error('Error in getProductsByCategory: ' . $e->getMessage());
        return response()->json([
            'status' => false,
            'message' => 'Error fetching products: ' . $e->getMessage(),
            'products' => []
        ], 500);
    }
}

    public function getActiveTransaction()
    {
        try {
            \Log::info('getActiveTransaction called by user: ' . Auth::id());

            // Find pending transaction for current user
            $transaction = Transaction::where('user_id', Auth::id())
                ->where('status', 'pending')
                ->latest()
                ->first();

            if ($transaction) {
                \Log::info('Found existing transaction: ' . $transaction->id);
                return response()->json([
                    'status' => true,
                    'transaction_id' => $transaction->id,
                    'transaction_code' => $transaction->transaction_code,
                    'exists' => true
                ]);
            }

            \Log::info('No existing transaction found, creating new one');
            // Create new transaction
            return $this->createNewTransaction();

        } catch (\Exception $e) {
            \Log::error('getActiveTransaction Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to get active transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Create new transaction
     */
    public function createNewTransaction()
    {
        DB::beginTransaction();
        try {
            $timestamp = now()->format('YmdHis');
            $random = mt_rand(1000, 9999);
            $code = 'TRX-' . $timestamp . '-' . $random;

            $transaction = Transaction::create([
                'transaction_code' => $code,
                'user_id' => Auth::id(),
                'subtotal' => 0,
                'tax' => 0,
                'discount' => 0,
                'shipping' => 0,
                'grand_total' => 0,
                'status' => 'pending'
            ]);

            DB::commit();

            \Log::info('New transaction created: ' . $transaction->id);

            return response()->json([
                'status' => true,
                'transaction_id' => $transaction->id,
                'transaction_code' => $code,
                'exists' => false
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('createNewTransaction Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Transaction creation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Add product to cart
     */
    public function addToCart(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'product_id' => 'required|exists:product_infos,id',
                'transaction_id' => 'required|exists:transactions,id'
            ]);

            $transaction = Transaction::where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->first();

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaction not found or already completed'
                ], 404);
            }

            $product = ProductInfo::with('price_and_stock')->findOrFail($request->product_id);

            // ✅ FIX: Ensure price is a float
            $price = floatval($product->price_and_stock->selling_price ?? $product->price_and_stock->price ?? 0);

            // Check if product already in cart
            $cartItem = TransactionItem::where('transaction_id', $transaction->id)
                ->where('product_id', $request->product_id)
                ->first();

            if ($cartItem) {
                // Update quantity
                $cartItem->increment('quantity');
                $cartItem->update([
                    'subtotal' => floatval($cartItem->price) * $cartItem->quantity,
                    'updated_at' => now()
                ]);
            } else {
                // Create new item with float price
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $request->product_id,
                    'quantity' => 1,
                    'price' => $price,
                    'subtotal' => $price,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Recalculate transaction totals
            $this->recalculateTransactionTotals($transaction->id);

            DB::commit();

            return $this->getCartResponse($transaction->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('addToCart Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to add product to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Get cart items
     */
    public function getCart(Request $request)
    {
        try {
            $request->validate([
                'transaction_id' => 'required|exists:transactions,id'
            ]);

            $transaction = Transaction::where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->first();

            if (!$transaction) {
                return response()->json([
                    'status' => true,
                    'cart' => [],
                    'cart_count' => 0,
                    'subtotal' => 0,
                    'transaction_id' => null,
                    'transaction_code' => '---'
                ]);
            }

            return $this->getCartResponse($transaction->id);

        } catch (\Exception $e) {
            \Log::error('getCart Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'cart' => [],
                'cart_count' => 0,
                'subtotal' => 0,
                'message' => 'Failed to load cart: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Update cart item quantity
     */
    public function updateCart(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'transaction_id' => 'required|exists:transactions,id',
                'product_id' => 'required|exists:product_infos,id',
                'quantity' => 'required|integer|min:0'
            ]);

            $transaction = Transaction::where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->first();

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            if ($request->quantity == 0) {
                // Remove item
                TransactionItem::where('transaction_id', $transaction->id)
                    ->where('product_id', $request->product_id)
                    ->delete();
            } else {
                // Update quantity
                $cartItem = TransactionItem::where('transaction_id', $transaction->id)
                    ->where('product_id', $request->product_id)
                    ->first();

                if (!$cartItem) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Cart item not found'
                    ], 404);
                }

                $cartItem->update([
                    'quantity' => $request->quantity,
                    'subtotal' => floatval($cartItem->price) * $request->quantity,
                    'updated_at' => now()
                ]);
            }

            // Recalculate totals
            $this->recalculateTransactionTotals($transaction->id);

            DB::commit();
            return $this->getCartResponse($transaction->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('updateCart Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Remove item from cart
     */
    public function removeFromCart(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'transaction_id' => 'required|exists:transactions,id',
                'product_id' => 'required|exists:product_infos,id'
            ]);

            $transaction = Transaction::where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->first();

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            TransactionItem::where('transaction_id', $transaction->id)
                ->where('product_id', $request->product_id)
                ->delete();

            // Recalculate totals
            $this->recalculateTransactionTotals($transaction->id);

            DB::commit();
            return $this->getCartResponse($transaction->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('removeFromCart Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Remove failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Clear entire cart
     */
    public function clearCart(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'transaction_id' => 'required|exists:transactions,id'
            ]);

            $transaction = Transaction::where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->first();

            if (!$transaction) {
                return response()->json([
                    'status' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            TransactionItem::where('transaction_id', $transaction->id)->delete();

            // Reset transaction totals
            $transaction->update([
                'subtotal' => 0,
                'grand_total' => 0,
                'updated_at' => now()
            ]);

            DB::commit();
            return $this->getCartResponse($transaction->id);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('clearCart Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Clear failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Helper method for cart response
     */
    private function getCartResponse($transactionId)
    {
        try {
            $cartItems = TransactionItem::with(['product.productImages'])
                ->where('transaction_id', $transactionId)
                ->get()
                ->map(function($item) {
                    // ✅ FIX: Ensure all numeric values are floats
                    return [
                        'id' => $item->product_id,
                        'name' => $item->product->pName ?? 'Unknown Product',
                        'code' => $item->product->item_code ?? 'N/A',
                        'price' => floatval($item->price), // Convert to float
                        'qty' => intval($item->quantity), // Convert to integer
                        'subtotal' => floatval($item->subtotal), // Convert to float
                        'image' => $item->product->productImages->first()->image ?? 'upload/no-image.png'
                    ];
                });

            $transaction = Transaction::find($transactionId);
            $subtotal = $transaction ? floatval($transaction->subtotal) : 0;
            $cartCount = $cartItems->count();

            return response()->json([
                'status' => true,
                'cart' => $cartItems,
                'cart_count' => $cartCount,
                'subtotal' => $subtotal,
                'transaction_id' => $transactionId,
                'transaction_code' => $transaction ? $transaction->transaction_code : '---'
            ]);
        } catch (\Exception $e) {
            \Log::error('getCartResponse Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'cart' => [],
                'cart_count' => 0,
                'subtotal' => 0,
                'message' => 'Failed to prepare cart response'
            ], 500);
        }
    }

    /**
     * ✅ Recalculate transaction totals
     */
    private function recalculateTransactionTotals($transactionId)
    {
        try {
            $subtotal = TransactionItem::where('transaction_id', $transactionId)->sum('subtotal');

            $transaction = Transaction::find($transactionId);
            if ($transaction) {
                $grandTotal = ($subtotal - $transaction->discount) + $transaction->tax + $transaction->shipping;

                $transaction->update([
                    'subtotal' => $subtotal,
                    'grand_total' => $grandTotal,
                    'updated_at' => now()
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('recalculateTransactionTotals Error: ' . $e->getMessage());
            throw $e;
        }
    }
    // transactions
    public function transactions(){
        try {
            $user = Auth::user();
            if ($user->role->has_full_access) {
                $transactionMethod = TransactionMethod::with('transaction.user')
                    ->latest()
                    ->get();

            } else {
                $transactionMethod = TransactionMethod::whereHas('transaction', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })->with('transaction.user')->latest()->get();
            }
            return response()->json([
                'status' => true,
                'transactions'=>$transactionMethod,
                'message' => 'POS data loaded successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('POS API Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to load Transactions data: ' . $e->getMessage()
            ], 500);
    }
}
}
