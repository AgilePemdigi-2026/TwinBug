<?php

namespace App\Http\Controllers;

use App\Enums\BugResolution;
use App\Enums\BugSeverity;
use App\Enums\BugStatus;
use App\Http\Requests\StoreBugReportRequest;
use App\Http\Requests\UpdateBugReportStatusRequest;
use App\Jobs\AnalyzeBugReport;
use App\Models\BugReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class BugReportController extends Controller
{
    /**
     * Display a listing of bug reports with search and filter capabilities.
     */
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->query('q'),
            'severity' => $request->query('severity', 'all'),
            'status' => $request->query('status', 'all'),
            'module' => $request->query('module', 'all'),
            'has_screenshot' => $request->query('has_screenshot', 'all'),
            'scope' => $request->query('scope', 'all'),
        ];

        $applicationId = $request->user()->application_id;

        $reports = BugReport::query()
            ->where('application_id', $applicationId)
            ->with(['user', 'duplicateOf'])
            ->filter($filters)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $modules = $this->availableModules();
        $severities = BugSeverity::cases();
        $statuses = BugStatus::cases();

        $hasActiveFilter = filled($filters['q'])
            || ($filters['severity'] !== 'all')
            || ($filters['status'] !== 'all')
            || ($filters['module'] !== 'all')
            || ($filters['has_screenshot'] !== 'all')
            || ($filters['scope'] !== 'all');

        $stats = [
            'total' => BugReport::where('application_id', $applicationId)->count(),
            'open' => BugReport::where('application_id', $applicationId)->where('status', BugStatus::Open)->count(),
            'in_progress' => BugReport::where('application_id', $applicationId)->where('status', BugStatus::InProgress)->count(),
            'resolved' => BugReport::where('application_id', $applicationId)->where('status', BugStatus::Resolved)->count(),
            'critical' => BugReport::where('application_id', $applicationId)->where('severity', BugSeverity::Critical)->count(),
        ];

        return view('bug-reports.index', compact(
            'reports',
            'modules',
            'severities',
            'statuses',
            'filters',
            'hasActiveFilter',
            'stats'
        ));
    }

    /**
     * Show the create bug report form.
     */
    public function create(Request $request): View
    {
        $application = $request->user()->application;
        $totalReports = BugReport::where('application_id', $application->id)->count();
        $modules = $this->availableModules();
        $severities = BugSeverity::cases();

        return view('bug-reports.create', compact('application', 'totalReports', 'modules', 'severities'));
    }

    /**
     * Display the specified bug report.
     */
    public function show(Request $request, BugReport $bugReport): View
    {
        abort_unless($bugReport->application_id === $request->user()->application_id, 404);

        $bugReport->load([
            'user',
            'application',
            'statusHistories.changedBy',
            'detectionResults.candidateReport',
            'duplicateOf.user',
            'duplicates.user',
        ]);

        $similarReports = $bugReport->findSimilarReports(5);
        $statuses = BugStatus::cases();
        $resolutions = BugResolution::cases();

        return view('bug-reports.show', [
            'report' => $bugReport,
            'similarReports' => $similarReports,
            'statuses' => $statuses,
            'resolutions' => $resolutions,
        ]);
    }

    /**
     * Advance the report to its next status.
     */
    public function updateStatus(UpdateBugReportStatusRequest $request, BugReport $bugReport): RedirectResponse
    {
        $action = $request->validated('action');
        $note = $request->validated('resolution_note');

        if ($action === 'notes') {
            $bugReport->update(['resolution_note' => $note]);

            return back()->with('success', 'Catatan review berhasil disimpan.');
        }

        if ($action === 'new_bug') {
            $bugReport->update([
                'duplicate_of_id' => null,
                'resolution' => null,
                'resolution_note' => $note,
            ]);

            return back()->with('success', 'Laporan ditandai sebagai bug baru, bukan duplikat.');
        }

        if ($action === 'duplicate') {
            if ($bugReport->status === BugStatus::Closed) {
                return back()->withErrors([
                    'status' => 'Laporan yang sudah ditutup tidak dapat ditandai sebagai duplikat.',
                ]);
            }

            $candidate = BugReport::findOrFail($request->validated('duplicate_of_id'));

            DB::transaction(function () use ($bugReport, $candidate, $note): void {
                $from = $bugReport->status;

                $bugReport->update([
                    'status' => BugStatus::Resolved,
                    'duplicate_of_id' => $candidate->id,
                    'resolution' => BugResolution::Duplicate,
                    'resolution_note' => $note,
                    'resolved_at' => now(),
                    'closed_at' => null,
                ]);

                if ($from !== BugStatus::Resolved) {
                    $bugReport->statusHistories()->create([
                        'changed_by' => request()->user()->id,
                        'from_status' => $from,
                        'to_status' => BugStatus::Resolved,
                    ]);
                }
            });

            return back()->with(
                'success',
                'Laporan ditandai sebagai duplikat dari BUG-'.$candidate->id.' dan berstatus Diselesaikan.',
            );
        }

        $target = BugStatus::from($request->validated('status'));

        if (! $bugReport->status->canTransitionTo($target)) {
            return back()->withErrors([
                'status' => 'Status laporan hanya dapat dilanjutkan ke tahap berikutnya.',
            ]);
        }

        DB::transaction(function () use ($bugReport, $request, $target): void {
            $from = $bugReport->status;

            $bugReport->update([
                'status' => $target,
                'resolved_at' => $target === BugStatus::Resolved ? now() : ($target === BugStatus::Closed ? $bugReport->resolved_at : null),
                'closed_at' => $target === BugStatus::Closed ? now() : null,
            ]);

            $bugReport->statusHistories()->create([
                'changed_by' => $request->user()->id,
                'from_status' => $from,
                'to_status' => $target,
            ]);
        });

        return back()->with('success', 'Status laporan berhasil diperbarui menjadi '.$target->label().'.');
    }

    /**
     * Store a newly created bug report.
     */
    public function store(StoreBugReportRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $screenshotPath = null;
        $screenshotName = null;
        $screenshotSize = null;
        $screenshotDimensions = null;

        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $screenshotPath = $file->store('screenshots', 'public');
            $screenshotName = $file->getClientOriginalName();
            $screenshotSize = $file->getSize();

            [$width, $height] = getimagesize($file->getRealPath());
            $screenshotDimensions = "{$width}×{$height}";
        }

        $bugReport = BugReport::create([
            'user_id' => $request->user()->id,
            'application_id' => $request->user()->application_id,
            'title' => $data['title'],
            'module' => $data['module'] ?? null,
            'description' => $data['description'],
            'severity' => $data['severity'],
            'environment' => $data['environment'] ?? 'production',
            'steps_to_reproduce' => $data['steps_to_reproduce'] ?? null,
            'expected_result' => $data['expected_result'] ?? null,
            'actual_result' => $data['actual_result'] ?? null,
            'url' => $data['url'] ?? null,
            'device_metadata' => $data['device_metadata'] ?? null,
            'screenshot_path' => $screenshotPath,
            'screenshot_name' => $screenshotName,
            'screenshot_size' => $screenshotSize,
            'screenshot_dimensions' => $screenshotDimensions,
        ]);

        try {
            AnalyzeBugReport::dispatch($bugReport)->afterCommit();
        } catch (Throwable $e) {
            Log::warning('Failed to dispatch duplicate detection job', [
                'error' => $e->getMessage(),
            ]);
        }

        return to_route('bug-reports.create')
            ->with('success', 'Laporan bug berhasil dikirim dan sedang dianalisis oleh sistem TwinBug.');
    }

    /**
     * Check for similar bug reports in real-time (JSON response for form live preview).
     */
    public function checkSimilar(Request $request): JsonResponse
    {
        $title = trim((string) $request->query('title', ''));
        $module = trim((string) $request->query('module', ''));

        if (mb_strlen($title) < 3) {
            return response()->json(['similar' => []]);
        }

        $applicationId = $request->user()->application_id;
        $keywords = BugReport::extractKeywords($title);

        $reports = BugReport::query()
            ->where('application_id', $applicationId)
            ->where(function (Builder $query) use ($keywords, $module) {
                if (filled($module)) {
                    $query->where('module', $module);
                }

                if (! empty($keywords)) {
                    $query->orWhere(function (Builder $sub) use ($keywords) {
                        foreach ($keywords as $word) {
                            $sub->orWhere('title', 'like', "%{$word}%");
                        }
                    });
                }
            })
            ->latest()
            ->limit(5)
            ->get();

        $similar = $reports->map(function (BugReport $report): array {
            return [
                'id' => $report->id,
                'title' => $report->title,
                'module' => $report->module,
                'status' => $report->status->value,
                'status_label' => $report->status->label(),
                'status_classes' => $report->status->badgeClasses(),
                'severity' => $report->severity->value,
                'severity_label' => $report->severity->label(),
                'severity_classes' => $report->severity->badgeClasses(),
                'url' => route('bug-reports.show', $report),
            ];
        });

        return response()->json(['similar' => $similar]);
    }

    /**
     * Get the list of available modules.
     *
     * @return array<string>
     */
    private function availableModules(): array
    {
        return [
            'Autentikasi & Akun',
            'Keranjang Belanja',
            'Checkout & Pembayaran',
            'Profil Pengguna',
            'Pencarian & Filter',
            'Notifikasi',
            'Dashboard',
            'API & Integrasi',
            'Laporan & Analitik',
            'Lainnya',
        ];
    }
}
