<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{

    public function countPlans()
    {
        $count = Plan::count();

        return response()->json([
            'message' => 'عدد الباقات الحالية',
            'count' => $count
        ]);
    }

    // كل الخطط
    public function index()
    {
        return response()->json(Plan::latest()->paginate(10));
    }

    // إنشاء خطة جديدة
    public function store(Request $request)
    {
        $data = $request->validate([
            'plan' => 'required|in:primary,advanced,custom',
            'price' => 'required|numeric|min:0',
        ]);

        $plan = Plan::create($data);

        return response()->json(['message' => 'تمت إضافة الخطة بنجاح', 'plan' => $plan], 201);
    }

    // عرض خطة محددة
    public function show(Plan $plan)
    {
        return response()->json($plan);
    }

    // تعديل خطة
    public function update(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'plan' => 'sometimes|in:primary,advanced,custom',
            'price' => 'sometimes|numeric|min:0',
        ]);

        $plan->update($data);

        return response()->json(['message' => 'تم تعديل الخطة بنجاح', 'plan' => $plan]);
    }

    // حذف خطة
    public function destroy(Plan $plan)
    {
        $plan->delete();
        return response()->json(['message' => 'تم حذف الخطة بنجاح']);
    }
}
