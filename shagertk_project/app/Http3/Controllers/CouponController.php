<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {
        return response()->json(Coupon::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'client_discount_type' => 'required|in:percentage,fixed',
            'product_discount_type' => 'required|in:subscription,plan',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'usage_limit_total' => 'required|integer|min:1',
            'usage_limit_per_user' => 'required|integer|min:1',
            'discount_value' => 'required|string',
            'expiry_date' => 'required|date',
            'logo' => 'nullable|image',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('coupons', 'public');
        }

        $coupon = Coupon::create($data);
        return response()->json(['message' => 'تم إنشاء الكوبون بنجاح', 'coupon' => $coupon]);
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $data = $request->validate([
            'client_discount_type' => 'sometimes|in:percentage,fixed',
            'product_discount_type' => 'sometimes|in:subscription,plan',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'usage_limit_total' => 'sometimes|integer|min:1',
            'usage_limit_per_user' => 'sometimes|integer|min:1',
            'discount_value' => 'sometimes|string',
            'expiry_date' => 'sometimes|date',
            'is_active' => 'sometimes|boolean',
            'logo' => 'nullable|image',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('coupons', 'public');
        }

        $coupon->update($data);
        return response()->json(['message' => 'تم تحديث الكوبون بنجاح', 'coupon' => $coupon]);
    }

    public function check(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)
            ->where('is_active', true)
            ->where('expiry_date', '>=', now())
            ->first();

        if (!$coupon) {
            return response()->json(['valid' => false, 'message' => 'الكوبون غير صالح أو منتهي']);
        }

        // تحديد إذا كان الخصم نسبة أو قيمة
        if ($coupon->client_discount_type === 'percent') {
            return response()->json([
                'valid' => true,
                'discount_percent' => $coupon->discount_value,
                'discount_amount' => null,
            ]);
        } else {
            return response()->json([
                'valid' => true,
                'discount_amount' => $coupon->discount_value,
                'discount_percent' => null,
            ]);
        }
    }
}
