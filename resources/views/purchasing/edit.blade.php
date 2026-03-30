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
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Peringatan: Mengedit transaksi ini akan mengatur ulang stok obat yang terlibat.
                    </div>
                    <form action="{{ route('purchasing.update', $purchase->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="no_invoice" class="form-label">No Invoice</label>
                                <input type="text" class="form-control" id="no_invoice" name="no_invoice" value="{{ $purchase->no_invoice }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="tgl_beli" class="form-label">Tanggal Beli</label>
                                <input type="date" class="form-control" id="tgl_beli" name="tgl_beli" value="{{ $purchase->tgl_beli }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="id_distributor" class="form-label">Distributor</label>
                                <select class="form-control" id="id_distributor" name="id_distributor" required>
                                    <option value="">Pilih Distributor</option>
                                    @foreach($distributors as $distributor)
                                        <option value="{{ $distributor->id }}" {{ $purchase->id_distributor == $distributor->id ? 'selected' : '' }}>{{ $distributor->nama_distributor }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr>
                        <h5>Daftar Obat</h5>
                        <table class="table table-bordered" id="itemsTable">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th width="150">Harga Beli</th>
                                    <th width="100">Jumlah</th>
                                    <th width="150">Margin Jual (Rp)</th>
                                    <th width="150">Subtotal</th>
                                    <th width="50">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchase->details as $index => $detail)
                                <tr class="item-row">
                                    <td>
                                        <select class="form-control item-select" name="items[{{ $index }}][id_obat]" required>
                                            <option value="">Pilih Obat</option>
                                            @foreach($medicines as $medicine)
                                                <option value="{{ $medicine->id }}" {{ $detail->id_obat == $medicine->id ? 'selected' : '' }}>{{ $medicine->nama_obat }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control item-price" name="items[{{ $index }}][harga_beli]" min="0" value="{{ $detail->harga_beli }}" required>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control item-qty" name="items[{{ $index }}][jumlah_beli]" min="1" value="{{ $detail->jumlah_beli }}" required>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control item-margin" name="items[{{ $index }}][margin_jual]" min="0" value="{{ $detail->margin_jual }}" required>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control item-subtotal" value="{{ $detail->subtotal }}" readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total Bayar</td>
                                    <td>
                                        <input type="text" class="form-control fw-bold" id="totalBayar" value="{{ $purchase->total_bayar }}" readonly>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="6">
                                        <button type="button" class="btn btn-success btn-sm" id="addRow"><i class="fas fa-plus"></i> Tambah Obat</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                        <button type="submit" class="btn btn-primary mt-3">Update Transaksi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize rowCount based on existing rows
        let rowCount = {{ count($purchase->details) }};

        // Function to format number with thousands separator
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Function to calculate subtotal for a row
        function calculateRow(row) {
            let price = parseFloat(row.find('.item-price').val()) || 0;
            let qty = parseFloat(row.find('.item-qty').val()) || 0;
            let subtotal = price * qty;
            
            // Set subtotal value (formatted)
            row.find('.item-subtotal').val(formatNumber(subtotal));
            
            calculateTotal();
        }

        // Function to calculate grand total
        function calculateTotal() {
            let total = 0;
            // Iterate all rows (both initial and added)
            $('#itemsTable tbody tr').each(function() {
                let row = $(this);
                let price = parseFloat(row.find('.item-price').val()) || 0;
                let qty = parseFloat(row.find('.item-qty').val()) || 0;
                total += price * qty;
            });
            $('#totalBayar').val(formatNumber(total));
        }

        // Calculate initial totals for existing rows
        $('#itemsTable tbody tr').each(function() {
            calculateRow($(this));
        });

        // Event listeners for calculation
        $(document).on('input', '.item-price, .item-qty', function() {
            let row = $(this).closest('tr');
            calculateRow(row);
        });

        // Add Row
        $('#addRow').click(function() {
            let newRow = `
                <tr class="item-row">
                    <td>
                        <select class="form-control item-select" name="items[${rowCount}][id_obat]" required>
                            <option value="">Pilih Obat</option>
                            @foreach($medicines as $medicine)
                                <option value="{{ $medicine->id }}">{{ $medicine->nama_obat }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" class="form-control item-price" name="items[${rowCount}][harga_beli]" min="0" required>
                    </td>
                    <td>
                        <input type="number" class="form-control item-qty" name="items[${rowCount}][jumlah_beli]" min="1" value="1" required>
                    </td>
                    <td>
                        <input type="number" class="form-control item-margin" name="items[${rowCount}][margin_jual]" min="0" value="0" required>
                    </td>
                    <td>
                        <input type="text" class="form-control item-subtotal" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#itemsTable tbody').append(newRow);
            rowCount++;
        });

        // Remove Row
        $(document).on('click', '.remove-row', function() {
            if ($('#itemsTable tbody tr').length > 1) {
                $(this).closest('tr').remove();
                calculateTotal();
            } else {
                alert("Minimal satu obat harus ada.");
            }
        });
    });
</script>

@endsection
