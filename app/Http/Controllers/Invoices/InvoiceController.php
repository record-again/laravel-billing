<?php

namespace App\Http\Controllers\Invoices;

use App\Models\User;
use App\Models\Invoice;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class InvoiceController extends Controller
{
    public function table($consumer_id)
    {
        $consumer = User::find($consumer_id);
        $title = "Invoices {$consumer->name}";
        $invoices = Invoice::where('user_id', $consumer_id)->paginate(10);

        return view('invoices.invoice-table', compact('title', 'consumer','invoices'));
    }
    public function create($consumer_id)
    {   
        $consumer = User::find($consumer_id);
        $title = "Invoice Create For {$consumer->name}";
        return view('invoices.invoice-create', compact('title', 'consumer'));
    }
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id' => 'required|unique:invoices',
                'name' => 'required',
                'products' => 'required|array',
                'due_dates' => 'required'
            ]);
            if($validator->fails()) {
                return response()->json($validator->messages(), 422);
            }
            $amount = (int) Str::replace('.', '', $request->amount);
            $insert = new Invoice;
            $insert->id = $request->id;
            $insert->user_id = $request->consumer_id;
            $insert->name = $request->name;
            $insert->amount = $amount;
            $insert->items = json_decode(json_encode($request->products));
            $insert->due_dates = $request->due_dates;
            $insert->status = 'unpaid';
            $insert->save();
            
            return response()->json(['message' => 'Invoice created!']);
        } catch (\Throwable $th) {
            //throw $th;
            info($th->getMessage());
            return response()->json($th->getMessage(), 422);
        }
    }
    public function show()
    {}
    public function edit($id)
    {
        $invoice = Invoice::find($id);
        $title = $invoice->name." - ".$invoice->user->name;
        return view('invoices.invoice-edit', compact('title', 'invoice'));
    }
    public function update(Request $request)
    {
        $invoice = Invoice::find($request->id);
        $invoice->status = $request->status;
        $invoice->save();
        return back()->with(['success' => "Success"]);
    }
    public function delete(Request $request)
    {
        $invoice = Invoice::find($request->id);
        $invoice->delete();
        return back()->with(['success' => "Success"]);
    }
    public function pdf($id)
    {
        $invoice = Invoice::find($id);
        // return response()->json($invoice->items[0]);
        $pdf = Pdf::loadView('invoices.invoice-pdf', compact('invoice'));
        return $pdf->stream($invoice->name.'.pdf');
    }
}
