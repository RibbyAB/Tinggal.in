<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Http\Requests\CreatePaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Support\ProofImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function store(CreatePaymentRequest $request): RedirectResponse
    {
        $proof = ProofImage::prepare($request->file('proof'));

        if (! $proof) {
            return back()->withInput()->with('error', __('Format foto tidak bisa diproses. Gunakan JPG atau PNG.'));
        }

        try {
            $this->paymentService->createPayment(
                $request->validated(),
                $proof,
                $request->attributes->get('tenant_id'),
                $request->user()->id
            );
        } catch (AppException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', __('Bukti pembayaran terkirim dan menunggu verifikasi.'));
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = Payment::with(['bill.rental.tenant.user', 'bill.rental.room', 'verifiedBy', 'proof:id,payment_id']);
        if (in_array($status, ['PENDING', 'APPROVED', 'REJECTED'], true)) {
            $query->where('status', $status);
        }

        $counts = Payment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('pages.owner.payments', [
            'payments' => $query->latest()->paginate(15)->withQueryString(),
            'counts' => $counts,
            'status' => $status,
        ]);
    }

    public function proof(Request $request, Payment $payment): Response
    {
        if ($request->user()->role === 'TENANT' && $payment->bill->rental->tenant_id !== $request->attributes->get('tenant_id')) {
            abort(403);
        }

        $proof = $payment->proof;
        abort_unless($proof, 404);

        return response(base64_decode($proof->data), 200, [
            'Content-Type' => $proof->mime,
            'Content-Disposition' => 'inline; filename="bukti-'.$payment->id.'"',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        if ($request->user()->role !== 'OWNER') {
            abort(403);
        }

        try {
            $this->paymentService->approvePayment($payment->id, $request->user());
        } catch (AppException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', __('Pembayaran disetujui.'));
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        if ($request->user()->role !== 'OWNER') {
            abort(403);
        }

        try {
            $this->paymentService->rejectPayment($payment->id, $request->input('note'), $request->user());
        } catch (AppException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', __('Pembayaran ditolak.'));
    }
}
