<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\Rules\Password;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = Admin::orderBy('created_at', 'desc')->get();

        return view('admin.admins', compact('admins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        Admin::create([
            'username' => $validated['username'],
            'nama_lengkap' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        return redirect()->route('admin.admins')->with('success', 'Admin account created successfully');
    }

    public function destroy($username)
    {
        $admin = Admin::findOrFail($username);

        // Prevent deleting yourself
        if ($admin->username === auth()->guard('admin')->user()->username) {
            return redirect()->route('admin.admins')->with('error', 'You cannot delete your own account');
        }

        $admin->delete();

        return redirect()->route('admin.admins')->with('success', 'Admin account deleted successfully');
    }
}
