<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\FamilyDataMember;
use App\Models\FamilyTree;
use App\Models\Message;
use App\Notifications\ComplaintReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class ComplaintController extends Controller
{
    private function getFamilyTreeId($user)
    {
        if ($user->role === 'tree_creator') {
            $familyTree = FamilyTree::where('user_id', $user->id)->first();
            return $familyTree ? $familyTree->id : null;
        } else {
            $member = FamilyDataMember::where('user_id', $user->id)->first();
            return $member ? $member->family_tree_id : null;
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:financial,other,behavioral,technical',
            'details' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $user = Auth::user();
        $familyTreeId = $this->getFamilyTreeId($user);

        // حفظ الملف إذا وجد
        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('complaints', 'public');
        }

        // إنشاء الشكوى
        $complaint = Complaint::create([
            'user_id' => $user->id,
            'family_tree_id' => $familyTreeId,
            'title' => $request->title,
            'type' => $request->type,
            'details' => $request->details,
            'attachment' => $path,
        ]);

        // إنشاء الرسالة مرتبطة بنفس الـ family_tree
        Message::create([
            'user_id' => $user->id,
            'family_tree_id' => $familyTreeId,
            'type' => $request->type,
            'message' => "عنوان الشكوى: " . $request->title .
                "\nنوع الشكوى: " . $request->type .
                "\nالتفاصيل: " . $request->details,
            'status' => 'unanswered',
        ]);

        $companyEmail = "engn25522@gmail.com";
        Notification::route('mail', $companyEmail)
            ->notify(new ComplaintReceived($complaint, $user));

        return response()->json(['message' => 'تم إرسال الشكوى بنجاح!']);
    }

    public function index()
    {
        $complaints = \App\Models\Complaint::with('familyTree')->get();

        $result = $complaints->map(function ($complaint) {
            return [
                'id' => $complaint->id,
                'title' => $complaint->title,
                'type' => $complaint->type,
                'status' => $complaint->status,
                'tree_name' => $complaint->familyTree?->tree_name,
                'created_at' => $complaint->created_at,
            ];
        });

        return response()->json($result);
    }


    public function show($id)
    {
        $user = Auth::user();
        $familyTreeId = $this->getFamilyTreeId($user);

        $complaint = Complaint::with(['familyTree', 'user'])
            ->where('user_id', $user->id)
            ->where('family_tree_id', $familyTreeId)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json([
            'id' => $complaint->id,
            'title' => $complaint->title,
            'type' => $complaint->type,
            'status' => $complaint->status,
            'family_tree_id' => $complaint->family_tree_id,
            'tree_name' => $complaint->familyTree?->tree_name,
            'user' => $complaint->user,
        ]);
    }
}
