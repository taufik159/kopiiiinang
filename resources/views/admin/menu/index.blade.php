@extends('layouts.admin')

@section('title', 'Daftar Menu Kopi')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Menu</h6>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm float-right">Tambah Menu Baru</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menuItems as $item)
                        <tr>
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" width="100">
                                @else
                                    <span>No Image</span>
                                @endif
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>
                                @if($item->is_visible)
                                    <span class="badge badge-success">Ditampilkan</span>
                                @else
                                    <span class="badge badge-danger">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.menu.edit', $item->id) }}" class="btn btn-info btn-sm">Edit</a>
                                <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $menuItems->links() }}
    </div>
</div>
@endsection