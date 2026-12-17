<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = User::where('role', User::ROLE_MEMBER)
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->toString();
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $data['role'] = User::ROLE_MEMBER;

        User::create($data); // password di-hash otomatis lewat cast 'hashed'

        return redirect()->route('admin.members.index')
            ->with('success', __('messages.member_created'));
    }

    public function show(User $member)
    {
        $this->ensureMember($member);

        $member->load('loans.book');

        return view('admin.members.show', compact('member'));
    }

    public function edit(User $member)
    {
        $this->ensureMember($member);

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        $this->ensureMember($member);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($member->id),
            ],
            'phone'    => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $member->update($data);

        return redirect()->route('admin.members.index')
            ->with('success', __('messages.member_updated'));
    }

    public function destroy(User $member)
    {
        $this->ensureMember($member);

        if ($member->loans()->whereNull('returned_at')->exists()) {
            return back()->with('error', __('messages.member_has_loans'));
        }

        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', __('messages.member_deleted'));
    }

    private function ensureMember(User $user): void
    {
        abort_unless($user->isMember(), 404);
    }
}
