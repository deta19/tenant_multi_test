<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $tenant = $request->get('tenant');

        return Invoice::where('tenant_id', $tenant->id)->get();
    }

    /**
     * Store a newly created resource in storage.
     */
     // POST /api/invoices
     public function store(Request $request)
     {
         $tenant = $request->get('tenant');

        $validated = $request->validate([
            'company_id' => 'nullable|integer',
            'description' => 'required|string',
            'qty' => 'required|integer',
            'units' => 'required|string',
            'unit_price' => 'required|numeric',
        ]);

        $validated['tenant_id'] = $tenant->id;
        $validated['total'] = $validated['qty'] * $validated['unit_price'];

        return Invoice::create($validated);
     }

    /**
     * Display the specified resource.
     */
     // GET /api/invoices/{id}
     public function show(Request $request, $id)
     {
         $tenant = $request->get('tenant');

         $invoice = Invoice::where('tenant_id', $tenant->id)
             ->findOrFail($id)->limit(10)->get();

         return $invoice;
     }


    /**
     * Update the specified resource in storage.
     */
     // PUT /api/invoices/{id}
    public function update(Request $request, $id)
    {
        $tenant = $request->get('tenant');

        $invoice = Invoice::where('tenant_id', $tenant->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'company_id' => 'nullable|integer',
            'description' => 'sometimes|string',
            'qty' => 'sometimes|integer',
            'units' => 'sometimes|string',
            'unit_price' => 'sometimes|numeric',
        ]);

        if (isset($validated['qty']) || isset($validated['unit_price'])) {
            $qty = $validated['qty'] ?? $invoice->qty;
            $price = $validated['unit_price'] ?? $invoice->unit_price;
            $validated['total'] = $qty * $price;
        }

        $invoice->update($validated);

        return $invoice;
    }

    /**
     * Remove the specified resource from storage.
     */
     // DELETE /api/invoices/{id}
     public function destroy(Request $request, $id)
     {
         $tenant = $request->get('tenant');

         $invoice = Invoice::where('tenant_id', $tenant->id)
             ->findOrFail($id);

         $invoice->delete();

         return response()->json(['message' => 'Deleted']);
     }
}
