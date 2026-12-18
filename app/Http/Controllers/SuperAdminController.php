<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SuperAdminController extends Controller
{
    // Show super admin dashboard with global stats, settings, and admins list
    public function dashboard()
    {
        $settings = Settings::pluck('value', 'key');
        $admins = User::where('role', 'admin')->latest()->get();
        $employees = Employee::with('creator')->latest()->get();

        $questionCountInFile = 0;
        if (Storage::exists('questions.json')) {
            $data = json_decode(Storage::get('questions.json'), true);
            $questionCountInFile = is_array($data) ? count($data) : 0;
        }

        return view('super.dashboard', compact(
            'settings',
            'admins',
            'employees',
            'questionCountInFile'
        ));
    }

    // Update base variables (question count, passing percentage, max link uses)
    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'question_count'     => 'required|integer|min:1|max:500',
            'passing_percentage' => 'required|integer|min:1|max:100',
            'max_link_uses'      => 'required|integer|min:1|max:20',
            'quiz_timer'         => 'required|integer|min:1|max:300',
            'tutorial_video_url' => 'nullable|url|max:1000'
        ]);

        foreach ($data as $key => $value) {
            Settings::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', __('تنظیمات امتحانات با موفقیت آپدیت شد.'));
    }

    // Create a new education admin account
    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
        ], [
            'username.unique' => __('این یوزرنیم قبلا گرفته شده است.'),
            'password.min'    => __('رمز باید حداقل 6 کاراکتر باشد.'),
        ]);

        User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['username'] . '@gotvand.ir',
            'password' => Hash::make($data['password']),
            'role'     => 'admin',
        ]);

        return back()->with('success', __('ادمین جدید با موفقیت ساخته شد.'));
    }

    // Upload and validate a new questions.json file
    public function uploadQuestions(Request $request)
    {
        $request->validate([
            'questions_file' => 'required|file|mimes:json,txt',
        ]);

        $content = file_get_contents($request->file('questions_file')->getRealPath());
        $decoded = json_decode($content, true);

        if (!is_array($decoded) || empty($decoded)) {
            return back()->withErrors(['questions_file' => __('خطا! فایل نامناسب یا اشتباه آپلود شد.')]);
        }

        Storage::put('questions.json', json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        $detectedCount = count($decoded);

        Settings::updateOrCreate(
            ['key' => 'question_count'],
            ['value' => (string) $detectedCount]);

        return back()->with('success', __('بانک سوالات با موفقیت جایگزین شد (:count سوال).', ['count' => count($decoded)]));
    }
}
