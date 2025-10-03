<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // عرض كل المستخدمين
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // عرض مستخدم واحد
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    // عرض فورم التعديل
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // تحديث المستخدم
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['name', 'email']));
        return redirect()->route('admin.users.index')->with('success', 'تم تحديث بيانات المستخدم ✅');
    }

    // حذف المستخدم
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'تم حذف المستخدم 🚮');
    }
}
