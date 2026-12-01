<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\CancellationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CancellationController extends Controller
{
    public function index(Request $request)
    {
        $cancellations = CancellationRequest::with([
            'order.customer',
            'order.payment',
            'requester',
            'reviewer'
        ])
        ->when($request->status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10);

        return view(
            'admin.cancellations.index',
            compact('cancellations')
        );
    }

    public function show($id)
    {
        $cancellation = CancellationRequest::with([
            'order.customer',
            'order.payment',
            'requester',
            'reviewer'
        ])->findOrFail($id);

        return view(
            'admin.cancellations.show',
            compact('cancellation')
        );
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $id) {
            $cancellation = CancellationRequest::with('order.payment')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($cancellation->status != 'pending') {
                abort(422, 'Permintaan pembatalan sudah diproses.');
            }

            $order = $cancellation->order;

            if (in_array($order->status, ['completed', 'cancelled', 'payment_rejected'])) {
                abort(422, 'Pesanan tidak dapat dibatalkan pada status ini.');
            }

            $payment = $order->payment;

            // Jika pembayaran sudah diterima, proses refund perlu dilakukan.
            if ($payment && $payment->status == 'verified') {
                $payment->update([
                    'status' => 'refund_pending',
                ]);
            }

            $order->update([
                'status' => 'cancelled',
            ]);

            $cancellation->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'admin_note' => $request->admin_note,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.cancellations.index')
            ->with('success', 'Permintaan pembatalan berhasil disetujui.');
    }

    public function refund(Request $request, $id)
    {
        $request->validate([
            'refund_amount' => 'required|numeric|min:0',
            'refund_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'refund_note' => 'nullable|string|max:1000',
        ]);

        $cancellation = CancellationRequest::with('order.payment')
            ->findOrFail($id);

        if ($cancellation->status != 'approved') {
            return back()->with(
                'error',
                'Permintaan pembatalan belum disetujui.'
            );
        }

        $payment = $cancellation->order->payment;

        if (!$payment || $payment->status != 'refund_pending') {
            return back()->with(
                'error',
                'Pembayaran tidak sedang menunggu proses refund.'
            );
        }

        $refundProof = null;

        if ($request->hasFile('refund_proof')) {
            $refundProof = $request->file('refund_proof')
                ->store('refunds', 'public');
        }

        DB::transaction(function () use (
            $payment,
            $request,
            $refundProof
        ) {
            $payment->update([
                'status' => 'refunded',
                'refund_amount' => $request->refund_amount,
                'refund_proof' => $refundProof,
                'refunded_at' => now(),
                'refund_note' => $request->refund_note,
            ]);
        });

        return back()->with(
            'success',
            'Refund berhasil dicatat.'
        );
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'required|string|max:1000',
        ]);

        $cancellation = CancellationRequest::findOrFail($id);

        if ($cancellation->status != 'pending') {
            return back()->with(
                'error',
                'Permintaan pembatalan sudah diproses.'
            );
        }

        $cancellation->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'admin_note' => $request->admin_note,
            'reviewed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Permintaan pembatalan ditolak.'
        );
    }
}