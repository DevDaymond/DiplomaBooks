<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with(['department', 'roles'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->string('q')->toString();
                $query->where(function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'departments' => Department::query()->orderBy('name')->get(),
            'isSuperAdmin' => $request->user()->hasRole('super-admin'),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'নিজের অ্যাকাউন্টের ভূমিকা এখান থেকে পরিবর্তন করা যাবে না।');

        $isSuperAdmin = $request->user()->hasRole('super-admin');
        abort_if(! $isSuperAdmin && $user->hasAnyRole(['admin', 'super-admin']), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'role' => ['required', Rule::in($isSuperAdmin ? ['user', 'admin', 'super-admin'] : ['user'])],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'semester' => ['nullable', 'integer', 'between:1,8'],
        ]);

        $user->fill(collect($validated)->except('role')->all());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        $user->syncRoles(Role::findOrCreate($validated['role'], 'web'));

        return back()->with('success', 'ইউজারের তথ্য আপডেট হয়েছে।');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'নিজের অ্যাকাউন্ট অ্যাডমিন প্যানেল থেকে মুছতে পারবেন না।');

        $isSuperAdmin = $request->user()->hasRole('super-admin');
        abort_if(! $isSuperAdmin && $user->hasAnyRole(['admin', 'super-admin']), 403);
        abort_if(
            $user->hasRole('super-admin') && User::role('super-admin')->count() <= 1,
            422,
            'শেষ সুপার অ্যাডমিন অ্যাকাউন্ট মুছে ফেলা যাবে না।',
        );

        if ($user->profile_photo_path !== null && str_starts_with($user->profile_photo_path, 'profile-photos/'.$user->getKey().'/')) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->syncRoles([]);
        $user->delete();

        return back()->with('success', 'ইউজার অ্যাকাউন্ট মুছে ফেলা হয়েছে।');
    }
}
