<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kegiatan SPPG Tegaldatar</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .logo-section {
            width: 100%;
        }
        .logo-section td {
            vertical-align: middle;
        }
        .title {
            font-size: 18pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            color: #1e293b;
        }
        .subtitle {
            font-size: 10pt;
            color: #64748b;
            margin: 5px 0 0 0;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
            font-size: 10pt;
        }
        .info-table td {
            padding: 4px 0;
        }
        .info-table .label {
            color: #64748b;
            width: 120px;
        }
        .info-table .value {
            font-weight: bold;
            color: #1e293b;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            padding: 10px;
            font-size: 9pt;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            color: #475569;
        }
        .data-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 10px;
            font-size: 9.5pt;
            vertical-align: top;
        }
        .category-badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #e0e7ff;
            color: #4338ca;
            border-radius: 4px;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #ecfdf5;
            color: #047857;
            border-radius: 4px;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-draft {
            background-color: #f1f5f9;
            color: #475569;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
        .page-break {
            page-break-after: always;
        }
        .img-gallery {
            margin-top: 5px;
        }
        .img-thumbnail {
            width: 80px;
            height: 60px;
            object-cover: cover;
            margin-right: 5px;
            margin-bottom: 5px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header">
        <table class="logo-section">
            <tr>
                <td>
                    <h1 class="title">SPPG TEGALDATAR</h1>
                    <p class="subtitle">Kecamatan Maniis, Kabupaten Purwakarta, Jawa Barat</p>
                    <p class="subtitle" style="font-weight: bold;">LAPORAN KEGIATAN HARIAN OPERASIONAL</p>
                </td>
                <td style="text-align: right; font-size: 9pt; color: #94a3b8;">
                    Dokumen Digital E-Reporting
                </td>
            </tr>
        </table>
    </div>

    <!-- Metadata Section -->
    <table class="info-table">
        <tr>
            <td class="label">Periode Laporan</td>
            <td class="value">: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</td>
            <td class="label">Tanggal Cetak</td>
            <td class="value">: {{ now()->format('d F Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Total Kegiatan</td>
            <td class="value">: {{ $activities->count() }} Record</td>
            <td class="label">Status Dokumen</td>
            <td class="value">: TERVERIFIKASI SISTEM</td>
        </tr>
    </table>

    <!-- Main Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 45%;">Rincian Kegiatan</th>
                <th style="width: 15%;">Lokasi</th>
                <th style="width: 10%;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td style="font-weight: bold;">
                        {{ $activity->activity_date->format('d M Y') }}
                    </td>
                    <td>
                        <span class="category-badge">{{ $activity->category }}</span>
                        <div style="margin-top: 5px;">
                            @if($activity->status === 'Published')
                                <span class="status-badge">PUB</span>
                            @else
                                <span class="status-badge status-draft">DFT</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: bold; color: #0f172a; font-size: 10pt;">{{ $activity->title }}</div>
                        <div style="margin-top: 4px; color: #475569;">{{ $activity->description }}</div>
                        
                        <!-- Show documentation thumbnails if they exist -->
                        @if($activity->images->isNotEmpty())
                            <div class="img-gallery">
                                @foreach($activity->images as $img)
                                    @php
                                        $filePath = public_path('storage/' . $img->image);
                                    @endphp
                                    @if(file_exists($filePath))
                                        <img src="{{ $filePath }}" class="img-thumbnail">
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>{{ $activity->location }}</td>
                    <td style="font-weight: bold;">{{ $activity->user->name ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 30px;">
                        Tidak ada catatan kegiatan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Sign-off footer -->
    <div style="margin-top: 50px; width: 100%;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 60%; border: none;"></td>
                <td style="width: 40%; text-align: center; border: none; font-size: 10pt;">
                    <p>Maniis, {{ now()->format('d F Y') }}</p>
                    <p style="margin-top: 5px; font-weight: bold;">Kepala Instansi SPPG Tegaldatar</p>
                    <div style="margin-top: 60px; border-bottom: 1px solid #333; width: 180px; display: inline-block;"></div>
                    <p style="margin-top: 5px; font-size: 9pt; color: #64748b;">NIP. ........................................</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- PDF Footer -->
    <div class="footer">
        SPPG Tegaldatar E-Reporting System &copy; {{ now()->year }} - Halaman 1 dari 1
    </div>

</body>
</html>
