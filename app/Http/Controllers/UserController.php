<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $users = User::all();
        $users = User::whereNotIn('user_type', ['SuperAdmin'])->get();

        return view('pages.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.users.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = Role::where('name', 'User')->first();

        $user = new User();
        $user->name = $request->name;
        $user->full_name = $request->filled('full_name') ? $request->full_name : $request->name;
        $user->father_name = $request->father_name;
        $user->cnic = $request->cnic;
        $user->phone = $request->phone;
        $user->mobile = $request->mobile;
        $user->address = $request->address;
        $user->picture = $request->picture;
        $user->modules = $request->modules ?? [];
        // Generate fallback email if not supplied
        $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)$request->name));
        $user->email = $request->filled('email') ? $request->email : ($cleanName . rand(100, 999) . '@aftabtraders.com');
        $user->password = bcrypt($request->password ?: 'password123');

        if ($request->has('is_admin') || $request->account_type === 'Administrator') {
            $user->user_type = 'Administrator';
        } else {
            $user->user_type = 'User';
        }

        if ($role) {
            $user->role_id = $role->id;
        }

        $user->save();

        return redirect()->back()->with('success', 'User Saved Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);

        return view('pages.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->full_name = $request->filled('full_name') ? $request->full_name : $request->name;
        $user->father_name = $request->father_name;
        $user->cnic = $request->cnic;
        $user->phone = $request->phone;
        $user->mobile = $request->mobile;
        $user->address = $request->address;
        $user->picture = $request->picture;
        $user->modules = $request->modules ?? [];
        if ($request->filled('email')) {
            $user->email = $request->email;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->has('is_admin') || $request->account_type === 'Administrator') {
            $user->user_type = 'Administrator';
        } else {
            $user->user_type = 'User';
        }

        $user->save();

        return redirect()->back()->with('success', 'User Updated Successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if ($user) {
            $user->delete();
        }

        return redirect()->back()->with('success', 'User Deleted Successfully');
    }
}
