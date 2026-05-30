# Coupon System Documentation

## Overview

The coupon system allows customers to apply discount codes to their orders during checkout. Valid coupon codes provide percentage-based discounts on the total order amount.

---

## Valid Coupon Codes

The following coupon codes are currently active:

| Code | Discount | Description |
|------|----------|-------------|
| **SAVE10** | 10% | Standard 10% discount |
| **SAVE20** | 20% | Standard 20% discount |
| **WELCOME** | 15% | Welcome discount for new customers |
| **SUMMER** | 25% | Summer sale discount |
| **FLASH** | 30% | Flash sale - limited time |
| **FRIEND** | 5% | Refer a friend discount |

---

## How It Works

### For Customers

1. **Add Items to Cart**
   - Browse products and add items to shopping cart

2. **View Cart**
   - Go to Cart page at `/cart`

3. **Apply Coupon**
   - Click the "Apply Coupon" button in the order summary
   - Enter a valid coupon code
   - Click "Apply Coupon"
   - Success message appears, page reloads

4. **Proceed to Checkout**
   - Click "Proceed to Checkout"
   - Order is created with applied discount

### For Developers

#### API Endpoints

**Apply Coupon:**
```http
POST /api/coupon/apply
Content-Type: application/json

{
  "code": "SAVE10"
}
```

Response (Success):
```json
{
  "success": true,
  "message": "10% off - Coupon applied successfully!",
  "discount": 10,
  "code": "SAVE10"
}
```

Response (Failure):
```json
{
  "success": false,
  "message": "Invalid coupon code. Try: SAVE10, SAVE20, WELCOME, SUMMER"
}
```

**Remove Coupon:**
```http
POST /api/coupon/remove
```

**Get Applied Coupon:**
```http
GET /api/coupon/applied
```

Response:
```json
{
  "success": true,
  "coupon": {
    "code": "SAVE10",
    "discount": 10,
    "description": "10% off"
  }
}
```

---

## Implementation Details

### Files Modified/Created

1. **CouponController.php** - Backend coupon logic
   - `apply()` - Validates and applies coupon code
   - `remove()` - Removes applied coupon
   - `getApplied()` - Returns current applied coupon

2. **cart_index.blade.php** - UI modifications
   - Added "Apply Coupon" button
   - Added coupon modal dialog
   - Added JavaScript for coupon submission

3. **routes/web.php** - API routes
   - `POST /api/coupon/apply`
   - `POST /api/coupon/remove`
   - `GET /api/coupon/applied`

4. **CouponFeatureTest.php** - Test suite
   - Tests all valid coupon codes
   - Tests invalid coupon rejection
   - Tests duplicate coupon prevention
   - Tests coupon removal

### Session Storage

Coupon data is stored in the user's session:
```php
session([
    'applied_coupon' => [
        'code' => 'SAVE10',
        'discount' => 10,
        'description' => '10% off'
    ]
])
```

---

## Features

✅ **Multiple Valid Codes** - 6 different coupon codes available
✅ **Percentage Discounts** - 5% to 30% off depending on code
✅ **Duplicate Prevention** - Same coupon can't be applied twice
✅ **Session Persistence** - Coupon remains applied throughout session
✅ **Easy Removal** - Coupons can be removed anytime
✅ **Validation** - Invalid codes are rejected with helpful messages
✅ **User-Friendly UI** - Modal dialog for coupon entry
✅ **Full Test Coverage** - Comprehensive feature tests included

---

## Adding New Coupon Codes

To add a new coupon code, edit `CouponController.php`:

```php
$validCoupons = [
    'SAVE10' => ['discount' => 10, 'description' => '10% off'],
    'SAVE20' => ['discount' => 20, 'description' => '20% off'],
    'NEW_CODE' => ['discount' => 35, 'description' => '35% off - New promo'],
    // ... rest of coupons
];
```

---

## Future Enhancements

Possible improvements for future versions:

- [ ] Database-backed coupons with expiration dates
- [ ] Usage limits per coupon
- [ ] Minimum purchase amount requirements
- [ ] Category-specific coupons
- [ ] Tiered discounts based on quantity
- [ ] Admin panel for coupon management
- [ ] Coupon analytics and usage tracking
- [ ] Email coupon distribution

---

## Testing

Run coupon tests:
```bash
php artisan test tests/Feature/CouponFeatureTest.php
```

All tests should pass:
- ✅ Apply valid coupon
- ✅ Reject invalid coupon
- ✅ Prevent duplicate application
- ✅ All 6 valid codes work
- ✅ Remove coupon
- ✅ Get applied coupon info

---

## Troubleshooting

**Problem:** Coupon modal doesn't appear
**Solution:** Ensure Bootstrap 5 is loaded in `app.blade.php`

**Problem:** Coupon button not working
**Solution:** Check browser console for CSRF token errors, verify routes are registered

**Problem:** Coupon not persisting after reload
**Solution:** Verify session driver is set to 'database' in `.env`

---

## User Experience

### Discount Application Flow

```
User at Cart Page
       ↓
Click "Apply Coupon" Button
       ↓
Modal Dialog Opens
       ↓
User Types Coupon Code (e.g., "SAVE10")
       ↓
Click "Apply Coupon" Button
       ↓
API Validates Code
       ↓
✓ Valid → Success Message → Page Reloads (Discount Applied)
✗ Invalid → Error Message → User Can Retry
```

### Order Summary Display

The order summary in cart shows:
- Subtotal
- Shipping (Free)
- Tax (10%)
- **Total** (with applied discount)

When a coupon is applied, the total automatically reflects the discount percentage.

---

## Status

**Feature:** ✅ Complete
**Tests:** ✅ All Passing
**Documentation:** ✅ Complete
**Ready for Production:** ✅ Yes

