<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BookOut;
use App\Models\BookOutItem;
use Barryvdh\DomPDF\Facade\Pdf;

class BookOutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = BookOut::query();

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('letter_number', 'like', '%' . $request->search . '%')
                    ->orWhere('destination', 'like', '%' . $request->search . '%')
                    ->orWhereHas('items', function ($q2) use ($request) {
                        $q2->where('book_title', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('letter_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('letter_date', '<=', $request->date_to);
        }

        $bookOuts = $query->with('items')->orderBy('created_at', 'desc')->paginate(10);
        return view('book_outs.index', compact('bookOuts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('book_outs.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'letter_number' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'subject' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'books' => 'required|array|min:1',
            'books.*.title' => 'required|string|max:255',
            'books.*.quantity' => 'required|integer|min:1'
        ]);

        // Use database transaction for data consistency
        \DB::beginTransaction();
        try {
            $bookOut = BookOut::create($request->only(['letter_number', 'letter_date', 'subject', 'destination']));

            foreach ($request->books as $book) {
                $bookOut->items()->create([
                    'book_title' => $book['title'],
                    'quantity' => $book['quantity']
                ]);
            }

            \DB::commit();
            return redirect()->route('book_outs.index')
                ->with('success', 'Buku Keluar berhasil ditambahkan');
        } catch (\Exception $e) {
            \DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambah data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $bookOut = BookOut::with('items')->findOrFail($id);
        return view('book_outs.show', compact('bookOut'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $bookOut = BookOut::with('items')->findOrFail($id);
        return view('book_outs.edit', compact('bookOut'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'letter_number' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'subject' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'books' => 'required|array|min:1',
            'books.*.title' => 'required|string|max:255',
            'books.*.quantity' => 'required|integer|min:1'
        ]);

        // Use database transaction for data consistency
        \DB::beginTransaction();
        try {
            $bookOut = BookOut::findOrFail($id);
            $bookOut->update($request->only(['letter_number', 'letter_date', 'subject', 'destination']));

            // Sync items: delete all and recreate
            $bookOut->items()->delete();

            foreach ($request->books as $book) {
                $bookOut->items()->create([
                    'book_title' => $book['title'],
                    'quantity' => $book['quantity']
                ]);
            }

            \DB::commit();
            return redirect()->route('book_outs.index')
                ->with('success', 'Buku Keluar berhasil diperbarui');
        } catch (\Exception $e) {
            \DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bookOut = BookOut::findOrFail($id);
        $bookOut->delete();

        return redirect()->route('book_outs.index')
            ->with('success', 'Buku Keluar berhasil dihapus');
    }

    /**
     * Export specific book receipt to Word
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function exportWord($id)
    {
        $bookOut = BookOut::with('items')->findOrFail($id);
        $html = $this->getReceiptHtml($bookOut);

        // Set headers for Word document download
        $fileName = 'Buku_Keluar_' . str_replace('/', '_', $bookOut->letter_number) . '.doc';

        header('Content-Type: application/msword');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        echo $html;
        exit;
    }

    /**
     * Generate HTML for receipt
     * 
     * @param BookOut $bookOut
     * @return string
     */
    private function getReceiptHtml($bookOut)
    {
        // Calculate total quantity
        $totalQuantity = $bookOut->items->sum('quantity');

        // Create HTML content for Word document with A4 format
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tanda Terima Buku - ' . $bookOut->letter_number . '</title>
    <style>
        @page {
            size: A4;
            margin-top: 4.5cm;
            margin-bottom: 2cm;
            margin-left: 2cm;
            margin-right: 2cm;
        }
        body { 
            font-family: "Times New Roman", Times, serif; 
            font-size: 12pt; 
            line-height: 1.5;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 10px;
        }
        td, th { 
            vertical-align: top; 
            padding: 3px;
        }
        .book-table { 
            margin-top: 10px; 
            margin-bottom: 20px; 
            width: 100%; 
            border: 1px solid #000; 
        }
        .book-table th, .book-table td { 
            border: 1px solid #000; 
            padding: 5px; 
            text-align: left;
        }
        .book-table th {
            text-align: center;
            background-color: #f0f0f0;
        }
        .book-table td:nth-child(1), .book-table td:nth-child(3) {
            text-align: center;
        }
        .signature-area {
            margin-top: 40px;
        }
        .footer-note {
            margin-top: 30px;
            font-size: 10pt; 
            font-style: italic;
        }
        .header-table td {
            padding: 2px;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    <table style="width: 100%; margin-bottom: 20px;" class="header-table">
        <tr>
            <td width="15%">Nomor</td>
            <td width="2%">:</td>
            <td width="83%">' . $bookOut->letter_number . '</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>' . \Carbon\Carbon::parse($bookOut->letter_date)->translatedFormat('d F Y') . '</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td>' . $bookOut->subject . '</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
        </tr>
    </table>

    <!-- Tujuan Surat -->
    <div style="margin-top: 20px; margin-bottom: 20px;">
        <p>Yth. Kepala Sekolah ' . $bookOut->destination . '<br>
        di<br>
        Tempat</p>
    </div>

    <!-- Isi Surat -->
    <div style="margin-bottom: 10px;">
        <p>Dengan hormat,</p>
        <p style="text-indent: 40px; text-align: justify;">Bersama ini kami sampaikan bahwa Balai Bahasa Provinsi Sulawesi Tenggara telah menerbitkan buku hasil penelitian dan pengkajian bahasa dan sastra. Sebagai bentuk pengembangan dan promosi bahasa dan sastra Indonesia, kami serahkan buku tersebut kepada Sekolah/SMP/SMA/SMK/Universitas dengan rincian sebagai berikut:</p>
    </div>

    <!-- Tabel Buku -->
    <table class="book-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Judul Buku</th>
                <th width="25%">Jumlah</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($bookOut->items as $index => $item) {
            $html .= '
            <tr>
                <td>' . ($index + 1) . '</td>
                <td>' . htmlspecialchars($item->book_title) . '</td>
                <td>' . $item->quantity . ' eksemplar</td>
            </tr>';
        }

        $html .= '
            <tr>
                <td colspan="2" style="text-align: right; font-weight: bold;">Jumlah</td>
                <td style="text-align: center; font-weight: bold;">' . $totalQuantity . ' eksemplar</td>
            </tr>
        </tbody>
    </table>

    <!-- Penutup Surat -->
    <div style="margin-bottom: 20px;">
        <p style="text-indent: 40px; text-align: justify;">Demikian kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.</p>
    </div>

    <!-- Tanda Tangan -->
    <table class="signature-area">
        <tr>
            <td width="45%">
                <p>Yang menyerahkan,<br><br><br><br></p>
                <p style="text-decoration: underline; font-weight: bold;">Dwidayanti, S.E.</p>
                <p>NIP 197812082005011003</p>
            </td>
            <td width="10%"></td>
            <td width="45%">
                <p>Mengetahui,<br>Kepala Balai Bahasa Provinsi<br>Sulawesi Tenggara,<br><br><br><br></p>
                <p style="text-decoration: underline; font-weight: bold;">Dewi Pridayanti, S.Sos., M.Adm.SDA</p>
                <p>NIP 197909132005012002</p>
            </td>
        </tr>
    </table>
    
    <!-- Bagian Penerima -->
    <div style="margin-top: 30px;">
        <p>Diterima tanggal ........................................</p>
        <p>Yang Menerima,<br><br><br><br></p>
        <p>........................................................................</p>
        <p>Tanda tangan, nama jelas, dan cap instansi</p>
    </div>

    <!-- Catatan Kaki -->
    <div class="footer-note">
        <p>Catatan:<br>
        Setelah diterima, surat ini mohon dipindai (scan) dan dikirimkan ke pos-el sultrakantorbahasa@gmail.com atau Whatsapp 085216648487.</p>
    </div>
</body>
</html>';

        return $html;
    }

    /**
     * Export book outs to Word Report (List)
     *
     * @return \Illuminate\Http\Response
     */
    public function exportReportWord(Request $request)
    {
        $query = BookOut::query();

        // Filter logic (same as before)
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('letter_date', '=', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('letter_date', '=', $request->year);
        }

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('letter_number', 'like', '%' . $request->search . '%')
                    ->orWhere('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('destination', 'like', '%' . $request->search . '%')
                    ->orWhereHas('items', function ($q2) use ($request) {
                        $q2->where('book_title', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('letter_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('letter_date', '<=', $request->date_to);
        }

        $bookOuts = $query->with('items')->orderBy('letter_date', 'desc')->get();

        // Generate period string
        $period = '';
        if ($request->has('month') && $request->month != '') {
            $monthName = \Carbon\Carbon::createFromFormat('m', $request->month)->locale('id')->monthName;
            $period = 'Bulan ' . $monthName;
        }
        if ($request->has('year') && $request->year != '') {
            $period .= ($period ? ' ' : '') . 'Tahun ' . $request->year;
        }
        if ($period == '') {
            $period = 'Semua Periode';
        }

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Keluar</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; margin: 20px; }
        h1 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; vertical-align: top; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .date { text-align: right; margin-bottom: 20px; }
        .period { text-align: center; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>LAPORAN BUKU KELUAR</h1>
    <div class="period">Periode: ' . $period . '</div>
    <div class="date">Dicetak pada: ' . date('d/m/Y') . '</div>
    
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Nomor Surat</th>
                <th width="10%">Tanggal</th>
                <th width="20%">Perihal</th>
                <th width="15%">Tujuan</th>
                <th width="25%">Judul Buku</th>
                <th width="10%">Jumlah</th>
            </tr>
        </thead>
        <tbody>';

        $no = 1;
        foreach ($bookOuts as $bookOut) {
            $items = $bookOut->items;
            $rowCount = $items->count();

            if ($rowCount > 0) {
                foreach ($items as $index => $item) {
                    $html .= '<tr>';
                    if ($index === 0) {
                        $html .= '<td rowspan="' . $rowCount . '" style="text-align: center;">' . $no++ . '</td>';
                        $html .= '<td rowspan="' . $rowCount . '">' . $bookOut->letter_number . '</td>';
                        $html .= '<td rowspan="' . $rowCount . '">' . \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y') . '</td>';
                        $html .= '<td rowspan="' . $rowCount . '">' . $bookOut->subject . '</td>';
                        $html .= '<td rowspan="' . $rowCount . '">' . $bookOut->destination . '</td>';
                    }
                    $html .= '<td>' . $item->book_title . '</td>';
                    $html .= '<td style="text-align: center;">' . $item->quantity . '</td>';
                    $html .= '</tr>';
                }
            } else {
                $html .= '<tr>
                    <td style="text-align: center;">' . $no++ . '</td>
                    <td>' . $bookOut->letter_number . '</td>
                    <td>' . \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y') . '</td>
                    <td>' . $bookOut->subject . '</td>
                    <td>' . $bookOut->destination . '</td>
                    <td>-</td>
                    <td style="text-align: center;">0</td>
                </tr>';
            }
        }

        $html .= '
        </tbody>
    </table>
</body>
</html>';

        $fileName = 'Laporan_Buku_Keluar_' . str_replace(' ', '_', $period) . '.doc';

        header('Content-Type: application/msword');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        echo $html;
        exit;
    }

    /**
     * Export book outs to PDF
     *
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Request $request)
    {
        // This is for the index report, not the single receipt
        $query = BookOut::query();

        // Filter berdasarkan bulan dan tahun untuk export
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('letter_date', '=', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('letter_date', '=', $request->year);
        }

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('letter_number', 'like', '%' . $request->search . '%')
                    ->orWhere('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('destination', 'like', '%' . $request->search . '%')
                    ->orWhereHas('items', function ($q2) use ($request) {
                        $q2->where('book_title', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('letter_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('letter_date', '<=', $request->date_to);
        }

        $bookOuts = $query->with('items')->orderBy('letter_date', 'desc')->get();

        // Create HTML content for PDF
        $period = '';
        if ($request->has('month') && $request->month != '') {
            $monthName = \Carbon\Carbon::createFromFormat('m', $request->month)->locale('id')->monthName;
            $period = 'Bulan ' . $monthName;
        }
        if ($request->has('year') && $request->year != '') {
            $period .= ($period ? ' ' : '') . 'Tahun ' . $request->year;
        }
        if ($period == '') {
            $period = 'Semua Periode';
        }

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Keluar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .date { text-align: right; margin-bottom: 20px; }
        .period { text-align: center; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>LAPORAN BUKU KELUAR</h1>
    <div class="period">Periode: ' . $period . '</div>
    <div class="date">Dicetak pada: ' . date('d/m/Y') . '</div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Tanggal Surat</th>
                <th>Perihal</th>
                <th>Tujuan</th>
                <th>Judul Buku</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>';

        $no = 1;
        foreach ($bookOuts as $bookOut) {
            foreach ($bookOut->items as $item) {
                $html .= '
                <tr>
                    <td>' . $no++ . '</td>
                    <td>' . $bookOut->letter_number . '</td>
                    <td>' . \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y') . '</td>
                    <td>' . $bookOut->subject . '</td>
                    <td>' . $bookOut->destination . '</td>
                    <td>' . $item->book_title . '</td>
                    <td>' . $item->quantity . '</td>
                </tr>';
            }
        }

        $html .= '
        </tbody>
    </table>
</body>
</html>';

        // Set headers for PDF download
        $fileName = 'Laporan_Buku_Keluar_' . date('d_m_Y') . '.pdf';

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        // Use DomPDF if available, otherwise fallback to HTML
        if (class_exists('Barryvdh\DomPDF\DomPDF')) {
            $dompdf = new \Barryvdh\DomPDF\DomPDF();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream($fileName, ['Attachment' => 1]);
        } else {
            // Fallback to HTML that can be printed to PDF from browser
            echo '<html><head><title>Print to PDF</title><script>window.onload = function() { window.print(); }</script></head><body>' . $html . '</body></html>';
        }
        exit;
    }

    /**
     * Export book outs to Excel
     *
     * @return \Illuminate\Http\Response
     */
    public function exportExcel(Request $request)
    {
        $query = BookOut::query();

        // Filter berdasarkan bulan dan tahun untuk export
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('letter_date', '=', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('letter_date', '=', $request->year);
        }

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('letter_number', 'like', '%' . $request->search . '%')
                    ->orWhere('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('destination', 'like', '%' . $request->search . '%')
                    ->orWhereHas('items', function ($q2) use ($request) {
                        $q2->where('book_title', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('letter_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('letter_date', '<=', $request->date_to);
        }

        $bookOuts = $query->with('items')->orderBy('letter_date', 'desc')->get();

        // Create CSV content for Excel
        $fileName = 'Laporan_Buku_Keluar_' . date('d_m_Y') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $file = fopen('php://output', 'w');

        // Add UTF-8 BOM to fix Excel encoding issues
        fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header
        fputcsv($file, [
            'No',
            'Nomor Surat',
            'Tanggal Surat',
            'Perihal',
            'Tujuan',
            'Judul Buku',
            'Jumlah'
        ]);

        // Data
        $no = 1;
        foreach ($bookOuts as $bookOut) {
            foreach ($bookOut->items as $item) {
                fputcsv($file, [
                    $no++,
                    $bookOut->letter_number,
                    \Carbon\Carbon::parse($bookOut->letter_date)->format('d/m/Y'),
                    $bookOut->subject,
                    $bookOut->destination,
                    $item->book_title,
                    $item->quantity
                ]);
            }
        }

        fclose($file);
        exit;
    }

    /**
     * Export book outs to ZIP (containing Word files)
     *
     * @return \Illuminate\Http\Response
     */
    public function exportZip(Request $request)
    {
        // Create temporary directory for files
        $tempDir = storage_path('app/temp_exports/' . uniqid());
        mkdir($tempDir, 0755, true);

        // Get filtered data
        $query = BookOut::query();

        // Filter logic (same as before)
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('letter_date', '=', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('letter_date', '=', $request->year);
        }

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('letter_number', 'like', '%' . $request->search . '%')
                    ->orWhere('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('destination', 'like', '%' . $request->search . '%')
                    ->orWhereHas('items', function ($q2) use ($request) {
                        $q2->where('book_title', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // Filter berdasarkan tanggal (jika ada)
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('letter_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('letter_date', '<=', $request->date_to);
        }

        $bookOuts = $query->with('items')->orderBy('letter_date', 'desc')->get();

        // Generate period string for filename
        $period = '';
        if ($request->has('month') && $request->month != '') {
            $monthName = \Carbon\Carbon::createFromFormat('m', $request->month)->locale('id')->monthName;
            $period .= '_' . $monthName;
        }
        if ($request->has('year') && $request->year != '') {
            $period .= ($period ? '_' : '_') . $request->year;
        }
        if ($period == '') {
            $period = '_SemuaPeriode';
        }

        // Generate Word files for each receipt
        foreach ($bookOuts as $bookOut) {
            $html = $this->getReceiptHtml($bookOut);
            $fileName = 'Buku_Keluar_' . str_replace(['/', '\\'], '_', $bookOut->letter_number) . '.doc';
            file_put_contents($tempDir . '/' . $fileName, $html);
        }

        // Create ZIP file
        $zipFile = storage_path('app/temp_exports/Tanda_Terima_Buku_Keluar' . $period . '.zip');
        $zip = new \ZipArchive();

        if ($zip->open($zipFile, \ZipArchive::CREATE) === TRUE) {
            $files = scandir($tempDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    $zip->addFile($tempDir . '/' . $file, $file);
                }
            }
            $zip->close();
        }

        // Clean up temporary directory
        $this->deleteDirectory($tempDir);

        // Download ZIP file
        $downloadFileName = 'Tanda_Terima_Buku_Keluar' . $period . '.zip';

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment;filename="' . $downloadFileName . '"');
        header('Content-Length: ' . filesize($zipFile));
        header('Cache-Control: max-age=0');

        readfile($zipFile);

        // Delete ZIP file after download
        unlink($zipFile);

        exit;
    }

    /**
     * Delete directory and its contents
     *
     * @param string $dir
     * @return void
     */
    private function deleteDirectory($dir)
    {
        if (!file_exists($dir)) {
            return;
        }

        if (is_dir($dir)) {
            $files = array_diff(scandir($dir), ['.', '..']);
            foreach ($files as $file) {
                $path = $dir . '/' . $file;
                is_dir($path) ? $this->deleteDirectory($path) : unlink($path);
            }
            rmdir($dir);
        }
    }


    /**
     * Print specific book receipt
     * 
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function print($id)
    {
        $bookOut = BookOut::with('items')->findOrFail($id);
        return view('book_outs.print', compact('bookOut'));
    }
}