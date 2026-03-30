@extends("be.master")
@section('purchasing')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">{{ $title }}</h4>
            <div class="ms-5">
                <a href="{{ route('purchasing.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="mb-3">Detail Transaksi</h6>
                            <div><strong>No Invoice:</strong> {{ $purchase->no_invoice }}</div>
                            <div><strong>Tanggal Beli:</strong> {{ $purchase->tgl_beli }}</div>
                            <div><strong>Distributor:</strong> {{ $purchase->distributor->nama_distributor }}</div>
                        </div>
                    </div>

                    <div class="table-responsive-sm">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="center">#</th>
                                    <th>Item</th>
                                    <th class="right">Harga Beli</th>
                                    <th class="center">Qty</th>
                                    <th class="center">Margin</th>
                                    <th class="right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchase->details as $index => $detail)
                                <tr>
                                    <td class="center">{{ $index + 1 }}</td>
                                    <td class="left strong">{{ $detail->medicine->nama_obat }}</td>
                                    <td class="right">Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                                    <td class="center">{{ $detail->jumlah_beli }}</td>
                                    <td class="center">Rp {{ number_format($detail->margin_jual, 0, ',', '.') }}</td>
                                    <td class="right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-end fw-bold">Total Bayar</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($purchase->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
