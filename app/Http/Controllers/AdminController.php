<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        return view('admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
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
        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|',
           
        ]);

        $admin->update($validatedData);

        return redirect()->route('admins.index')->with('success', 'Admin updated successfully.');
    }



    public function destroy(Admin $admin)
    {

        $admin->delete();
        return redirect()->route('admins.index')->with('success', 'admin deleted successfully.');
    }
}
