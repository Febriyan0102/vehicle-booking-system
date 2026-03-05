<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('region');
        if ($request->filled('search')) $query->where(fn($q) => $q->where('name','like',"%{$request->search}%")->orWhere('email','like',"%{$request->search}%"));
        if ($request->filled('role'))   $query->where('role', $request->role);

        $users   = $query->latest()->paginate(15)->withQueryString();
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('users.index', compact('users', 'regions'));
    }

    public function create()
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('users.form', compact('regions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|min:8|confirmed',
            'role'           => 'required|in:admin,approver',
            'approver_level' => 'required_if:role,approver|nullable|in:1,2',
            'region_id'      => 'nullable|exists:regions,id',
            'phone'          => 'nullable|string|max:20',
            'is_active'      => 'boolean',
        ]);
        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        User::create($data);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();
        return view('users.form', compact('user', 'regions'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email|unique:users,email,' . $user->id,
            'password'       => 'nullable|min:8|confirmed',
            'role'           => 'required|in:admin,approver',
            'approver_level' => 'required_if:role,approver|nullable|in:1,2',
            'region_id'      => 'nullable|exists:regions,id',
            'phone'          => 'nullable|string|max:20',
            'is_active'      => 'boolean',
        ]);

        if (empty($data['password'])) unset($data['password']);
        else $data['password'] = Hash::make($data['password']);

        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}