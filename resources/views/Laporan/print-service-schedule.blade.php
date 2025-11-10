<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laporan Service Schedule' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        
        .header .date {
            margin-top: 5px;
            font-size: 14px;
            color: #666;
        }
        
        .company-info {
            text-align: left;
            margin-bottom: 20px;
        }
        
        .doctor-info {
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .doctor-info h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 14px;
        }
        
        .total-section {
            margin-top: 30px;
            width: 300px;
            margin-left: auto;
        }
        
        .signature {
            margin-top: 60px;
            text-align: center;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title ?? 'Laporan Service Schedule' }}</h1>
        <div class="date">Tanggal Cetak: {{ date('d M Y H:i') }}</div>
    </div>
    
    <div class="company-info">
        <h2>Klinik 11 Sija2</h2>
        <p>
            Jl. Contoh Alamat Klinik No. 123<br>
            Kota, Provinsi 12345<br>
            Telp: (021) 12345678<br>
            Email: info@klinik11sija2.com
        </p>
    </div>
    
    @if(isset($dokter) && $dokter)
        <div class="doctor-info" style="display: flex; align-items: flex-start; gap: 24px;">
            @if(!empty($dokter->dokter_foto))
                @php
                    $fotoPath = $dokter->dokter_foto;
                    // Hilangkan public/ jika sudah ada di depan
                    $cleanPath = preg_replace('/^public\//', '', $fotoPath);
                    $absPath = public_path($cleanPath);
                    if (file_exists($absPath)) {
                        $type = pathinfo($absPath, PATHINFO_EXTENSION);
                        $dataImg = base64_encode(file_get_contents($absPath));
                        echo '<img src="data:image/' . $type . ';base64,' . $dataImg . '" alt="Foto Dokter" style="width:90px; height:90px; object-fit:cover; border-radius:8px; border:1px solid #ccc;">';
                    }
                @endphp
            @endif
            <div>
                <h3>Informasi Dokter:</h3>
                <p>
                    <strong>Nama:</strong> {{ $dokter->nama_dokter ?? 'Semua Dokter' }}<br>
                    @if(isset($dokter->spesialis))
                        <strong>Spesialis:</strong> {{ $dokter->spesialis }}<br>
                    @endif
                    <strong>Status:</strong> {{ $dokter ? 'Dokter Tertentu' : 'Semua Dokter' }}
                </p>
            </div>
        </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Nama Dokter</th>
                <th>Biaya Layanan</th>
                <th>Foto Layanan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($datas) && $datas->count() > 0)
                @php $no = 1; @endphp
                @foreach($datas as $data)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $data->nama_layanan ?? $data->service_name ?? 'N/A' }}</td>
                    <td>{{ $data->nama_dokter ?? $data->doctor_name ?? 'N/A' }}</td>
                    <td>Rp {{ number_format($data->biaya_layanan ?? 0, 0, ',', '.') }}</td>
                    <td>
                        @foreach(['foto1','foto2','foto3','foto4','foto5'] as $foto)
                            @php
                                $fotoPath = $data->$foto ?? '';
                                if ($fotoPath) {
                                    // Hilangkan public/ jika sudah ada di depan
                                    $cleanPath = preg_replace('/^public\//', '', $fotoPath);
                                    $absPath = public_path($cleanPath);
                                    if (file_exists($absPath)) {
                                        $type = pathinfo($absPath, PATHINFO_EXTENSION);
                                        $dataImg = base64_encode(file_get_contents($absPath));
                                        echo '<img src="data:image/' . $type . ';base64,' . $dataImg . '" alt="Foto" style="width:40px; height:40px; object-fit:cover; border-radius:4px; border:1px solid #ccc; margin:2px;">';
                                    }
                                }
                            @endphp
                        @endforeach
                    </td>
                    <td>
                        @if($data->is_active ?? 1)
                            <span style="color: green;">Aktif</span>
                        @else
                            <span style="color: red;">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data ditemukan</td>
                </tr>
            @endif
        </tbody>
    </table>
    
    @if(isset($datas) && $datas->count() > 0)
        <div class="total-section">
            <p><strong>Total Jumlah Jadwal: {{ $datas->count() }}</strong></p>
        </div>
    @endif
    
    <div class="footer">
        <p>Dicetak oleh: {{ Auth::user()->name ?? 'Sistem' }}</p>
        <p>Tanggal: {{ date('d M Y H:i:s') }}</p>
    </div>
    
    <div class="signature">
        <p>Kepala Klinik</p>
        <br><br>
        <p><strong>(__________________)</strong></p>
    </div>
</body>
</html>