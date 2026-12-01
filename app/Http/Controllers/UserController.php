<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:'.User::class],
            'picture_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        $role = Role::firstOrCreate(['name' => 'User', 'guard_name' => 'web']);

        $user = new User();
        $user->name = $request->name;
        $user->full_name = $request->filled('full_name') ? $request->full_name : $request->name;
        $user->father_name = $request->father_name;
        $user->cnic = $request->cnic;
        $user->phone = $request->phone;
        $user->mobile = $request->mobile;
        $user->address = $request->address;
        $user->picture = $this->handlePictureUpload($request);
        $user->modules = $request->modules ?? [];
        $user->email = $request->filled('email')
            ? strtolower((string) $request->email)
            : $this->generateUniqueGmail((string) $request->name);
        $plainPassword = $request->filled('password') ? (string) $request->password : 'password123';
        $user->password = bcrypt($plainPassword);
        $user->setDisplayPassword($plainPassword);

        if ($request->has('is_admin') || $request->account_type === 'Administrator') {
            $user->user_type = 'Administrator';
        } else {
            $user->user_type = 'User';
        }

        if ($role) {
            $user->role_id = $role->id;
        }

        $user->save();

        if ($role) {
            $user->assignRole($role);
        }

        return redirect()->back()
            ->with('success', 'User Saved Successfully')
            ->with('active_form', $request->input('active_form', 'users_management'))
            ->with('active_tab', $request->input('active_tab', 'account'));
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

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'picture_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        $user->name = $request->name;
        $user->full_name = $request->filled('full_name') ? $request->full_name : $request->name;
        $user->father_name = $request->father_name;
        $user->cnic = $request->cnic;
        $user->phone = $request->phone;
        $user->mobile = $request->mobile;
        $user->address = $request->address;
        $user->picture = $this->handlePictureUpload($request, $user->picture);
        $user->modules = $request->modules ?? [];
        if ($request->filled('email')) {
            $user->email = strtolower((string) $request->email);
        }

        if ($request->filled('password')) {
            $plainPassword = (string) $request->password;
            $user->password = Hash::make($plainPassword);
            $user->setDisplayPassword($plainPassword);
        }

        if ($request->has('is_admin') || $request->account_type === 'Administrator') {
            $user->user_type = 'Administrator';
        } else {
            $user->user_type = 'User';
        }

        $user->save();

        return redirect()->back()
            ->with('success', 'User Updated Successfully')
            ->with('active_form', $request->input('active_form', 'users_management'))
            ->with('active_tab', $request->input('active_tab', 'account'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()
                ->with('error', 'User not found.')
                ->with('active_form', $request->input('active_form', 'users_management'))
                ->with('active_tab', $request->input('active_tab', 'account'));
        }

        if ($user->id === auth()->id() || $user->user_type === 'SuperAdmin') {
            return redirect()->back()
                ->with('error', 'This user account cannot be deleted.')
                ->with('active_form', $request->input('active_form', 'users_management'))
                ->with('active_tab', $request->input('active_tab', 'account'));
        }

        if ($user->picture && str_starts_with($user->picture, 'uploads/users/')) {
            $oldPath = public_path($user->picture);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }
        $user->delete();

        return redirect()->back()
            ->with('success', 'User Deleted Successfully')
            ->with('active_form', $request->input('active_form', 'users_management'))
            ->with('active_tab', $request->input('active_tab', 'account'));
    }

    /**
     * Generate a unique `<cleanname><3digits>@gmail.com` login email.
     */
    private function generateUniqueGmail(string $name): string
    {
        $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        if ($cleanName === '') {
            $cleanName = 'user';
        }

        for ($attempt = 0; $attempt < 50; $attempt++) {
            $email = $cleanName . random_int(100, 999) . '@gmail.com';
            if (!User::where('email', $email)->exists()) {
                return $email;
            }
        }

        foreach (range(100, 999) as $suffix) {
            $email = $cleanName . $suffix . '@gmail.com';
            if (!User::where('email', $email)->exists()) {
                return $email;
            }
        }

        return $cleanName . substr((string) now()->timestamp, -3) . random_int(10, 99) . '@gmail.com';
    }

    /**
     * Store an uploaded profile picture under public/uploads/users and return its relative path.
     */
    private function handlePictureUpload(Request $request, ?string $existingPicture = null): ?string
    {
        if (!$request->hasFile('picture_file')) {
            return $request->filled('picture') ? $request->picture : $existingPicture;
        }

        $file = $request->file('picture_file');
        if (!$file->isValid()) {
            return $existingPicture;
        }

        $uploadDir = public_path('uploads/users');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = time() . '_' . Str::random(8) . '.' . strtolower($extension);
        $file->move($uploadDir, $filename);

        if ($existingPicture && str_starts_with($existingPicture, 'uploads/users/')) {
            $oldPath = public_path($existingPicture);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        return 'uploads/users/' . $filename;
    }
}
