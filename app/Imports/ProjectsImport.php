<?php
namespace App\Imports;
ini_set('max_execution_time', 300);
ini_set('memory_limit', '512M');

use App\Models\Project;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ProjectsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Fungsi bantu untuk ubah angka Excel (45583) menjadi tanggal
        $toDate = function ($value) {
            if (is_numeric($value)) {
                try {
                    return \Carbon\Carbon::instance(Date::excelToDateTimeObject($value));
                } catch (\Exception $e) {
                    return null;
                }
            }
            if (is_string($value)) {
                $timestamp = strtotime($value);
                return $timestamp ? date('Y-m-d', $timestamp) : null;
            }
            return null;
        };

        // Fungsi bantu untuk ubah teks angka ke float (atau null jika bukan angka)
        $toFloat = function ($value) {
            if ($value === null || trim($value) === '' || $value === '-' || strtolower($value) === 'n/a') {
                return null;
            }
            $clean = preg_replace('/[^0-9.\-]/', '', $value);
            return is_numeric($clean) ? (float) $clean : null;
        };

        return new Project([
            'master' => $row['master'] ?? null,
            'requirement_track_no' => $row['requirement_track_no'] ?? null,
            'description_project' => $row['description_project'] ?? null,
            'wbs' => $row['wbs'] ?? null,
            'status_order' => $row['status_order'] ?? null,
            'tipe_desain' => $row['tipe_desain'] ?? null,
            'nama_proyek' => $row['nama_proyek'] ?? null,
            'ihld_lop_id' => $row['ihld_lop_id'] ?? null,
            'smart_planning_polygon_id' => $row['smart_planning_polygon_id'] ?? null,
            'eproposal_lop_id' => $row['eproposal_lop_id'] ?? null,
            'eproposal_lop_parent_id' => $row['eproposal_lop_parent_id'] ?? null,
            'kode_program' => $row['kode_program'] ?? null,
            'revenue_plan' => $row['revenue_plan'] ?? null,
            'nama_cfu' => $row['nama_cfu'] ?? null,
            'kategori' => $row['kategori'] ?? null,
            'jenis_program' => $row['jenis_program'] ?? null,
            'batch_program' => $row['batch_program'] ?? null,
            'regional' => $row['regional'] ?? null,
            'witel' => $row['witel'] ?? null,
            'subdistrict' => $row['subdistrict'] ?? null,
            'datel' => $row['datel'] ?? null,
            'sto' => $row['sto'] ?? null,
            'wok' => $row['wok'] ?? null,
            'telkomsel_area' => $row['telkomsel_area'] ?? null,
            'telkomsel_regional' => $row['telkomsel_regional'] ?? null,
            'telkomsel_branch' => $row['telkomsel_branch'] ?? null,
            'telkomsel_cluster' => $row['telkomsel_cluster'] ?? null,
            'durasi_desain' => $row['durasi_desain'] ?? null,
            'total_boq' => $toFloat($row['total_boq'] ?? null),
            'capex_per_port' => $toFloat($row['capex_per_port'] ?? null),
            'tahun_program' => $row['tahun_program'] ?? null,
            'odp_plan' => $toFloat($row['odp_plan'] ?? null),
            'odp_real' => $toFloat($row['odp_real'] ?? null),
            'alpro_mtel' => $row['alpro_mtel'] ?? null,
            'jenis_kebutuhan_olt' => $row['jenis_kebutuhan_olt'] ?? null,
            'jenis_kebutuhan_otn' => $row['jenis_kebutuhan_otn'] ?? null,
            'site_bts_csf' => $row['site_bts_csf'] ?? null,
            'total_port' => $toFloat($row['total_port'] ?? null),
            'no_pr' => $row['no_pr'] ?? null,
            'no_po' => $row['no_po'] ?? null,
            'nilai_po' => $toFloat($row['nilai_po'] ?? null),
            'no_gr' => $row['no_gr'] ?? null,
            'nilai_gr' => $toFloat($row['nilai_gr'] ?? null),
            'no_ir' => $row['no_ir'] ?? null,
            'nilai_ir' => $toFloat($row['nilai_ir'] ?? null),
            'status_eproposal' => $row['status_eproposal'] ?? null,
            'status_tomps' => $row['status_tomps'] ?? null,
            'status_tomps_last_activity' => $row['status_tomps_last_activity'] ?? null,
            'status_sap' => $row['status_sap'] ?? null,
            'status_proyek' => $row['status_proyek'] ?? null,
            'estimasi_go_live' => $toDate($row['estimasi_go_live'] ?? null),
            'kategori_mitra' => $row['kategori_mitra'] ?? null,
            'nama_mitra' => $row['nama_mitra'] ?? null,
            'odp_go_live' => $row['odp_go_live'] ?? null,
            'star_click_id' => $row['star_click_id'] ?? null,
            'no_pr_duplikat' => $row['no_pr_duplikat'] ?? null,
            'nilai_pr' => $toFloat($row['nilai_pr'] ?? null),
            'no_po_duplikat' => $row['no_po_duplikat'] ?? null,
            'po_line_item' => $row['po_line_item'] ?? null,
            'nilai_po_duplikat' => $toFloat($row['nilai_po_duplikat'] ?? null),
            'no_gr_duplikat' => $row['no_gr_duplikat'] ?? null,
            'nilai_gr_duplikat' => $toFloat($row['nilai_gr_duplikat'] ?? null),
            'keterangan' => $row['keterangan'] ?? null,
            'keterangan_2' => $row['keterangan_2'] ?? null,
            'district' => $row['district'] ?? null,
            'co' => $row['co'] ?? null,
            'supervisor_tif' => $row['supervisor_tif'] ?? null,
            'supervisor_tif_realisasi' => $row['supervisor_tif_realisasi'] ?? null,
            'waslak' => $row['waslak'] ?? null,
            'waspang' => $row['waspang'] ?? null,
            'tim_ut' => $row['tim_ut'] ?? null,
        ]);
    }
}