<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseInvoice;
use Illuminate\Support\Facades\Storage;

class PurchaseInvoiceController extends Controller
{
    public function index()
    {
        $purchaseInvoices = PurchaseInvoice::orderBy('id', 'desc')->get();
        $totalAmount = PurchaseInvoice::sum('invoice_amount');
        $totalCost   = PurchaseInvoice::sum('invoice_cost');
        $totalProfit = $totalAmount - $totalCost;

        return view('purchase-invoices.index',
            compact('purchaseInvoices', 'totalAmount', 'totalCost', 'totalProfit'));
    }

    public function create()
    {
        return view('purchase-invoices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_name'  => 'required|string|max:255',
            'invoice_image'  => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:10240',
            'invoice_amount' => 'required|numeric|min:0',
            'invoice_cost'   => 'required|numeric|min:0',
            'invoice_status' => 'required|in:paid,unpaid,partial',
        ]);

        $invoiceNumber = $this->generateInvoiceNumber();
        $filePath      = $this->storeFile($request, 'invoice_image');

        PurchaseInvoice::create([
            'supplier_name'  => $request->supplier_name,
            'invoice_number' => $invoiceNumber,
            'invoice_image'  => $filePath,
            'invoice_amount' => $request->invoice_amount,
            'invoice_cost'   => $request->invoice_cost,
            'invoice_status' => $request->invoice_status,
        ]);

        return redirect()->route('purchase-invoices.index')
            ->with('success', 'تم إنشاء الفاتورة بنجاح.');
    }

    public function show(PurchaseInvoice $purchaseInvoice)
    {
        return view('purchase-invoices.show', compact('purchaseInvoice'));
    }

    public function edit(PurchaseInvoice $purchaseInvoice)
    {
        return view('purchase-invoices.edit', compact('purchaseInvoice'));
    }

    public function update(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        $request->validate([
            'supplier_name'  => 'required|string|max:255',
            // image is OPTIONAL on update — only validate if a new file is sent
            'invoice_image'  => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:10240',
            'invoice_amount' => 'required|numeric|min:0',
            'invoice_cost'   => 'required|numeric|min:0',
            'invoice_status' => 'required|in:paid,unpaid,partial',
        ]);

        // Start with the existing file path
        $filePath = $purchaseInvoice->getRawOriginal('invoice_image');

        if ($request->hasFile('invoice_image')) {
            // Delete old file if it exists in storage
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $this->storeFile($request, 'invoice_image');
        }

        $purchaseInvoice->update([
            'supplier_name'  => $request->supplier_name,
            'invoice_image'  => $filePath,
            'invoice_amount' => $request->invoice_amount,
            'invoice_cost'   => $request->invoice_cost,
            'invoice_status' => $request->invoice_status,
        ]);

        return redirect()->route('purchase-invoices.index')
            ->with('success', 'تم تحديث الفاتورة بنجاح.');
    }

    public function destroy(PurchaseInvoice $purchaseInvoice)
    {
        // Remove the stored file
        $filePath = $purchaseInvoice->getRawOriginal('invoice_image');
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        $purchaseInvoice->delete();

        return redirect()->route('purchase-invoices.index')
            ->with('success', 'تم حذف الفاتورة بنجاح.');
    }

    public function search(Request $request)
    {
        $query = PurchaseInvoice::query();

        if ($request->filled('supplier_name')) {
            $query->where('supplier_name', 'like', '%' . $request->supplier_name . '%');
        }
        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
        }
        if ($request->filled('invoice_status')) {
            $query->where('invoice_status', $request->invoice_status);
        }

        $purchaseInvoices = $query->get();
        $totalAmount      = $purchaseInvoices->sum('invoice_amount');
        $totalCost        = $purchaseInvoices->sum('invoice_cost');
        $totalProfit      = $totalAmount - $totalCost;

        return view('purchase-invoices.index',
            compact('purchaseInvoices', 'totalAmount', 'totalCost', 'totalProfit'));
    }

    // ──────────────────────────────────────────────
    //  Helpers
    // ──────────────────────────────────────────────

    /**
     * Store an uploaded file (image or PDF) and return the storage path.
     */
    private function storeFile(Request $request, string $field): string
    {
        $file      = $request->file($field);
        $extension = $file->getClientOriginalExtension();
        $fileName  = time() . '_' . uniqid() . '.' . $extension;

        // Store under storage/app/public/invoices/
        $file->move(public_path('images'), $fileName);

        return 'images/' . $fileName;
    }

    /**
     * Generate the next sequential invoice number.
     */
    public function generateInvoiceNumber(): string
    {
        $latest = PurchaseInvoice::latest('id')->first();

        if ($latest) {
            $lastNum = (int) substr($latest->invoice_number, strrpos($latest->invoice_number, '-') + 1);
            return 'PLATINI-' . date('Y') . '-' . ($lastNum + 1);
        }

        return 'PLATINI-' . date('Y') . '-1';
    }
}