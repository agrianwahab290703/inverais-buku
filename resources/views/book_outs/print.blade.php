<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tanda Terima Buku - {{ $bookOut->letter_number }}</title>
    <style>
        @page {
            size: A4;
            margin: 0;
            /* We handle margins in body/content to control header space better */
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .page-container {
            width: 210mm;
            min-height: 297mm;
            padding: 2cm;
            /* Standard margin */
            padding-top: 4.5cm;
            /* Extra top padding for Kop Surat */
            box-sizing: border-box;
            margin: 0 auto;
            position: relative;
        }

        /* For subsequent pages if content overflows */
        @media print {
            .page-container {
                page-break-after: always;
                padding-top: 4.5cm;
                /* Ensure margin on every page for Kop Surat */
            }

            body {
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }

        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .meta-table td {
            vertical-align: top;
            padding: 2px 0;
        }

        .date-section {
            text-align: right;
            margin-bottom: 10px;
        }

        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .book-table th,
        .book-table td {
            border: 1px solid #000;
            padding: 5px 8px;
        }

        .book-table th {
            text-align: center;
            background-color: #f0f0f0;
            /* Light gray for header */
            font-weight: bold;
        }

        .book-table td {
            vertical-align: top;
        }

        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
            /* Prevent breaking inside signature */
        }

        .signature-box {
            width: 45%;
            text-align: left;
        }

        .signature-box.right {
            text-align: left;
            margin-left: auto;
            width: 40%;
        }

        .signature-space {
            height: 80px;
        }

        .footer-note {
            margin-top: 30px;
            font-size: 10pt;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="no-print"
        style="position: fixed; top: 10px; right: 10px; background: #eee; padding: 10px; border: 1px solid #ccc; border-radius: 5px; z-index: 1000;">
        <button onclick="window.print()" style="padding: 5px 10px; cursor: pointer; font-size: 14px;">Cetak
            Halaman</button>
        <button onclick="window.close()" style="padding: 5px 10px; cursor: pointer; font-size: 14px;">Tutup</button>
    </div>

    <div class="page-container">
        <!-- Header space is handled by padding-top: 4.5cm -->

        <!-- Date Section (Top Right as per image usually, but image shows date in line with Nomor? Let's check image 1) -->
        <!-- Image 1 shows:
             Nomor : ...                  14 April 2025
             Hal   : ...
        -->

        <table class="meta-table">
            <tr>
                <td width="15%">Nomor</td>
                <td width="2%">:</td>
                <td width="48%">{{ $bookOut->letter_number }}</td>
                <td width="35%" style="text-align: right;">
                    {{ \Carbon\Carbon::parse($bookOut->letter_date)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Hal</td>
                <td>:</td>
                <td colspan="2">Tanda Terima Buku</td>
            </tr>
        </table>

        <div style="margin-top: 20px; margin-bottom: 20px;">
            <p>Yth. Kepala Sekolah {{ $bookOut->destination }}<br>
                Kendari</p>
        </div>

        <div style="margin-bottom: 10px;">
            <p>Dengan hormat,<br>
                Bersama ini kami serahkan buku terbitan Balai Bahasa Provinsi Sulawesi Tenggara dengan rincian sebagai
                berikut:</p>
        </div>

        <table class="book-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul Buku</th>
                    <th width="25%">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookOut->items as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->book_title }}</td>
                        <td>{{ $item->quantity }} eksemplar</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="text-align: center; font-weight: bold;">Jumlah</td>
                    <td style="font-weight: bold;">{{ $bookOut->items->sum('quantity') }} eksemplar</td>
                </tr>
            </tbody>
        </table>

        <div class="signature-section">
            <div class="signature-box">
                <p>Yang menyerahkan,</p>
                <div class="signature-space">
                    <!-- Space for signature image if needed -->
                </div>
                <p><b>Dwidayanti, S.E.</b><br>
                    NIP 197812082005011003</p>
            </div>
            <div class="signature-box right">
                <p>Mengetahui,<br>Kepala</p>
                <div class="signature-space"></div>
                <p><b>Dewi Pridayanti, S.Sos., M.Adm.SDA</b><br>
                    NIP 197909132005012002</p>
            </div>
        </div>

        <div style="margin-top: 30px;">
            <p>Diterima tanggal ........................................<br>
                Yang Menerima,</p>
            <div class="signature-space"></div>
            <p>........................................................................<br>
                Tanda tangan, nama jelas, dan cap instansi</p>
        </div>

        <div class="footer-note">
            <p>Catatan:<br>
                Setelah diterima, surat ini mohon dipindai (scan) dan dikirimkan ke pos-el sultrakantorbahasa@gmail.com
                atau Whatsapp 085216648487.</p>
        </div>
    </div>
</body>

</html>