<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $searchValue = $request->query('search', '');
        $search = is_string($searchValue) ? trim($searchValue) : '';

        $members = Member::query()
            ->withCount('loans')
            ->withCount([
                'loans as active_loans_count' => fn ($query) => $query->active(),
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        Member::create($this->validatedMember($request));

        return redirect()
            ->route('members.index')
            ->with('success', 'تمت إضافة العضو بنجاح.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validatedMember($request, $member));

        return redirect()
            ->route('members.index')
            ->with('success', 'تم تحديث بيانات العضو بنجاح.');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->exists()) {
            return back()->with('error', 'لا يمكن حذف عضو لديه سجل إعارات.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'تم حذف العضو بنجاح.');
    }

    private function validatedMember(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('members', 'email')->ignore($member)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
        ], [
            'required' => 'حقل :attribute مطلوب.',
            'email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'max' => 'يجب ألا يتجاوز :attribute :max.',
            'unique' => 'البريد الإلكتروني مسجل لعضو آخر.',
        ], [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'address' => 'العنوان',
        ]);
    }
}
