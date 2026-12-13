<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $complaintService) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = Complaint::with('tenant.user', 'tenant.activeRental.room');
        if (in_array($status, ['OPEN', 'IN_PROGRESS', 'RESOLVED', 'CLOSED'], true)) {
            $query->where('status', $status);
        }

        $counts = Complaint::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $resolved = Complaint::where('status', 'RESOLVED')
            ->whereYear('updated_at', now()->year)->whereMonth('updated_at', now()->month)->get();
        $avgDays = $resolved->isEmpty() ? null : round($resolved->avg(fn ($c) => $c->created_at->diffInDays($c->updated_at, true)), 1);

        return view('pages.owner.complaints', [
            'complaints' => $query->latest()->paginate(15)->withQueryString(),
            'counts' => $counts,
            'status' => $status,
            'resolvedCount' => $resolved->count(),
            'avgDays' => $avgDays,
            'inProgress' => Complaint::with('tenant.activeRental.room')->where('status', 'IN_PROGRESS')->latest()->first(),
        ]);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        try {
            $this->complaintService->updateComplaintStatus(
                $complaint->id, $request->input('status'), $request->input('note'), $request->user()
            );
        } catch (AppException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Status komplain diperbarui.'));
    }
}
