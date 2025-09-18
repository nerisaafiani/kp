@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Data</h5>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projects.update', $project->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="table-responsive" style="max-height: 75vh; overflow-y: auto;">
                <table class="table table-bordered align-middle">
                    <tbody>
                        @php
                            $fields = [
                                'master','requirement_track_no','description_project','wbs','status_order',
                                'tipe_desain','nama_proyek','ihld_lop_id','smart_planning_polygon_id','eproposal_lop_id',
                                'eproposal_lop_parent_id','kode_program','revenue_plan','nama_cfu','kategori',
                                'jenis_program','batch_program','regional','witel','subdistrict','datel','sto','wok',
                                'telkomsel_area','telkomsel_regional','telkomsel_branch','telkomsel_cluster','durasi_desain',
                                'total_boq','capex_per_port','tahun_program','odp_plan','odp_real','alpro_mtel',
                                'jenis_kebutuhan_olt','jenis_kebutuhan_otn','site_bts_csf','total_port',
                                'no_pr','nilai_pr','no_po','nilai_po','no_gr','nilai_gr','no_ir','nilai_ir',
                                'status_eproposal','status_tomps','status_tomps_last_activity','status_sap',
                                'status_proyek','estimasi_go_live','kategori_mitra','nama_mitra','odp_go_live',
                                'star_click_id','no_pr_duplikat','no_po_duplikat','po_line_item','nilai_po_duplikat',
                                'no_gr_duplikat','nilai_gr_duplikat','keterangan','keterangan_2','district','co',
                                'supervisor_tif','supervisor_tif_realisasi','waslak','waspang','tim_ut'
                            ];
                        @endphp

                        @foreach($fields as $field)
                            <tr>
                                <th style="width: 25%; text-transform: capitalize;">
                                    {{ str_replace('_', ' ', ucfirst($field)) }}
                                </th>
                                <td>
                                    @php
                                        $type = 'text';
                                        if (in_array($field, ['nilai_po','nilai_gr','nilai_ir','nilai_pr','capex_per_port','total_boq'])) {
                                            $type = 'number';
                                        } elseif ($field === 'estimasi_go_live') {
                                            $type = 'date';
                                        }
                                    @endphp
                                    <input 
                                        type="{{ $type }}" 
                                        step="{{ $type === 'number' ? '0.01' : '' }}"
                                        name="{{ $field }}" 
                                        value="{{ old($field, $field === 'estimasi_go_live' && $project->$field ? \Carbon\Carbon::parse($project->$field)->format('Y-m-d') : $project->$field) }}"
                                        class="form-control"
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('projects.index', ['page' => session('projects_page', 1)]) }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning text-white fw-bold">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
