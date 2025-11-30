<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        // 1- نجيب الخطة اللي المستخدم اختارها
        $plan = Plan::findOrFail($request->plan_id);

        $subscription = Subscription::create([
            'plan_id'        => $plan->id,
            'start_date'     => now(),
            'end_date'       => now()->addDays($plan->duration_in_days),
            'status'         => 'active',
            'payment_id'     => $request->payment_id ?? null,
            'payment_status' => $request->payment_status ?? 'pending',
        ]);


        return response()->json([
            'message'      => 'تم حفظ الاشتراك والدفع بنجاح',
            'subscription' => $subscription
        ]);
    }

    public function callback(Request $request)
    {
        // هنا تستقبل بيانات Moyasar وتحدث الاشتراك
        $subscription = Subscription::where('payment_id', $request->id)->first();

        if ($subscription) {
            $subscription->update([
                'payment_status' => $request->status,
                'status'         => $request->status === 'paid' ? 'active' : 'suspended',
            ]);
        }

        return response()->json([
            'message' => 'تم تحديث حالة الدفع',
            'data'    => $request->all()
        ]);
    }
}
