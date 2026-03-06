<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PaymentsTemplateExport;
use App\Http\Controllers\Controller;
use App\Models\BulkPayment;
use App\Models\BulkPaymentUpload;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BulkPaymentsUploadController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can(config('permission.permissions.read_rent_invoice')), 403);
        $uploads = BulkPaymentUpload::with('user')
            ->withCount('payments')   // counts related rows from bulk_payments
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.payments_bulk_upload.index', compact('uploads'));

    }

    public function downloadTemplate()
    {
        return Excel::download(new PaymentsTemplateExport(), 'payments_template.xlsx');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'upload_file' => ['required', 'file', 'mimes:xlsx,csv']
        ]);

        // Read Excel
        $data = Excel::toArray([], $request->file('upload_file'));
        $rows = $data[0];

        // Extract header
        $header = $rows[0];
        unset($rows[0]);

        $validRows = [];
        $invalidRows = [];
        $file = $request->file('upload_file');
        $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        foreach ($rows as $index => $row) {

            // Map row to named columns for easier validation
            $rowData = [
                'payment_date' => $row[0] ?? null,
                'amount' => $row[1] ?? null,
                'payment_method' => $row[2] ?? null,
                'house_no' => $row[3] ?? null,
                'transaction_reference' => $row[4] ?? null,
                'notes' => $row[5] ?? null,
            ];

            // Validate each row
            $validator = \Validator::make($rowData, [
                'payment_date' => 'required',
                'amount' => 'required|numeric',
                'payment_method' => 'required',
                'house_no' => 'required',
            ]);

            if ($validator->fails()) {

                // Store row with errors
                $invalidRows[] = [
                    'row' => $rowData,
                    'errors' => $validator->errors()->all()
                ];

            } else {
                // Valid row
                $validRows[] = $rowData;
            }
        }

        return view('admin.payments_bulk_upload.preview', compact(
            'header',
            'rows',
            'validRows',
            'invalidRows',
            'fileName'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'valid_rows' => 'required'
        ]);

        $rows = json_decode($request->valid_rows, true);

        //Create the parent upload record
        $upload = BulkPaymentUpload::create([
            'original_filename' => $request->file_name ?? 'Bulk Upload',
            'uploaded_by' => auth()->id(),
            'status' => 'pending',  // always pending at creation
            'total_rows' => count($rows),
            'created_at' => now(),
        ]);

        //Insert each row into bulk_payments table
        foreach ($rows as $row) {
            $upload->payments()->create([
                'payment_date' => $this->excelDateToPhp($row['payment_date']),
                'amount' => $row['amount'],
                'payment_method' => $row['payment_method'],
                'house_no' => $row['house_no'],
                'transaction_reference' => $row['transaction_reference'] ?? null,
                'notes' => $row['notes'] ?? null,
                'uploaded_by' => auth()->id(),
                'uploaded_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.payments-bulk-upload.index')
            ->with('success', 'Bulk payments uploaded successfully!');
    }


    private function excelDateToPhp($excelDate)
    {
        if (is_numeric($excelDate)) {
            // Excel date 1 = 1900-01-01
            return \Carbon\Carbon::createFromDate(1899, 12, 30)->addDays($excelDate)->format('Y-m-d');
        }

        // If it's already a date string
        return \Carbon\Carbon::parse($excelDate)->format('Y-m-d');
    }

    public function show(BulkPaymentUpload $upload)
    {
        $payments = $upload->payments()
            ->with('invoices')
            ->orderBy('status', 'desc') // pending first
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.payments_bulk_upload.payments-upload-show', compact('upload', 'payments'));
    }

    public function paymentDetails(BulkPayment $payment)
    {
        return view('admin.payments_bulk_upload.partials.payment-details', compact('payment'));
    }

    /**
     * Delete a bulk upload and all its associated payments
     */
    public function destroy(BulkPaymentUpload $upload)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.delete_rent_invoice')), 403);

        try {
            // Delete all associated payments first
            $upload->payments()->delete();

            // Delete the upload record
            $upload->delete();

            return redirect()
                ->route('admin.payments-bulk-upload.index')
                ->with('success', 'Bulk upload and all associated payments deleted successfully!');

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.payments-bulk-upload.index')
                ->with('error', 'Failed to delete bulk upload: ' . $e->getMessage());
        }
    }

    /**
     * Delete a single payment from a bulk upload
     */
    public function destroyPayment(BulkPayment $payment)
    {
        abort_unless(auth()->user()->can(config('permission.permissions.delete_rent_invoice')), 403);

        try {
            $uploadId = $payment->bulk_payment_upload_id;
            $payment->delete();

            // Update the total_rows count in the parent upload
            $upload = BulkPaymentUpload::find($uploadId);
            if ($upload) {
                $upload->update([
                    'total_rows' => $upload->payments()->count()
                ]);
            }

            return redirect()
                ->back()
                ->with('success', 'Payment deleted successfully!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete payment: ' . $e->getMessage());
        }
    }

}
