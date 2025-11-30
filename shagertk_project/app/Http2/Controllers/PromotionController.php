<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index()
    {
        return response()->json(Promotion::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|string',
            'message' => 'required|string',
        ]);

        $promotion = Promotion::create($data);
        return response()->json(['message' => 'تم إنشاء العرض بنجاح', 'promotion' => $promotion]);

        $data = $request->validate([
            'title' => 'required|string',
            'end_date' => 'required|date',
            'background_image' => 'nullable|image',
        ]);

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('promotions', 'public');
        }

        $promotion = Promotion::create($data);
        return response()->json(['message' => 'تم إنشاء العرض الترويجي بنجاح', 'promotion' => $promotion]);
    }

    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);
        $promotion->update($request->only([
            'title',
            'start_date',
            'end_date',
            'discount_type',
            'discount_value',
            'message',
            'is_active'
        ]));
        return response()->json(['message' => 'تم تحديث العرض بنجاح', 'promotion' => $promotion]);

        $promotion = Promotion::findOrFail($id);
        $promotion->update($request->only(['title', 'end_date', 'is_active']));
        return response()->json(['message' => 'تم تحديث العرض الترويجي بنجاح', 'promotion' => $promotion]);
    }
}
