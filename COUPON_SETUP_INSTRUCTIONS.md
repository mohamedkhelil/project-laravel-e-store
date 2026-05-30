# ✅ Quick Setup - Coupon Discount System

## Step 1: Run Migration ✓
```bash
php artisan migrate
```

This adds these columns to the `orders` table:
- `subtotal` - Original price before discount
- `coupon_code` - The code used
- `discount_percentage` - E.g., 10, 20, 30
- `discount_amount` - Dollar amount saved

---

## Step 2: Test the Feature

### Option A: Manual Testing
1. Start server: `php artisan serve --port=8001`
2. Open: http://127.0.0.1:8001
3. Login with: demo@example.com / password
4. Go to Products and add items to cart
5. Go to Cart page
6. Click "Apply Coupon" button
7. Enter coupon code: `SAVE10` (or `SAVE20`, `WELCOME`)
8. See discount applied instantly ✓
9. Click "Proceed to Checkout"
10. Fill in shipping address
11. Click "Create Order"
12. **Check order page - discount should be applied to final price!** ✓

### Option B: Run Automated Tests
```bash
php artisan test tests/Feature/CouponOrderDiscountTest.php
```

Expected: 6 tests passed ✓

---

## Valid Coupon Codes

| Code | Discount |
|------|----------|
| **SAVE10** | 10% off |
| **SAVE20** | 20% off |
| **WELCOME** | 15% off |
| **SUMMER** | 25% off |
| **FLASH** | 30% off |
| **FRIEND** | 5% off |

---

## What Should Happen

### In Cart (BEFORE checkout)
- Add items to cart
- Click "Apply Coupon"
- Enter `SAVE20`
- See live calculation:
  - Subtotal: $100
  - Discount (20%): -$20
  - Tax (10%): $8
  - **Total: $88** ✓

### At Order Confirmation
- Order shows full breakdown
- Coupon code displayed: `SAVE20`
- Discount percentage: 20%
- Discount amount: -$20
- Tax calculated on discounted amount ($80 × 10% = $8)
- Final total correctly shows: **$88** ✓

---

## How Cart Calculation Works

```
Original Subtotal:         $100.00
Coupon Code Applied:       SAVE20 (20%)
Discount Amount:          -$20.00
────────────────────────────────
Subtotal After Discount:   $80.00
Tax (10% of $80):          $8.00
Shipping (>=$50 free):     $0.00
────────────────────────────────
FINAL TOTAL:              $88.00 ✓
```

---

## If You Get Errors

### Error: "Unknown column 'subtotal'"
**Solution:** Run migration!
```bash
php artisan migrate
```

### Error: "Coupon code not recognized"
**Solution:** Use one of the valid codes above

### Error: "Discount not showing on order"
**Solution:** Check that:
1. Migration ran successfully
2. Coupon was applied before checkout
3. You proceeded to checkout
4. Order was created successfully

---

## Files That Were Changed

**Created:**
- `app/Http/Controllers/CouponController.php`
- `tests/Feature/CouponFeatureTest.php`
- `tests/Feature/CouponOrderDiscountTest.php`
- `database/migrations/2026_05_28_000000_add_coupon_to_orders.php`

**Modified:**
- `app/Http/Controllers/OrderController.php` - Now applies discount
- `app/Models/Order.php` - Added discount fields
- `resources/views/cart_index.blade.php` - Live discount display
- `resources/views/orders_show.blade.php` - Shows discount on order
- `routes/web.php` - Added coupon API routes

---

## Database Schema Added

```sql
ALTER TABLE orders ADD COLUMN subtotal DECIMAL(12,2) DEFAULT 0;
ALTER TABLE orders ADD COLUMN coupon_code VARCHAR(255) NULLABLE;
ALTER TABLE orders ADD COLUMN discount_percentage INT DEFAULT 0;
ALTER TABLE orders ADD COLUMN discount_amount DECIMAL(10,2) DEFAULT 0;
```

---

## Next Steps

1. ✓ Run: `php artisan migrate`
2. ✓ Test in app: Add items → Apply coupon → Checkout
3. ✓ Verify discount applied to order
4. ✓ Run tests: `php artisan test tests/Feature/CouponOrderDiscountTest.php`

**Everything should work now!** 🎉
