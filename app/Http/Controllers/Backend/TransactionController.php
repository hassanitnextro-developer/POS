<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PriceAndStock;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TransactionMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * ✅ Complete and finalize transaction
     */
    public function completeTransaction(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'transaction_id' => 'required|exists:transactions,id',
                'tax_percent' => 'required|numeric|min:0',
                'discount_percent' => 'required|numeric|min:0',
                'shipping' => 'required|numeric|min:0',
                'payment_method' => 'required|string',
                'customer_id' => 'nullable',
            ]);

            $transaction = Transaction::with('items')
                ->where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->firstOrFail();

            // Check if cart has items
            if ($transaction->items->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Cart is empty. Please add products before completing transaction.'
                ], 400);
            }

            // ✅ Check stock availability and deduct quantities
            $stockErrors = [];
            foreach ($transaction->items as $item) {
                $priceStock = PriceAndStock::where('product_info_id', $item->product_id)->first();

                if (!$priceStock) {
                    $stockErrors[] = "Product {$item->product->pName} not found in inventory";
                    continue;
                }

                if ($priceStock->quantity < $item->quantity) {
                    $stockErrors[] = "Insufficient stock for {$item->product->pName}. Available: {$priceStock->quantity}, Requested: {$item->quantity}";
                }
            }

            // If any stock errors, return them
            if (!empty($stockErrors)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Stock validation failed',
                    'errors' => $stockErrors
                ], 400);
            }

            // ✅ Deduct stock quantities
            foreach ($transaction->items as $item) {
                $priceStock = PriceAndStock::where('product_info_id', $item->product_id)->first();
                $priceStock->quantity -= $item->quantity;
                $priceStock->save();

                // Optional: Log stock changes
                \Log::info("Stock deducted: Product ID {$item->product_id}, Quantity: {$item->quantity}, Remaining: {$priceStock->quantity}");
            }

            // Calculate charges
            $subtotal = $transaction->subtotal;
            $taxAmount = $subtotal * ($request->tax_percent / 100);
            $discountAmount = $subtotal * ($request->discount_percent / 100);
            $grandTotal = ($subtotal - $discountAmount) + $taxAmount + $request->shipping;

            // Handle customer
            $customerId = $request->customer_id;
            if ($customerId === 'Walk in Customer' || empty($customerId) || $customerId === 'null') {
                $customerId = null;
            }

            // Update transaction with final totals
            $transaction->update([
                'tax' => $taxAmount,
                'discount' => $discountAmount,
                'shipping' => $request->shipping,
                'grand_total' => $grandTotal,
                'customer_id' => $customerId,
                'status' => 'completed'
            ]);

            // Add payment method
            TransactionMethod::create([
                'transaction_id' => $transaction->id,
                'method' => $request->payment_method,
                'amount' => $grandTotal,
                'reference' => 'POS-' . now()->format('YmdHis')
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Transaction completed successfully and stock updated!',
                'transaction_code' => $transaction->transaction_code,
                'grand_total' => $grandTotal,
                'transaction_id' => $transaction->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Transaction completion failed: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to complete transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Void/Cancel transaction
     */

    public function voidTransaction(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'transaction_id' => 'required|exists:transactions,id'
            ]);

            $transaction = Transaction::where('id', $request->transaction_id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->firstOrFail();

            // Delete transaction items and transaction
            TransactionItem::where('transaction_id', $transaction->id)->delete();
            $transaction->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Transaction voided successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to void transaction'
            ], 500);
        }
    }

    /**
     * ✅ Get transaction history
     */
    public function getTransactionHistory()
    {
        try {
            $transactions = Transaction::with(['customer', 'items.product', 'methods'])
                ->where('user_id', Auth::id())
                ->where('status', 'completed')
                ->latest()
                ->take(50)
                ->get();

            return response()->json([
                'status' => true,
                'transactions' => $transactions
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to load transaction history'
            ], 500);
        }
    }
}