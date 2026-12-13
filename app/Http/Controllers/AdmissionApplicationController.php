<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\Program;
use App\Services\AdmissionApplicationEmailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdmissionApplicationController extends Controller
{
    public function create(): View
    {
        $programs = Program::active()
            ->orderBy('name')
            ->get();

        return view('admissions.create', compact('programs'));
    }

    public function store(
        Request $request,
        AdmissionApplicationEmailService $emailService
    ): RedirectResponse {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'national_id' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],

            'next_of_kin_name' => ['nullable', 'string', 'max:255'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:30'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_phone' => ['nullable', 'string', 'max:30'],
            'state' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'block' => ['nullable', 'string', 'max:255'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'appointment_date' => ['nullable', 'date'],

            'program_id' => [
                'required',
                Rule::exists('programs', 'id')->where('is_active', true),
            ],

            'documents' => ['required', 'array', 'min:1', 'max:10'],
            'documents.*' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $storedFiles = [];

        try {
            DB::beginTransaction();

            foreach ($request->file('documents', []) as $file) {
                $storedFiles[] = $file->store(
                    'admission-applications/' . date('Y/m'),
                    'local'
                );
            }

            $validated['documents'] = $storedFiles;
            $validated['status'] = 'pending';

            $application = AdmissionApplication::create($validated);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            foreach ($storedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'تعذر إرسال طلب التقديم حالياً. يرجى المحاولة مرة أخرى.');
        }

        try {
            $programName = $application->program()->value('name');

            $subject = 'تأكيد استلام طلب التقديم';

            $message = implode("\n", [
                'مرحباً ' . $application->full_name . '،',
                '',
                'نؤكد استلام طلب التقديم الخاص بك بنجاح.',
                '',
                'رقم الطلب: #' . $application->id,
                'البرنامج الأكاديمي: ' . $programName,
                'حالة الطلب: قيد الانتظار',
                '',
                'سيتم مراجعة طلبك من قبل موظفي الجامعة، وسيتم إشعارك عبر البريد الإلكتروني عند حدوث أي تغيير في حالة الطلب.',
                '',
                'يرجى الاحتفاظ برقم الطلب للرجوع إليه عند الحاجة.',
                '',
                'مع تحيات الجامعة.',
            ]);

            $emailService->send(
                $application,
                'application_received',
                $subject,
                $message
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admissions.create')
            ->with('success', 'تم استلام طلب التقديم بنجاح.');
    }
}
