@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Tambah Data Proyek Baru</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf
        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
            <table class="table table-bordered align-middle">
                <tbody>
                    @php
                        // definisikan tipe input sesuai kolom
                        $columns = [
                            'master' => 'text',
                            'requirement_track_no' => 'text',
                            'description_project' => 'textarea',
                            'wbs' => 'text',
                            'status_order' => 'text',
                            'tipe_desain' => 'text',
                            'nama_proyek' => 'text',
                            'ihld_lop_id' => 'text',
                            'smart_planning_polygon_id' => 'text',
                            'eproposal_lop_id' => 'text',
                            'eproposal_lop_parent_id' => 'text',
                            'kode_program' => 'text',
                            'revenue_plan' => 'text',
                            'nama_cfu' => 'text',
                            'kategori' => 'text',
                            'jenis_program' => 'text',
                            'batch_program' => 'text',
                            'regional' => 'text',
                            'witel' => 'text',
                            'subdistrict' => 'text',
                            'datel' => 'text',
                            'sto' => 'text',
                            'wok' => 'text',
                            'telkomsel_area' => 'text',
                            'telkomsel_regional' => 'text',
                            'telkomsel_branch' => 'text',
                            'telkomsel_cluster' => 'text',
                            'durasi_desain' => 'text',
                            'total_boq' => 'number',
                            'capex_per_port' => 'number',
                            'tahun_program' => 'number',
                            'odp_plan' => 'number',
                            'odp_real' => 'number',
                            'alpro_mtel' => 'text',
                            'jenis_kebutuhan_olt' => 'text',
                            'jenis_kebutuhan_otn' => 'text',
                            'site_bts_csf' => 'text',
                            'total_port' => 'number',
                            'no_pr' => 'text',
                            'no_po' => 'text',
                            'nilai_po' => 'number',
                            'no_gr' => 'text',
                            'nilai_gr' => 'number',
                            'no_ir' => 'text',
                            'nilai_ir' => 'number',
                            'status_eproposal' => 'text',
                            'status_tomps' => 'text',
                            'status_tomps_last_activity' => 'text',
                            'status_sap' => 'text',
                            'status_proyek' => 'text',
                            'estimasi_go_live' => 'date',
                            'kategori_mitra' => 'text',
                            'nama_mitra' => 'text',
                            'odp_go_live' => 'textarea',
                            'star_click_id' => 'text',
                            'no_pr_duplikat' => 'text',
                            'nilai_pr' => 'number',
                            'no_po_duplikat' => 'text',
                            'po_line_item' => 'text',
                            'nilai_po_duplikat' => 'number',
                            'no_gr_duplikat' => 'text',
                            'nilai_gr_duplikat' => 'number',
                            'keterangan' => 'textarea',
                            'keterangan_2' => 'textarea',
                            'district' => 'text',
                            'co' => 'text',
                            'supervisor_tif' => 'text',
                            'supervisor_tif_realisasi' => 'text',
                            'waslak' => 'text',
                            'waspang' => 'text',
                            'tim_ut' => 'text',
                        ];
                    @endphp

                    @foreach ($columns as $column => $type)
                        <tr>
                            <th style="width: 25%">{{ ucwords(str_replace('_', ' ', $column)) }}</th>
                            <td>
                                @if ($type === 'textarea')
                                    <textarea name="{{ $column }}" class="form-control" rows="2">{{ old($column) }}</textarea>
                                @elseif ($type === 'number')
                                    <input type="number" step="any" name="{{ $column }}" class="form-control" value="{{ old($column) }}">
                                @elseif ($type === 'date')
                                    <input type="date" name="{{ $column }}" class="form-control" value="{{ old($column) }}">
                                @else
                                    <input type="text" name="{{ $column }}" class="form-control" value="{{ old($column) }}">
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 mb-5 text-end">
            <a href="{{ route('projects.index', ['page' => session('projects_page', 1)]) }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary fw-bold">Simpan</button>
        </div>
    </form>
</div>
@endsection
