@extends('layouts.app')
@section('title', 'Manajemen Akun Staff')
@section('page-heading', 'Manajemen Akun Staff')
@section('content')
<section class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:20px">
        <div>
            <h1>Manajemen Akun Staff</h1>
            <p style="margin:5px 0 0">Kelola akun Staff</p>
        </div>
        <a class="btn" href="{{ route('staff-accounts.create') }}">＋ Tambah Akun Staff</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:60px">No.</th>
                    <th>NIP</th>
                    <th>Nama Staff</th>
                    <th>Email</th>
                    <th style="width:190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staffAccounts as $staff)
                    <tr>
                        <td>{{ $staffAccounts->firstItem() + $loop->index }}</td>
                        <td>{{ $staff->nip }}</td>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->email ?: '—' }}</td>
                        <td>
                            <div style="display:flex;gap:7px;flex-wrap:wrap">
                                <a class="btn secondary" href="{{ route('staff-accounts.edit', $staff) }}">Edit</a>
                                <form method="POST" action="{{ route('staff-accounts.destroy', $staff) }}" onsubmit="return confirm('Yakin ingin menghapus akun Staff ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;padding:30px;color:#788596">Belum ada akun Staff.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $staffAccounts->links() }}</div>
</section>
@endsection
