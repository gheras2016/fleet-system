<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    /**
     * صفحة الإعدادات الرئيسية
     */
    public function index()
    {
        return view('settings.index');
    }

    /**
     * صفحة تغيير كلمة المرور
     */
    public function password()
    {
        return view('settings.password');
    }

    /**
     * تحديث كلمة المرور
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|confirmed|min:6',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'تم تحديث كلمة المرور بنجاح');
    }

    /**
     * النسخ الاحتياطي لقاعدة البيانات (للأدمن فقط)
     */
    public function backupDatabase()
    {
        $db = 'fleet-system';
        $user = env('DB_USERNAME');
        $pass = env('DB_PASSWORD');
        $host = env('DB_HOST');

        // مسار mysqldump في XAMPP
        $mysqldumpPath = 'C:\xampp\mysql\bin\mysqldump.exe';

        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $path = storage_path('app/' . $filename);

        // أمر النسخ الاحتياطي
        $command = "\"{$mysqldumpPath}\" --user=\"{$user}\" --password=\"{$pass}\" --host=\"{$host}\" \"{$db}\" > \"{$path}\"";

        exec($command);

        return response()->download($path)->deleteFileAfterSend(true);
    }
}
