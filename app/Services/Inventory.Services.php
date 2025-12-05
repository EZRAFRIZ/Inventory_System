<?php

namespace App\Services;

use App\Models\Product; // Assuming your main product model is named 'Product'
use App\Models\Purchase; // Assuming a model to track purchases
use App\Models\InventoryBatch; // Needed for expiration tracking
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * 1. Auto-update stock after purchase and 3. Vendor purchase linking.
     * This method handles creating the purchase record and updating the product stock.
     *
     * @param array $data Must contain product_id, vendor_id, and quantity.
     * @return Purchase
     */
    public function handlePurchase(array $data): Purchase
    {
        // We wrap the operation in a database transaction to ensure atomicity.
        return DB::transaction(function () use ($data) {

            // This handles Vendor Purchase Linking (Assuming $data['vendor_id'] exists)
            $purchase = Purchase::create($data);

            // Auto-update stock after purchase
            $product = Product::find($data['product_id']);

            if ($product) {
                // Assuming 'quantity' is the purchased amount
                $product->stock_quantity += $data['quantity'];
                $product->save();
            }

            return $purchase;
        });
    }

    /**
     * 2. Auto-adjust stock on stock-in/out (for manual adjustments, breakage, etc.).
     *
     * @param int $productId The ID of the product to adjust.
     * @param int $quantityChange The amount to change (Positive for stock-in, negative for stock-out).
     * @param string $reason The reason for the adjustment (e.g., 'Breakage', 'Cycle Count').
     * @return bool
     */
    public function adjustStock(int $productId, int $quantityChange, string $reason): bool
    {
        $product = Product::find($productId);

        if ($product) {
            // You should also create a StockAdjustment model record here for tracking history.

            $product->stock_quantity += $quantityChange;
            $product->save();
            return true;
        }
        return false;
    }

    /**
     * 4. Low-stock detection.
     * Finds products where the current stock is below or equal to the defined threshold.
     * * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getLowStockProducts()
    {
        // Assuming your Product model has a 'low_stock_threshold' column.
        return Product::whereRaw('stock_quantity <= low_stock_threshold')->get();
    }

    /**
     * 5. Expiration warnings.
     * Finds inventory batches expiring within a specific number of days.
     * * @param int $days The warning window in days (e.g., 30 days).
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getExpiringInventory(int $days = 30)
    {
        // This requires tracking inventory by batch (InventoryBatch model)
        $expirationDateLimit = Carbon::now()->addDays($days);

        return InventoryBatch::whereDate('expiration_date', '<=', $expirationDateLimit)
                            ->with('product') // Eager load the related product
                            ->get();
    }
}
