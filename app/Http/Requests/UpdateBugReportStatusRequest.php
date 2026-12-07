<?php

namespace App\Http\Requests;

use App\Enums\BugStatus;
use App\Enums\UserRole;
use App\Models\BugReport;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

class UpdateBugReportStatusRequest extends FormRequest
{
    /**
     * Triage actions accepted by this endpoint, besides a plain status advance.
     */
    public const ACTIONS = ['notes', 'new_bug', 'duplicate'];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $report = $this->route('bugReport');
        $user = $this->user();

        abort_unless(
            $report instanceof BugReport
                && $user !== null
                && $user->application_id === $report->application_id,
            404,
        );

        return $user->role === UserRole::Developer;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'action' => ['nullable', 'string', Rule::in(self::ACTIONS)],
            'status' => ['nullable', new Enum(BugStatus::class), 'required_without:action'],
            'duplicate_of_id' => ['nullable', 'integer', 'exists:bug_reports,id', 'required_if:action,duplicate'],
            'resolution_note' => ['nullable', 'string', 'max:5000', 'required_if:action,notes'],
        ];
    }

    /**
     * Ensure the chosen duplicate candidate belongs to the same application.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty() || $this->input('action') !== 'duplicate') {
                    return;
                }

                $report = $this->route('bugReport');
                $candidate = BugReport::find((int) $this->input('duplicate_of_id'));

                if (! $report instanceof BugReport || $candidate === null) {
                    return;
                }

                if ($candidate->id === $report->id) {
                    $validator->errors()->add(
                        'duplicate_of_id',
                        'Laporan tidak dapat ditandai sebagai duplikat dari dirinya sendiri.',
                    );

                    return;
                }

                if ($candidate->application_id !== $report->application_id) {
                    $validator->errors()->add(
                        'duplicate_of_id',
                        'Laporan duplikat harus berasal dari aplikasi yang sama.',
                    );
                }
            },
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'action.in' => 'Aksi triage tidak dikenal.',
            'status.required_without' => 'Status laporan wajib dipilih.',
            'status.enum' => 'Status laporan yang dipilih tidak valid.',
            'duplicate_of_id.required_if' => 'Pilih laporan yang menjadi duplikat terlebih dahulu.',
            'duplicate_of_id.exists' => 'Laporan duplikat yang dipilih tidak ditemukan.',
            'resolution_note.required_if' => 'Catatan review wajib diisi.',
            'resolution_note.max' => 'Catatan review tidak boleh lebih dari :max karakter.',
        ];
    }
}
