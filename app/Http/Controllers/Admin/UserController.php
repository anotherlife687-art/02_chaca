<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
public function index(Request $request)
{
    $users = User::when($request->search, function ($query) use ($request) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    })
    ->orderByRaw("
        CASE role
            WHEN 'admin' THEN 1
            WHEN 'guru' THEN 2
            WHEN 'siswa' THEN 3
            ELSE 4
        END
    ")
    ->orderBy('created_at', 'desc')
    ->paginate(10)
->withQueryString();


    return view('admin.users.index', compact('users'));
}




    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'name'        => 'required|string|max:255',
        'email'       => 'required|email|unique:users',
        'password'    => 'required|min:6',
        'role'        => 'required|in:admin,guru,siswa',
        'gender'      => 'nullable|in:male,female',
        'address'     => 'nullable|string',
        'birth_place' => 'nullable|string|max:255',
        'birth_date'  => 'nullable|date',
        'no_hp'       => ['required', 'regex:/^[0-9]{12,13}$/'],
    ]);

    // 📸 UPLOAD PHOTO
    $photoName = null;
    if ($request->hasFile('photo')) {
        $photoName = time().'.'.$request->photo->extension();
        $request->photo->storeAs('users', $photoName, 'public');
    }

    User::create([
        'name'        => $request->name,
        'email'       => $request->email,
        'password'    => Hash::make($request->password),
        'role'        => $request->role,
        'gender'      => $request->gender,
        'address'     => $request->address,
        'birth_place' => $request->birth_place,
        'birth_date'  => $request->birth_date,
        'no_hp'       => $request->no_hp,
        'photo'       => $photoName,
    ]);

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'User berhasil ditambahkan');
}

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
{
    $request->validate([
        'name'  => 'required',
        'email' => 'required|email|unique:users,email,'.$user->id,
        'role'  => 'required',
        'no_hp' => ['required', 'regex:/^[0-9]{12,13}$/'],
    ]);

    $data = $request->only([
        'name','email','role','gender',
        'address','birth_place','birth_date','no_hp'
    ]);

    // PASSWORD OPTIONAL
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    // PHOTO OPTIONAL
    if ($request->hasFile('photo')) {
        $photoName = time().'.'.$request->photo->extension();
        $request->photo->storeAs('users', $photoName, 'public');
        $data['photo'] = $photoName;
    }

    $user->update($data);

    return redirect()->route('admin.users.index')
        ->with('success','User berhasil diupdate');
}

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus');
    }
}