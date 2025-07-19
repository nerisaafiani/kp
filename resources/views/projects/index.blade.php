@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    {{-- Header --}}
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Proyek</h5>
        <a href="{{ route('projects.create') }}" class="btn btn-light btn-sm fw-bold">
            Tambah ＋
        </a>
    </div>

    <div class="card-body">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Search Bar (Baris Terpisah di Atas) --}}
        <form method="GET" action="{{ route('projects.index') }}" id="filterForm">
            <div class="mb-4">
                <label class="form-label fw-bold">Cari Proyek (Nama, Witel, Subdistrict, Waspang, Tim UT)</label>
                <div class="input-group">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                           placeholder="Ketik untuk mencari...">
                    <button type="submit" class="btn btn-success">Cari</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>

            {{-- Filter Dropdown (Berbaris Rapi di Bawah Search Bar) --}}
            <div class="row g-3 align-items-end mb-4">
                <div class="col-md-3">
                    <label class="form-label">Witel</label>
                    <select name="witel" id="witel" class="form-select">
                        <option value="">Semua</option>
                        @foreach($witels as $witel)
                            <option value="{{ $witel }}" {{ request('witel') == $witel ? 'selected' : '' }}>
                                {{ $witel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Subdistrict</label>
                    <select name="subdistrict" id="subdistrict" class="form-select">
                        <option value="">Semua</option>
                        @foreach($subdistricts as $s)
                            <option value="{{ $s }}" {{ request('subdistrict') == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Waspang</label>
                    <select name="waspang" id="waspang" class="form-select">
                        <option value="">Semua</option>
                        @foreach($waspangs as $w)
                            <option value="{{ $w }}" {{ request('waspang') == $w ? 'selected' : '' }}>
                                {{ $w }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">TIM UT</label>
                    <select name="tim_ut" id="tim_ut" class="form-select">
                        <option value="">Semua</option>
                        @foreach($timuts as $t)
                            <option value="{{ $t }}" {{ request('tim_ut') == $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        {{-- Tabel Data --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-primary text-center">
                    <tr>
                        <th style="width: 60px;">No</th> {{-- ✅ kolom urutan --}}
                        <th>Nama Proyek</th>
                        <th>Witel</th>
                        <th>Subdistrict</th>
                        <th>Waspang</th>
                        <th>TIM UT</th>
                        <th style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $index => $project)
                        <tr>
                            {{-- ✅ nomor urut berdasarkan pagination --}}
                            <td class="text-center fw-semibold">
                                {{ $projects->firstItem() + $index }}
                            </td>
                            <td>{{ $project->nama_proyek }}</td>
                            <td>{{ $project->witel }}</td>
                            <td>{{ $project->subdistrict }}</td>
                            <td>{{ $project->waspang }}</td>
                            <td>{{ $project->tim_ut }}</td>
                            <td class="text-center">
                                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                <a href="{{ route('projects.edit', ['project' => $project->id] + request()->query()) }}" 
                                    class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data proyek</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            <nav>
                {{ $projects->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>
</div>

{{-- AJAX untuk filter berjenjang --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selects = ['witel', 'subdistrict', 'waspang'];

    selects.forEach(id => {
        document.getElementById(id).addEventListener('change', function() {
            const params = {
                witel: document.getElementById('witel').value,
                subdistrict: document.getElementById('subdistrict').value,
                waspang: document.getElementById('waspang').value,
            };

            fetch(`/filter-options?` + new URLSearchParams(params))
                .then(res => res.json())
                .then(data => {
                    updateOptions('subdistrict', data.subdistricts);
                    updateOptions('waspang', data.waspangs);
                    updateOptions('tim_ut', data.timuts);
                });
        });
    });

    function updateOptions(id, items) {
        const select = document.getElementById(id);
        const current = select.value;
        select.innerHTML = '<option value="">Semua</option>';
        items.forEach(v => {
            if (v) {
                const opt = document.createElement('option');
                opt.value = v;
                opt.textContent = v;
                if (v === current) opt.selected = true;
                select.appendChild(opt);
            }
        });
    }
});
</script>
@endsection
