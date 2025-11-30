<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TreeTemplate;

class TreeTemplateController extends Controller
{
    public function index()
    {
        $templates = TreeTemplate::all();
        
        // Separate free and paid templates
        // Free templates: price is 0 or null
        // Paid templates: price is greater than 0
        $freeTemplates = $templates->filter(function($template) {
            $price = $template->price ?? 0;
            return $price == 0 || $price == null;
        })->values();
        
        $paidTemplates = $templates->filter(function($template) {
            $price = $template->price ?? 0;
            return $price > 0;
        })->values();
        
        return response()->json([
            'free' => $freeTemplates,
            'paid' => $paidTemplates,
            'all' => $templates
        ]);
    }

    public function update(Request $request, $id)
    {
        $template = TreeTemplate::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_default' => 'nullable',
        ]);

        // Handle is_default checkbox (can be '1', '0', true, false, or null)
        if ($request->has('is_default')) {
            $validated['is_default'] = filter_var($request->is_default, FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($template->image) {
                \Storage::disk('public')->delete($template->image);
            }
            $validated['image'] = $request->file('image')->store('templates', 'public');
        }

        $template->update($validated);

        return response()->json([
            'message' => 'تم تحديث القالب بنجاح',
            'template' => $template->fresh()
        ], 200);
    }

    public function show($id)
    {
        $template = TreeTemplate::findOrFail($id);
        return response()->json($template);
    }
}
