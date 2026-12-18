<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Show dashboard with employees registered by the logged-in admin
    public function dashboard()
    {
        $stats = [
            'total'   => Employee::count(),
            'passed'  => Employee::whereNotNull('completed_at')->where('is_passed', true)->count(),
            'failed'  => Employee::whereNotNull('completed_at')->where('is_passed', false)->count(),
            'pending' => Employee::whereNull('completed_at')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // register and show list of eployees
    public function employees()
    {
        $employees = Employee::latest()->get();
        return view('admin.employees', compact('employees'));
    }

    // settings of quiz and questions bank
    public function settings()
    {
        $questionCount     = Settings::getVal('question_count', 10);
        $passingPercentage = Settings::getVal('passing_percentage', 50);
        $maxLinkUses       = Settings::getVal('max_link_uses', 2);

        return view('admin.settings', compact('questionCount', 'passingPercentage', 'maxLinkUses'));
    }
    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'question_count'     => 'required|integer|min:1|max:500',
            'passing_percentage' => 'required|integer|min:1|max:100',
            'max_link_uses'      => 'required|integer|min:1|max:20',
            'quiz_timer'         => 'required|integer|min:1|max:300',
            'tutorial_video_url' => 'nullable|url|max:1000',
        ]);

        foreach ($data as $key => $value) {
            Settings::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', __('تنظیمات امتحانات با موفقیت آپدیت شد.'));
    }

    // Store a new employee and generate a unique quiz token
    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'age'           => 'required|integer|min:18|max:100',
            'national_code' => 'required|string|size:10|unique:employees,national_code',
            'email'         => 'required|email|max:150',
        ], [
            'national_code.size'   => __('کد ملی باید حداقل 10 عدد باشد.'),
            'national_code.unique' => __('این کد ملی قبلا در سایت ثبت نام شده است.'),
        ]);

        $data['created_by'] = Auth::id();
        $data['unique_token'] = Str::random(32);

        Employee::create($data);

        return back()->with('success', __('کارمند جدید با موفقیت ثبت نام شد و لینک یکتا تولید شد.'));
    }

    public function destroyEmployee(Employee $employee)
    {
    $employee->delete();

    return back()->with('success', __('کارمند مورد نظر با موفقیت حذف شد.'));
}
}
