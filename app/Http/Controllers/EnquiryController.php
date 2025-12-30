<?php

namespace App\Http\Controllers;

use App\Models\EnquiryData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\EnquiryNotification;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EnquiryExport;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class EnquiryController extends Controller
{
 public function store(Request $request)
{
    // Validate Data
    $validated = $request->validate([
        'name'    => 'required|string|max:255',
       'email'   => 'required|email|max:255|unique:enquiry_data,email',
    'phone'   => 'required|string|max:15|unique:enquiry_data,phone',
     
    ]);

    // Save to DB
    $enquiry = EnquiryData::create($validated);

    // Log data
    Log::info('New enquiry created', [
        'id'      => $enquiry->id,
        'name'    => $enquiry->name,
        'email'   => $enquiry->email,
        'phone'   => $enquiry->phone,
       
    ]);

    // Admin Email
    $adminEmail = config('mail.admin_email', '');

    try {
        // Email to Admin
        Mail::to($adminEmail)->send(new EnquiryNotification($enquiry, 'admin'));

        // Email to User
        Mail::to($enquiry->email)->send(new EnquiryNotification($enquiry, 'user'));

    } catch (\Exception $e) {
        Log::error('Email sending failed: ' . $e->getMessage());
    }

    return redirect()->route('thankyou')->with('success', 'Thank you! Your enquiry has been submitted.');
}


    public function index()
    {
        $leads = EnquiryData::latest()->paginate(20);
        return view('admin.leads-data', compact('leads'));
    }

    // Download as Excel
    public function exportExcel()
    {
        return Excel::download(new EnquiryExport, 'enquiry-data.xlsx');
    }

    public function downloadExcel()
    {
        $leads = EnquiryData::all();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Phone');
        $sheet->setCellValue('E1', 'Created At');

        // Fill Data
        $row = 2;
        foreach ($leads as $lead) {
            $sheet->setCellValue('A' . $row, $lead->id);
            $sheet->setCellValue('B' . $row, $lead->name);
            $sheet->setCellValue('C' . $row, $lead->email);
            $sheet->setCellValue('D' . $row, $lead->phone);
            $sheet->setCellValue('E' . $row, $lead->created_at);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = "leads-data.xlsx";

        // Output to browser
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        $writer->save("php://output");
        exit;
    }
}