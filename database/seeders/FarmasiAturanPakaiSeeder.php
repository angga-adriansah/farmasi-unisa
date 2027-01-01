<?php

namespace Database\Seeders;

use App\Models\Farmasi\AturanPakai;
use Illuminate\Database\Seeder;

class FarmasiAturanPakaiSeeder extends Seeder
{
    public function run(): void
    {
        $aturanList = [
            ['kode_aturan' => 'AP-01', 'label_aturan_pakai' => '3 x 1 tablet sesudah makan', 'petunjuk_dosis_default' => '1 tablet tiap 8 jam', 'aktif' => true],
            ['kode_aturan' => 'AP-02', 'label_aturan_pakai' => '2 x 1 tablet sesudah makan', 'petunjuk_dosis_default' => '1 tablet tiap 12 jam', 'aktif' => true],
            ['kode_aturan' => 'AP-03', 'label_aturan_pakai' => '1 x 1 tablet sesudah makan', 'petunjuk_dosis_default' => '1 tablet pagi hari', 'aktif' => true],
            ['kode_aturan' => 'AP-04', 'label_aturan_pakai' => '1 x 1 tablet malam hari sebelum tidur', 'petunjuk_dosis_default' => '1 tablet menjelang tidur', 'aktif' => true],
            ['kode_aturan' => 'AP-05', 'label_aturan_pakai' => '3 x 1 kapsul sebelum makan', 'petunjuk_dosis_default' => '1 kapsul 30 menit sebelum makan', 'aktif' => true],
            ['kode_aturan' => 'AP-06', 'label_aturan_pakai' => '3 x 1 kapsul sesudah makan', 'petunjuk_dosis_default' => '1 kapsul tiap 8 jam sampai habis', 'aktif' => true],
            ['kode_aturan' => 'AP-07', 'label_aturan_pakai' => '3 x 1 sendok takar (5 ml) sesudah makan', 'petunjuk_dosis_default' => '5 ml tiap 8 jam, kocok dahulu', 'aktif' => true],
            ['kode_aturan' => 'AP-08', 'label_aturan_pakai' => '2 x 1 tablet jika perlu (nyeri/demam)', 'petunjuk_dosis_default' => 'Maksimal 2 tablet per hari', 'aktif' => true],
            ['kode_aturan' => 'AP-09', 'label_aturan_pakai' => 'Oleskan tipis 2 x sehari pada area sakit', 'petunjuk_dosis_default' => 'Pemakaian luar, pagi dan malam', 'aktif' => true],
            ['kode_aturan' => 'AP-10', 'label_aturan_pakai' => '2 tetes 3 x sehari pada mata yang sakit', 'petunjuk_dosis_default' => 'Teteskan pada mata kanan/kiri', 'aktif' => true],
            ['kode_aturan' => 'AP-11', 'label_aturan_pakai' => '1 x 1 sachet dilarutkan dalam 200 ml air', 'petunjuk_dosis_default' => 'Diminum segera setelah dilarutkan', 'aktif' => true],
            ['kode_aturan' => 'AP-12', 'label_aturan_pakai' => '3 x 1 tablet bila batuk berdahak', 'petunjuk_dosis_default' => '1 tablet tiap 8 jam sesudah makan', 'aktif' => true],
        ];

        foreach ($aturanList as $data) {
            AturanPakai::updateOrCreate(
                ['kode_aturan' => $data['kode_aturan']],
                $data
            );
        }
    }
}