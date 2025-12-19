<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Client;
use Barryvdh\DomPDF\Facade\Pdf;


class InvoiceController extends Controller
{

    public function index(Request $request)
    {
        $perPage = 5;
         if (auth()->user()->role === 'admin') {
        $invoices = Invoice::paginate($perPage);
        $clients = Client::all();
    } else {
        $invoices = Invoice::with('client','items')
                   ->orderBy('id','desc')
                   ->paginate($perPage);
        $clients = Client::where('user_id', auth()->user()->id)->get();
    }

        if ($request->ajax()) {
            return view('invoices_table', compact('invoices'))->render();
        }

        return view('invoices', compact('invoices','clients'));
    }


    public function store(Request $request)
    {
       // dd($request->all());
        $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'invoice_date'  => 'required|date',
            'due_date'      => 'required|date',
            'items.*.description' => 'required',
            'items.*.qty'   => 'required|integer|min:1',
            'items.*.price'=> 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . time(),
            'client_id'      => $request->client_id,
            'invoice_date'   => $request->invoice_date,
            'due_date'       => $request->due_date,
            'total'          => 0
        ]);

        $total = 0;

        foreach ($request->items as $item) {
            $lineTotal = $item['qty'] * $item['price'];

            $invoice->items()->create([
                'description' => $item['description'],
                'qty'         => $item['qty'],
                'price'       => $item['price'],
                'total'       => $lineTotal
            ]);

            $total += $lineTotal;
        }

        $invoice->update(['total' => $total]);

        return  response()->json(['success' => true]);;
    }


    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        //
        $invoice = Invoice::with('client', 'items')->findOrFail($invoice->id);
        return response()->json($invoice);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'invoice_date'  => 'required|date',
            'due_date'      => 'required|date',
            'items.*.description' => 'required',
            'items.*.qty'   => 'required|integer|min:1',
            'items.*.price'=> 'required|numeric|min:0',
        ]);

        $invoice = Invoice::findOrFail($id);

        // تحديث بيانات الفاتورة
        $invoice->update([
            'client_id'     => $request->client_id,
            'invoice_date'  => $request->invoice_date,
            'due_date'      => $request->due_date,
            'total'         => 0
        ]);

        // حذف items القديمة
        $invoice->items()->delete();

        $total = 0;

        // إضافة items الجديدة
        foreach ($request->items as $item) {

            $lineTotal = $item['qty'] * $item['price'];

            $invoice->items()->create([
                'description' => $item['description'],
                'qty'         => $item['qty'],
                'price'       => $item['price'],
                'total'       => $lineTotal
            ]);

            $total += $lineTotal;
        }

        // تحديث الإجمالي
        $invoice->update(['total' => $total]);

        return response()->json([
            'success' => true,
            'invoice' => [
                'id'             => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'client_name'    => $invoice->client->name,
                'total'          => $invoice->total,
                'invoice_date'   => $invoice->invoice_date,
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function download($id)
    {
        $invoice = Invoice::with(['client','items'])->findOrFail($id);

        $pdf = Pdf::loadView('pdf', compact('invoice'));

        return $pdf->download(
            'invoice-' . $invoice->invoice_number . '.pdf'
        );
    }
    public function destroy(Invoice $invoice)
    {
        //
         $invoice->delete();
    return response()->json(['status' => true]);
    }
}
