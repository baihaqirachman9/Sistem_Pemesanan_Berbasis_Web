@extends('layouts.dashboard')

@section('title', 'Buat Pesanan Manual')
@section('page_title', 'Buat Pesanan Manual')

@section('content')
<div class="panel">
    <form method="POST" action="{{ route('cashier.manual-orders.store') }}">
        @csrf

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Nama Pelanggan</label>
                <input class="form-control" name="customer_name" value="{{ old('customer_name') }}" placeholder="Opsional">
            </div>

            <div class="col-md-4">
                <label class="form-label">Nomor Meja</label>
                <input class="form-control" name="table_number" value="{{ old('table_number') }}" placeholder="Contoh: M01" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Metode Pembayaran</label>
                <select class="form-select" name="payment_method" required>
                    <option value="cash">Cash</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
        </div>

        <h5 class="mb-3">Pilih Menu</h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="120">Qty</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">
                            </td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <input class="form-control" type="number" name="items[{{ $index }}][quantity]" value="0" min="0" max="{{ $product->stock }}">
                            </td>
                            <td>
                                <input class="form-control" name="items[{{ $index }}][note]" placeholder="Opsional">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button class="btn btn-orange" type="submit">
            <i data-lucide="save"></i> Buat Pesanan
        </button>
    </form>
</div>
@endsection