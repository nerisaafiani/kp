<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // === sesuai urutan kolom di Excel ===
            $table->string('master')->nullable();
            $table->string('requirement_track_no')->nullable();
            $table->text('description_project')->nullable();
            $table->string('wbs')->nullable();
            $table->string('status_order')->nullable();
            $table->string('tipe_desain')->nullable();
            $table->string('nama_proyek')->nullable();
            $table->string('ihld_lop_id')->nullable();
            $table->string('smart_planning_polygon_id')->nullable();
            $table->string('eproposal_lop_id')->nullable();
            $table->string('eproposal_lop_parent_id')->nullable();
            $table->string('kode_program')->nullable();
            $table->string('revenue_plan')->nullable();
            $table->string('nama_cfu')->nullable();
            $table->string('kategori')->nullable();
            $table->string('jenis_program')->nullable();
            $table->string('batch_program')->nullable();
            $table->string('regional')->nullable();
            $table->string('witel')->nullable();
            $table->string('subdistrict')->nullable();
            $table->string('datel')->nullable();
            $table->string('sto')->nullable();
            $table->string('wok')->nullable();
            $table->string('telkomsel_area')->nullable();
            $table->string('telkomsel_regional')->nullable();
            $table->string('telkomsel_branch')->nullable();
            $table->string('telkomsel_cluster')->nullable();
            $table->string('durasi_desain')->nullable();
            $table->double('total_boq')->nullable();
            $table->double('capex_per_port')->nullable();
            $table->year('tahun_program')->nullable();
            $table->integer('odp_plan')->nullable();
            $table->integer('odp_real')->nullable();
            $table->string('alpro_mtel')->nullable();
            $table->string('jenis_kebutuhan_olt')->nullable();
            $table->string('jenis_kebutuhan_otn')->nullable();
            $table->string('site_bts_csf')->nullable();
            $table->integer('total_port')->nullable();
            $table->string('no_pr')->nullable();
            $table->string('no_po')->nullable();
            $table->double('nilai_po')->nullable();
            $table->string('no_gr')->nullable();
            $table->double('nilai_gr')->nullable();
            $table->string('no_ir')->nullable();
            $table->double('nilai_ir')->nullable();
            $table->string('status_eproposal')->nullable();
            $table->string('status_tomps')->nullable();
            $table->string('status_tomps_last_activity')->nullable();
            $table->string('status_sap')->nullable();
            $table->string('status_proyek')->nullable();
            $table->date('estimasi_go_live')->nullable();
            $table->string('kategori_mitra')->nullable();
            $table->string('nama_mitra')->nullable();
            $table->text('odp_go_live')->nullable();
            $table->string('star_click_id')->nullable();
            $table->string('no_pr_duplikat')->nullable();
            $table->double('nilai_pr')->nullable();
            $table->string('po_line_item')->nullable();
            $table->double('nilai_po_duplikat')->nullable();
            $table->string('no_gr_duplikat')->nullable();
            $table->double('nilai_gr_duplikat')->nullable();
            $table->text('keterangan')->nullable();
            $table->text('keterangan_2')->nullable();
            $table->string('district')->nullable();
            $table->string('co')->nullable();
            $table->string('supervisor_tif')->nullable();
            $table->string('supervisor_tif_realisasi')->nullable();
            $table->string('waslak')->nullable();
            $table->string('waspang')->nullable();
            $table->string('tim_ut')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
