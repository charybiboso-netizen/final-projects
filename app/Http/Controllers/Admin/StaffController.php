<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::where('role', 'staff')->latest()->paginate(10);
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'staff';
        $validated['status'] = 'active';
        $validated['staff_approved_at'] = now();

        User::create($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff account created successfully.');
    }

    public function edit(User $staff)
    {
        if ($staff->role !== 'staff') {
            abort(404);
        }
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        if ($staff->role !== 'staff') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $staff->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validated['password'] ?? null) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $staff->update($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff updated successfully.');
    }

    public function destroy(User $staff)
    {
        if ($staff->role !== 'staff') {
            abort(404);
        }
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff deleted successfully.');
    }

    public function pending()
    {
        $staff = User::where('role', 'staff')->whereNull('staff_approved_at')->latest()->paginate(10);
        return view('admin.staff.pending', compact('staff'));
    }

    public function approve(User $staff)
    {
        if ($staff->role !== 'staff') {
            abort(404);
        }
        $staff->update([
            'staff_approved_at' => now(),
            'status' => 'active',
        ]);
        return redirect()->route('admin.staff.pending')->with('success', 'Staff approved successfully.');
    }

    public function reject(User $staff)
    {
        if ($staff->role !== 'staff') {
            abort(404);
        }
        $staff->delete();
        return redirect()->route('admin.staff.pending')->with('success', 'Staff registration rejected.');
    }
}
