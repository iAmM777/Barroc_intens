<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Notifications\PaymentReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $allowedStatuses = ['onbetaald', 'betaald', 'achterstallig'];

        $invoices = Invoice::query()
            ->with(['customer', 'order'])
            ->when(in_array($status, $allowedStatuses, true), function ($query) use ($status) {
                if ($status === 'achterstallig') {
                    $query->where(function ($query): void {
                        $query->where('status', 'achterstallig')
                            ->orWhere(function ($query): void {
                                $query->where('status', 'onbetaald')
                                    ->whereDate('period_end', '<', now()->toDateString());
                            });
                    });

                    return;
                }

                $query->where('status', $status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('finance.invoices', [
            'invoices' => $invoices,
            'status' => in_array($status, $allowedStatuses, true) ? $status : 'alle',
        ]);
    }

    public function markPaid(Request $request, Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'betaald') {
            return back()->with('status', 'Deze factuur is al als betaald gemarkeerd.');
        }

        DB::transaction(function () use ($request, $invoice): void {
            $invoice->update([
                'status' => 'betaald',
                'paid_at' => now(),
                'paid_marked_by' => $request->user()->id,
            ]);

            if ($invoice->order) {
                $invoice->order->update(['status' => 'vrijgegeven']);
            }
        });

        return back()->with('status', 'Factuur '.$invoice->invoice_number.' is betaald gemarkeerd. De order is vrijgegeven.');
    }

    public function sendReminder(Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'betaald') {
            return back()->with('status', 'Er wordt geen herinnering verstuurd voor een betaalde factuur.');
        }

        Notification::route('mail', $invoice->customer->email)
            ->notify(new PaymentReminder($invoice));

        $invoice->update([
            'status' => 'achterstallig',
            'last_reminder_sent_at' => now(),
        ]);

        return back()->with('status', 'Betalingsherinnering verstuurd naar '.$invoice->customer->email.'.');
    }
}
