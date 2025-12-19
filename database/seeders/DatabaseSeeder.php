<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Models
use App\Models\{
    User,
    Role,
    DesaProfile,
    Category,
    JabatanDesa,
    PerangkatDesa,
    Gallery,
    GalleryItem,
    Document,
    Layanan,
    LayananPersyaratan,
    Dusun,
    Penduduk,
    Setting
};

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /* =========================
         * ROLE
         * ========================= */
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin      = Role::firstOrCreate(['name' => 'Admin']);
        $operator   = Role::firstOrCreate(['name' => 'Operator']);

        /* =========================
         * USER (ADMIN DEFAULT)
         * ========================= */
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@desa.id'],
            [
                'name'      => 'Administrator Desa',
                'password'  => Hash::make('admin123'),
                'role_id'   => $superAdmin->id,
                'is_active' => true,
            ]
        );

        /* =========================
         * PROFIL DESA
         * ========================= */
        DesaProfile::firstOrCreate(
            ['nama_desa' => 'Desa Contoh'],
            [
                'kode_desa' => '000000',
                'kecamatan' => 'Kecamatan Contoh',
                'kabupaten' => 'Kabupaten Contoh',
                'provinsi'  => 'Provinsi Contoh',
                'alamat'    => 'Jl. Raya Desa No. 1',
                'visi'      => 'Mewujudkan desa mandiri dan sejahtera',
                'misi'      => 'Pelayanan publik yang transparan dan efektif',
            ]
        );

        /* =========================
         * CATEGORY
         * ========================= */
        $categories = ['Berita Desa', 'Pengumuman', 'Agenda'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat)],
                ['nama' => $cat]
            );
        }

        /* =========================
         * JABATAN & PERANGKAT DESA
         * ========================= */
        $kepala = JabatanDesa::firstOrCreate(['nama_jabatan' => 'Kepala Desa']);
        $sekdes = JabatanDesa::firstOrCreate(['nama_jabatan' => 'Sekretaris Desa']);

        PerangkatDesa::firstOrCreate(
            ['nama' => 'Ahmad'],
            [
                'jabatan_id' => $kepala->id,
                'periode_mulai' => 2020,
            ]
        );

        PerangkatDesa::firstOrCreate(
            ['nama' => 'Budi'],
            [
                'jabatan_id' => $sekdes->id,
                'periode_mulai' => 2020,
            ]
        );

        /* =========================
         * GALERI
         * ========================= */
        $gallery = Gallery::firstOrCreate([
            'judul' => 'Kegiatan Desa',
            'tipe'  => 'foto',
        ]);

        GalleryItem::firstOrCreate([
            'gallery_id' => $gallery->id,
            'file'       => 'default.jpg',
        ]);

        /* =========================
         * DOKUMEN PUBLIK
         * ========================= */
        Document::firstOrCreate([
            'judul' => 'Peraturan Desa',
        ], [
            'file'      => 'perdes.pdf',
            'kategori'  => 'Peraturan',
            'is_public' => true,
        ]);

        /* =========================
         * LAYANAN & PERSYARATAN
         * ========================= */
        $layanan = Layanan::firstOrCreate([
            'nama_layanan' => 'Surat Keterangan Domisili',
        ], [
            'deskripsi' => 'Layanan pembuatan surat domisili',
        ]);

        LayananPersyaratan::firstOrCreate([
            'layanan_id'  => $layanan->id,
            'persyaratan' => 'Fotokopi KTP',
        ]);

        LayananPersyaratan::firstOrCreate([
            'layanan_id'  => $layanan->id,
            'persyaratan' => 'Fotokopi KK',
        ]);

        /* =========================
         * DUSUN & PENDUDUK
         * ========================= */
        $dusun1 = Dusun::firstOrCreate(['nama_dusun' => 'Dusun I']);
        $dusun2 = Dusun::firstOrCreate(['nama_dusun' => 'Dusun II']);

        Penduduk::firstOrCreate(
            ['nik' => '760000000001'],
            [
                'nama' => 'Sulaiman',
                'dusun_id' => $dusun1->id,
                'jk' => 'L',
                'tanggal_lahir' => '1990-01-01',
                'pendidikan' => 'SMA',
                'pekerjaan' => 'Petani',
            ]
        );

        /* =========================
         * SETTINGS
         * ========================= */
        Setting::firstOrCreate(['key' => 'site_name'], [
            'value' => 'Portal Sistem Informasi Desa',
        ]);

        Setting::firstOrCreate(['key' => 'theme'], [
            'value' => 'default',
        ]);
    }
}
