<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Buku - Perpustakaan XYZ</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #111827;
            margin: 0;
            padding: 40px;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #111827;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin-right: 25px;
        }

        .header-text {
            flex-grow: 1;
            text-align: left;
        }

        .header-text h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #000;
        }

        .header-text p {
            margin: 5px 0 0 0;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            letter-spacing: 0.5px;
        }

        .report-title {
            text-align: center;
            margin-bottom: 25px;
            text-decoration: underline;
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 12px 10px;
            text-align: left;
        }

        th {
            background-color: #f3f4f6;
            font-weight: 700;
            text-transform: uppercase;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }

        .signature {
            margin-top: 80px;
            display: inline-block;
            width: 200px;
            border-top: 1px solid #000;
            text-align: center;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }

        .no-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        .btn-print {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header">
        <div class="logo">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="25" r="15" fill="#4f46e5" />
                <path d="M20 40 Q50 35 80 40 L80 80 Q50 75 20 80 Z" fill="#4f46e5" />
                <path d="M50 40 L50 80" stroke="white" stroke-width="2" />
            </svg>
        </div>
        <div class="header-text">
            <h1>PERPUSTAKAAN XYZ</h1>
            <p>JL. MAJU TAK GENTAR NO. 45 MAKASSAR</p>
        </div>
    </div>

    <div class="report-title">DAFTAR SELURUH DATA BUKU</div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th width="10%" class="text-center">Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($books as $b): ?>
                <tr>
                    <td class="text-center">
                        <?= $i++; ?>
                    </td>
                    <td>
                        <?= $b['judul']; ?>
                    </td>
                    <td>
                        <?= $b['penulis']; ?>
                    </td>
                    <td class="text-center">
                        <?= $b['stock']; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($books)): ?>
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data buku.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <?php
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $date = date('d') . ' ' . $months[(int) date('m')] . ' ' . date('Y');
        ?>
        <p>Makassar, <?= $date; ?></p>
        <p>Petugas Perpustakaan,</p>
        <div class="signature">
            ( .................................... )
        </div>
    </div>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak Sekarang</button>
        <button onclick="window.close()"
            style="margin-left:8px; padding: 8px 16px; border-radius: 6px; border: 1px solid #d1d5db; cursor: pointer; background: #fff;">Tutup</button>
    </div>
</body>

</html>