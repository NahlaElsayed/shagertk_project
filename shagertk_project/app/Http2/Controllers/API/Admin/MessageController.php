<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::with(['user', 'familyTree']);

        if ($request->has('only_complaints') && $request->only_complaints == '1') {
            $query->whereIn('type', ['behavioral', 'technical', 'financial', 'other']);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;

            // خرائط للترجمة بين العربية والإنجليزية
            $typeMap = [
                'استفسار' => 'inquiry',
                'سلوكي' => 'behavioral',
                'سلوكية' => 'behavioral',
                'تقني' => 'technical',
                'فني' => 'technical',
                'فنية' => 'technical',
                'مالي' => 'financial',
                'مالية' => 'financial',
                'أخرى' => 'other',
            ];

            $statusMap = [
                'لم يتم الرد' => 'unanswered',
                'تحت المراجعة' => 'under_review',
                'تم الرد' => 'answered',
                'pending' => 'under_review',
                'completed' => 'answered',
            ];

            // البحث بالعربية والإنجليزية
            $query->where(function ($q) use ($search, $typeMap, $statusMap) {
                $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('phone', 'like', "%$search%");
                })
                    ->orWhere('family_name', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%")
                    ->orWhere(function ($q3) use ($search, $typeMap) {
                        // البحث بنوع الرسالة (عربي/إنجليزي)
                        foreach ($typeMap as $arabic => $english) {
                            if (str_contains($arabic, $search) || str_contains($english, $search)) {
                                $q3->orWhere('type', $english);
                            }
                        }
                    })
                    ->orWhere(function ($q4) use ($search, $statusMap) {
                        // البحث بحالة الرسالة (عربي/إنجليزي)
                        foreach ($statusMap as $arabic => $english) {
                            if (str_contains($arabic, $search) || str_contains($english, $search)) {
                                $q4->orWhere('status', $english);
                            }
                        }
                    });
            });
        }

        $messages = $query->latest()->paginate(6);

        // ترجمة نوع الرسالة داخل النتائج
        $translatedTypes = [
            'inquiry' => 'استفسار',
            'behavioral' => 'سلوكي',
            'technical' => 'تقني',
            'financial' => 'مالي',
            'other' => 'أخرى',
        ];

        $translatedStatuses = [
            'unanswered' => 'لم يتم الرد',
            'under_review' => 'تحت المراجعة',
            'answered' => 'تم الرد',
        ];

        $messages->getCollection()->transform(function ($item) use ($translatedTypes, $translatedStatuses) {
            $item->translated_type = $translatedTypes[$item->type] ?? $item->type;
            $item->translated_status = $translatedStatuses[$item->status] ?? $item->status;
            $item->family_tree_id = $item->family_tree_id;
            $item->family_tree_name = $item->familyTree?->tree_name ?? null;
            return $item;
        });

        return response()->json($messages);
    }


    public function show($id)
    {
        $message = Message::with('user')->findOrFail($id);
        $message->family_tree_id = $message->family_tree_id;
        return response()->json($message);
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:unanswered,under_review,answered'
        ]);

        $message = Message::findOrFail($id);
        $message->status = $request->status;
        $message->save();

        return response()->json(['message' => 'تم تحديث الحالة بنجاح']);
    }


    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return response()->json(['message' => 'تم حذف الرسالة']);
    }
}
