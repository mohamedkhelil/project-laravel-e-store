<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    /**
     * Apply coupon code to user session
     */
    public function apply(Request $request): JsonResponse
    {
        try {
            $code = strtoupper($request->input('code', ''));
            
            if (empty($code)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a coupon code'
                ]);
            }

            // List of valid coupons with their discount percentages
            $validCoupons = [
                'SAVE10' => ['discount' => 10, 'description' => '10% off'],
                'SAVE20' => ['discount' => 20, 'description' => '20% off'],
                'WELCOME' => ['discount' => 15, 'description' => '15% off - Welcome discount'],
                'SUMMER' => ['discount' => 25, 'description' => '25% off - Summer sale'],
                'FLASH' => ['discount' => 30, 'description' => '30% off - Flash sale'],
                'FRIEND' => ['discount' => 5, 'description' => '5% off - Refer a friend'],
            ];

            if (!isset($validCoupons[$code])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid coupon code. Try: SAVE10, SAVE20, WELCOME, SUMMER'
                ]);
            }

            // Check if coupon is already applied
            if (session('applied_coupon') && session('applied_coupon')['code'] === $code) {
                return response()->json([
                    'success' => false,
                    'message' => 'This coupon is already applied'
                ]);
            }

            $coupon = $validCoupons[$code];

            // Store applied coupon in session
            session([
                'applied_coupon' => [
                    'code' => $code,
                    'discount' => $coupon['discount'],
                    'description' => $coupon['description']
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => $coupon['description'] . ' - Coupon applied successfully!',
                'discount' => $coupon['discount'],
                'code' => $code
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing coupon: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove applied coupon
     */
    public function remove(): JsonResponse
    {
        try {
            session()->forget('applied_coupon');

            return response()->json([
                'success' => true,
                'message' => 'Coupon removed'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing coupon'
            ], 500);
        }
    }

    /**
     * Get applied coupon info
     */
    public function getApplied(): JsonResponse
    {
        $coupon = session('applied_coupon');

        return response()->json([
            'success' => true,
            'coupon' => $coupon
        ]);
    }
}
