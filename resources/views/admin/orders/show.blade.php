@extends('layouts.admin')

@section('title', 'Detail Pesanan - ' . $order->order_number)

@section('content')
<div class="row">
    {{-- Kolom Kiri untuk Detail Item --}}
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Detail Item Pesanan</h6>
                {{-- Tombol Cetak Struk, membuka tab baru --}}
                <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-print fa-sm"></i> Cetak Struk
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->details as $detail)
                            <tr>
                                <td>{{ $detail->menuItem->name ?? 'Menu Telah Dihapus' }}</td>
                                <td class="text-center">{{ $detail->quantity }}</td>
                                <td class="text-right">Rp {{ number_format($detail->price_at_order, 0, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($detail->price_at_order * $detail->quantity, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <td colspan="3" class="text-right h5">Total:</td>
                                <td class="text-right h5">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan untuk Informasi & Update Status --}}
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Pesanan</h6>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <p><strong>Nomor Pesanan:</strong><br>{{ $order->order_number }}</p>
                <p><strong>Nama Pemesan:</strong><br>{{ $order->customer_name }}</p>
                <p><strong>Waktu Pesan:</strong><br>{{ $order->created_at->format('d M Y, H:i') }} WITA</p>
                <hr>
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="status"><strong>Ubah Status Pesanan:</strong></label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Tertunda</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="ready_for_pickup" {{ $order->status == 'ready_for_pickup' ? 'selected' : '' }}>Siap Diambil</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
