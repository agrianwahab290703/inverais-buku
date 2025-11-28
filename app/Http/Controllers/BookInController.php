<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookIn;

class BookInController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = BookIn::query();

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('sender', 'like', '%' . $request->search . '%')
                    ->orWhere('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('letter_number', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('receipt_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('receipt_date', '<=', $request->date_to);
        }

        $bookIns = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('book_ins.index', compact('bookIns'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('book_ins.create');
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
            'sender' => 'required|string|max:255',
            'letter_number' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'letter_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'receipt_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('letter_file')) {
            $file = $request->file('letter_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('letters'), $fileName);
            $data['letter_file'] = $fileName;
        }

        BookIn::create($data);

        return redirect()->route('book_ins.index')
            ->with('success', 'Buku Masuk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $bookIn = BookIn::findOrFail($id);
        return view('book_ins.show', compact('bookIn'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $bookIn = BookIn::findOrFail($id);
        return view('book_ins.edit', compact('bookIn'));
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
            'sender' => 'required|string|max:255',
            'letter_number' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'letter_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'receipt_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $bookIn = BookIn::findOrFail($id);
        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('letter_file')) {
            // Delete old file if exists
            if ($bookIn->letter_file) {
                $oldFilePath = public_path('letters/' . $bookIn->letter_file);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $file = $request->file('letter_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('letters'), $fileName);
            $data['letter_file'] = $fileName;
        }

        $bookIn->update($data);

        return redirect()->route('book_ins.index')
            ->with('success', 'Buku Masuk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bookIn = BookIn::findOrFail($id);

        // Delete file if exists
        if ($bookIn->letter_file) {
            $filePath = public_path('letters/' . $bookIn->letter_file);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $bookIn->delete();

        return redirect()->route('book_ins.index')
            ->with('success', 'Buku Masuk berhasil dihapus');
    }

    /**
     * Export book ins to Word
     *
     * @return \Illuminate\Http\Response
     */
    public function exportWord(Request $request)
    {
        $query = BookIn::query();

        // Filter berdasarkan bulan dan tahun untuk export
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('receipt_date', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('receipt_date', $request->year);
        }

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('sender', 'like', '%' . $request->search . '%')
                    ->orWhere('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('letter_number', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('receipt_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('receipt_date', '<=', $request->date_to);
        }

        $bookIns = $query->orderBy('receipt_date', 'desc')->get();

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

        // Create HTML content for Word
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Masuk</title>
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
    <h1>LAPORAN BUKU MASUK</h1>
    <div class="period">Periode: ' . $period . '</div>
    <div class="date">Dicetak pada: ' . date('d/m/Y') . '</div>
    
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Pengirim</th>
                <th width="15%">Nomor Surat</th>
                <th width="20%">Perihal</th>
                <th width="10%">Tanggal Surat</th>
                <th width="10%">Tanggal Penerimaan</th>
                <th width="25%">Catatan</th>
            </tr>
        </thead>
        <tbody>';

        $no = 1;
        foreach ($bookIns as $bookIn) {
            $html .= '
            <tr>
                <td style="text-align: center;">' . $no++ . '</td>
                <td>' . $bookIn->sender . '</td>
                <td>' . $bookIn->letter_number . '</td>
                <td>' . $bookIn->subject . '</td>
                <td style="text-align: center;">' . \Carbon\Carbon::parse($bookIn->letter_date)->format('d/m/Y') . '</td>
                <td style="text-align: center;">' . \Carbon\Carbon::parse($bookIn->receipt_date)->format('d/m/Y') . '</td>
                <td>' . $bookIn->notes . '</td>
            </tr>';
        }

        $html .= '
        </tbody>
    </table>
</body>
</html>';

        $fileName = 'Laporan_Buku_Masuk_' . str_replace(' ', '_', $period) . '.doc';

        header('Content-Type: application/msword');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        echo $html;
        exit;
    }
}
