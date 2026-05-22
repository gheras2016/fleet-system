<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | عرض المستخدمين
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $users = User::with('branch')->get();
        return view('users.index', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة إنشاء مستخدم
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('users.create');
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ مستخدم جديد
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6|confirmed',
            'role'         => 'required|in:admin,supervisor,employee',
            'gender_scope' => 'required|in:male,female', // ❌ حذف both
            'branch_id'    => 'nullable|exists:branches,id',
        ]);

        $data = [
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => $request->role,
            'gender_scope'  => $request->gender_scope,
            'remember_token'=> null,
        ];

        // 🔥 حفظ الفرع (الأدمن والمشرف فقط)
        if (auth()->user()->role !== 'employee') {
            $data['branch_id'] = $request->branch_id;
        }

        // 🔥 صلاحيات الموظف
        if ($request->role === 'employee') {
            $data['assigned_stages'] = $request->assigned_stages ?? [];
            $data['assigned_grades'] = $request->assigned_grades ?? [];
        }

        User::create($data);

        return redirect()->route('users.index');
    }

    /*
    |--------------------------------------------------------------------------
    | عرض مستخدم
    |--------------------------------------------------------------------------
    */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة تعديل مستخدم
    |--------------------------------------------------------------------------
    */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | تحديث بيانات المستخدم
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, User $user)
    {
        // 🔒 منع تغيير دور المدير
        if ($user->role === 'admin' && $request->role !== 'admin') {
            abort(403, 'لا يمكن تغيير دور مدير النظام');
        }

        // 🔥 التحقق الأساسي
        $request->validate([
            'name'         => 'required',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'role'         => 'required|in:admin,supervisor,employee',
            'gender_scope' => 'required|in:male,female', // ❌ حذف both
            'branch_id'    => 'nullable|exists:branches,id',
            'password'     => 'nullable|min:6|confirmed', // ✔ كلمة المرور اختيارية
        ]);

        $data = [
            'name'         => $request->name,
            'email'        => $request->email,
            'role'         => $request->role,
            'gender_scope' => $request->gender_scope,
        ];

        // 🔥 كلمة المرور (اختيارية)
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // 🔥 حفظ الفرع (الأدمن والمشرف فقط)
        if (auth()->user()->role !== 'employee') {
            $data['branch_id'] = $request->branch_id;
        }

        // 🔥 صلاحيات الموظف
        if ($request->role === 'employee') {
            $data['assigned_stages'] = $request->assigned_stages ?? [];
            $data['assigned_grades'] = $request->assigned_grades ?? [];
        } else {
            $data['assigned_stages'] = null;
            $data['assigned_grades'] = null;
        }

        $user->update($data);

        return redirect()->route('users.index');
    }

    /*
    |--------------------------------------------------------------------------
    | حذف مستخدم
    |--------------------------------------------------------------------------
    */
    public function destroy(User $user)
    {
        // 🔒 منع حذف المدير
        if ($user->role === 'admin') {
            abort(403, 'لا يمكن حذف مدير النظام');
        }

        $user->delete();

        return redirect()->route('users.index');
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة تأكيد الحذف
    |--------------------------------------------------------------------------
    */
    public function confirmDelete(User $user)
    {
        return view('users.confirm-delete', compact('user'));
    }
}
