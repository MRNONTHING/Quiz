<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class QuizController extends Controller
{
    // Show identity verification form
    public function showVerify($token)
    {
        $employee = Employee::where('unique_token', $token)->firstOrFail();
        $maxUses = (int) Settings::getVal('max_link_uses', 2);

        if ($employee->attemps_used >= $maxUses) {
            return view('quiz.expired', [
                'message' => __('سقف مجاز ورود با این لینک اختصاصی به پایان رسیده است.')
            ]);
        }

        return view('quiz.verify', compact('employee'));
    }

    // Verify 5 identity fields, increment attempts, and start exam
    public function verifyAndStart(Request $request, $token)
    {
        $employee = Employee::where('unique_token', $token)->firstOrFail();
        $maxUses = (int) Settings::getVal('max_link_uses', 2);

        if ($employee->attemps_used >= $maxUses) {
            return view('quiz.expired', [
                'message' => __('سقف مجاز ورود با این لینک اختصاصی به پایان رسیده است.')
            ]);
        }

        $durationMinutes = (int) Settings::getVal('quiz_timer', 15);

            $employee->update([
                'quiz_timer' => $durationMinutes,
                'started_at'    => now(),
            ]);

        $request->validate([
            'first_name'    => 'required|string',
            'last_name'     => 'required|string',
            'age'           => 'required|integer',
            'national_code' => 'required|string|size:10',
            'email'         => 'required|email',
        ]);

        // Strict 5-field identity check
        $isMatch = trim($request->first_name) === trim($employee->first_name)
            && trim($request->last_name) === trim($employee->last_name)
            && (int) $request->age === (int) $employee->age
            && trim($request->national_code) === trim($employee->national_code)
            && strtolower(trim($request->email)) === strtolower(trim($employee->email));

        if (!$isMatch) {
            return back()->withInput()->withErrors([
                'identity' => __('مشخصات وارد شده با اطلاعات ثبت‌شده در سامانه مطابقت ندارد.')
            ]);
}
            session(['quiz_verified_' . $employee->id => true]);

        $videoUrl = trim((string) Settings::getVal('tutorial_video_url', ''));
        $durationMinutes = (int) Settings::getVal('quiz_timer', 15);

        if ($videoUrl !== '') {
            return view('quiz.video', [
                'employee'        => $employee,
                'videoUrl'        => $videoUrl,
                'durationMinutes' => $durationMinutes,
            ]);
        }

        return $this->beginExamSession($employee);


        // Increment link usage count
        $employee->increment('attemps_used');

        // Load and shuffle questions from JSON
        $allQuestions = json_decode(Storage::get('questions.json'), true) ?? [];
        $questionCount = (int) Settings::getVal('question_count', 30);

        shuffle($allQuestions);
        $selectedQuestions = array_slice($allQuestions, 0, min($questionCount, count($allQuestions)));

        // Store selected questions in session for grading
        session(['quiz_questions_' . $employee->id => $selectedQuestions]);

        $remainingSeconds = $durationMinutes * 60;

            return view('quiz.exam', [
                'employee'         => $employee,
                'questions'        => $selectedQuestions,
                'remainingSeconds' => $remainingSeconds,
            ]);
                }

    // Grade submitted answers and save highest score
    public function submitQuiz(Request $request, $token)
    {
        $employee = Employee::where('unique_token', $token)->firstOrFail();
        $questions = session('quiz_questions_' . $employee->id);

        if (!$questions || !$employee->started_at) {
            return redirect()->route('quiz.verify', $token)
                ->withErrors(['session' => __('نشست آزمون منقضی شده است. لطفاً مجدداً وارد شوید.')]);
        }

        $answers = $request->input('answers', []);
        $correctCount = 0;
        $total = count($questions);

       foreach ($questions as $index => $question) {
        $correctAnswer = $question['a'] ?? $question['answer'] ?? null;

        if (isset($answers[$index]) && $correctAnswer !== null && (int) $answers[$index] === (int) $correctAnswer) {
            $correctCount++;
        }
}

        $scorePercentage = $total > 0 ? round(($correctCount / $total) * 100, 2) : 0;
        $passingPercentage = (float) Settings::getVal('passing_percentage', 50);
        $passed = $scorePercentage >= $passingPercentage;

        $durationMinutes = (int) ($employee->quiz_timer ?? Settings::getVal('quiz_timer', 15));
        $expiresAt = Carbon::parse($employee->started_at)->addMinutes($durationMinutes);

        // stop when time finished
        if (now()->greaterThan($expiresAt->copy()->addSeconds(15))) {
            session()->forget('quiz_questions_' . $employee->id);

            $updateData = [
                'started_at'    => null,
                'quiz_timer' => null,
            ];

            if ($employee->score === null) {
                $updateData['score']        = 0;
                $updateData['is_passed']    = false;
                $updateData['completed_at'] = now();
            }

            $employee->update($updateData);

            return view('quiz.expired', [
                'message' => __('مهلت پاسخ‌گویی به آزمون به پایان رسید و پاسخ‌های شما به دلیل اتمام زمان ثبت نشد.')
            ]);
        }

        // Save best score if higher than previous attempt
        if ($employee->score === null || $scorePercentage >= $employee->score) {
            $employee->update([
                'score'        => $scorePercentage,
                'is_passed'    => $passed,
                'completed_at' => now(),
            ]);
        }

        session()->forget('quiz_questions_' . $employee->id);

        return view('quiz.result', compact(
            'employee',
            'correctCount',
            'total',
            'scorePercentage',
            'passingPercentage',
            'passed'
        ));
    }

    public function startExam($token)
    {
        $employee = Employee::where('unique_token', $token)->firstOrFail();

        if (!session('quiz_verified_' . $employee->id)) {
            return redirect()->route('quiz.verify', $token)
                ->withErrors(['session' => __('لطفاً ابتدا اطلاعات هویتی خود را تایید کنید.')]);
        }

        $maxUses = (int) Settings::getVal('max_link_uses', 2);
        if ($employee->attemps_used >= $maxUses) {
            return view('quiz.expired', [
                'message' => __('سقف مجاز ورود با این لینک اختصاصی به پایان رسیده است.')
            ]);
        }

        return $this->beginExamSession($employee);
    }

    private function beginExamSession(Employee $employee)
    {
        $durationMinutes = (int) Settings::getVal('quiz_timer', 15);

        $employee->increment('attemps_used');
        $employee->update([
            'quiz_timer' => $durationMinutes,
            'started_at' => now(),
        ]);

        $allQuestions = json_decode(Storage::get('questions.json'), true) ?? [];
        $questionCount = (int) Settings::getVal('question_count', 30);

        shuffle($allQuestions);
        $selectedQuestions = array_slice($allQuestions, 0, min($questionCount, count($allQuestions)));

        session(['quiz_questions_' . $employee->id => $selectedQuestions]);
        session()->forget('quiz_verified_' . $employee->id);

        return view('quiz.exam', [
            'employee'         => $employee,
            'questions'        => $selectedQuestions,
            'remainingSeconds' => $durationMinutes * 60,
        ]);
    }
}
