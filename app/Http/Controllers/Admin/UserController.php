<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Not really used for MD5 but good specific practice
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Only show participants, likely exclude admin or filter by role
        $users = User::where('role', 'participant')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'origin' => 'nullable|string|max:255',
            'password' => 'required|string|min:4',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'origin' => $validated['origin'] ?? null,
            'password' => md5($validated['password']), // Using MD5 as requested
            'role' => 'participant',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Peserta berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Ensure we only edit participants
        if($user->role !== 'participant') {
             return redirect()->route('admin.users.index')->with('error', 'Hanya dapat mengedit data peserta.');
        }
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'origin' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:4',
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'origin' => $validated['origin'] ?? null,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = md5($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data peserta berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if($user->role !== 'participant') {
             return redirect()->route('admin.users.index')->with('error', 'Hanya dapat menghapus data peserta.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Peserta berhasil dihapus!');
    }
}
