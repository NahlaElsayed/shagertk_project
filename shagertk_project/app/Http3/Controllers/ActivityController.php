<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Mail\ActivityMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('user');

        // عرض للـ admin فقط الأنشطة من نوع "إضافة شجرة"
        if (auth()->user()->role === 'admin') { // تأكدي من اسم حقل الدور عندك
            $query->where('type', 'إضافة شجرة');
        }

        // فلترة بالحالة (إن وُجدت)
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        // فلترة بالبحث الحر (إن وُجد)
        if ($request->filled('search')) {
            $search = $request->string('search');

            $query->where(function ($q) use ($search) {
                $q->where('type', 'like', "%{$search}%")
                    ->orWhere('family_name', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('user_email', 'like', "%{$search}%")
                    ->orWhere('user_phone', 'like', "%{$search}%")
                    ->orWhere('user_message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // إرجاع البيانات بشكل paginate
        return response()->json(
            $query->orderBy('created_at', 'desc')->paginate(10)
        );
    }



    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email',
            'user_phone' => 'required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'family_name' => 'required|string|max:255',
            'user_message' => 'required|string',
        ]);

        $activity = Activity::create(array_merge(
            $request->only(['user_name', 'user_email', 'user_phone', 'family_name', 'user_message']),
            [
                'type' => 'إضافة شجرة',
                'family_tree_id' => null,
                'user_id' => Auth::id(),
                'status' => 'pending',
            ]
        ));


        Mail::to('shagertk@gmail.com')->send(new ActivityMail($activity));

        return response()->json(['message' => 'تم إرسال الطلب للشركة بنجاح'], 201);
    }


    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'status' => 'required|in:pending,approving,rejected',
        ]);

        $activity->update(['status' => $request->status]);

        $user = $activity->user;

        if ($user) {
            if ($request->status === 'approving') {
                // ترقيته
                $user->update(['role' => 'tree_creator']);
            } else {
                // لو رجعنا الحالة تاني لأي حاجة غير approving
                if ($user->role === 'tree_creator') {
                    $user->update(['role' => 'user']);
                    $activity->update(['family_tree_id' => null]);
                }
            }
        }

        return response()->json(['message' => 'تم تحديث حالة النشاط']);
    }
}
