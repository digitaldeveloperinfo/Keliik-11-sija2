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
        <div class="doctor-info">
            <h3>Informasi Dokter:</h3>
            <p>
                <strong>Nama:</strong> {{ $dokter->nama_dokter ?? 'N/A' }}<br>
                @if(isset($dokter->spesialis))
                    <strong>Spesialis:</strong> {{ $dokter->spesialis }}<br>
                @endif
                <strong>ID:</strong> {{ $dokter->id_dokter ?? $dokter->id }}
            </p>
        </div>
    @elseif(isset($datas) && count($datas) > 0 && isset($datas[0]->id_dokter))
        <div class="doctor-info">
            <h3>Informasi Dokter:</h3>
            <p>
                <strong>Nama:</strong> {{ $datas[0]->nama_dokter ?? 'N/A' }}<br>
                <strong>ID:</strong> {{ $datas[0]->id_dokter ?? 'N/A' }}
            </p>
        </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Nama Dokter</th>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($datas) && count($datas) > 0)
                @php $no = 1; @endphp
                @foreach($datas as $data)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $data->nama_layanan ?? $data->service_name ?? 'N/A' }}</td>
                    <td>{{ $data->nama_dokter ?? $data->doctor_name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($data->hari ?? 'N/A') }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->waktu_mulai ?? '00:00:00')->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->waktu_selesai ?? '00:00:00')->format('H:i') }}</td>
                    <td>
                        @if(($data->is_active ?? 1) == 1)
                            <span style="color: green;">Aktif</span>
                        @else
                            <span style="color: red;">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data ditemukan</td>
                </tr>
            @endif
        </tbody>
    </table>
    
    @if(isset($datas) && count($datas) > 0)
        <div class="total-section">
            <p><strong>Total Jumlah Jadwal: {{ count($datas) }}</strong></p>
        </div>
    @endif
    
    <div class="footer">
        <p>Dicetak oleh: {{ Auth::user() ? Auth::user()->name : 'Sistem' }}</p>
        <p>Tanggal: {{ date('d M Y H:i:s') }}</p>
    </div>
    
    <div class="signature">
        <p>Kepala Klinik</p>
        <br><br>
        <p><strong>(__________________)</strong></p>
    </div>
</body>
</html>