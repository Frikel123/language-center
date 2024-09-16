<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::paginate(config('app.max_number_of_pagination'));
        return view('admin.index', compact('admins'));
    }

    public function create()
    {
        Gate::authorize('modify', Auth::user());
        return view('admin.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('modify', Auth::user());
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'email' => 'required|email|unique:professeurs',
        ]);
        $validatedData['password'] = Hash::make($validatedData['password']);



        Admin::create($validatedData);

        return redirect()->route('admins.index')->with('success', 'Admin created successfully.');
    }



    public function edit(Admin $admin)
    {
        Gate::authorize('modify', Auth::user());
        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        Gate::authorize('modify', Auth::user());
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|',

        ]);

        $admin->update($validatedData);

        return redirect()->route('admins.index')->with('success', 'Admin updated successfully.');
    }



    public function destroy(Admin $admin)
    {
        Gate::authorize('modify', Auth::user());
        $admin->delete();
        return redirect()->route('admins.index')->with('success', 'admin deleted successfully.');
    }
}
