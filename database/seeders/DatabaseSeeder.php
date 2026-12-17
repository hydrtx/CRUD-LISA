<?php

namespace Database\Seeders;

use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Sertifikasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin HRD', 'email' => 'admin@galangan.test',
            'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Manajer Produksi', 'email' => 'manajer@galangan.test',
            'password' => Hash::make('password'), 'role' => 'manajer']);

        foreach ([
            ['HUL', 'Produksi Hull Construction', 'Workshop A'],
            ['OUT', 'Outfitting', 'Workshop B'],
            ['DOK', 'Docking & Repair', 'Graving Dock 1'],
            ['QC',  'Quality Control', 'Gedung QC'],
            ['HRD', 'Sumber Daya Manusia', 'Gedung Kantor'],
            ['KEU', 'Keuangan', 'Gedung Kantor'],
            ['RND', 'Riset & Desain', 'Gedung Engineering'], // sengaja tanpa karyawan (demo LEFT JOIN)
        ] as [$kode, $nama, $lokasi]) {
            Departemen::create(compact('kode', 'nama', 'lokasi'));
        }

        foreach ([
            ['Manajer', 15000000, 5000000],
            ['Supervisor', 9000000, 2500000],
            ['Welder', 6000000, 1500000],
            ['Fitter', 5500000, 1200000],
            ['Inspektor QC', 7000000, 1500000],
            ['Staf Administrasi', 5000000, 800000],
        ] as [$nama, $gaji, $tunj]) {
            Jabatan::create(['nama' => $nama, 'gaji_pokok' => $gaji, 'tunjangan' => $tunj]);
        }

        foreach ([
            ['WLD-3G', 'Juru Las SMAW 3G', 'BKI'],
            ['WLD-6G', 'Juru Las Pipa 6G', 'BKI'],
            ['K3-UMUM', 'Ahli K3 Umum', 'Kemnaker RI'],
            ['BST', 'Basic Safety Training', 'Kemenhub'],
            ['RIG', 'Rigger', 'Kemnaker RI'],
            ['NDT-UT', 'NDT Ultrasonic Level II', 'BNSP'], // sengaja belum dimiliki siapa pun
        ] as [$kode, $nama, $penerbit]) {
            Sertifikasi::create(compact('kode', 'nama', 'penerbit'));
        }

        $departemen  = Departemen::where('kode', '!=', 'RND')->get();
        $jabatan     = Jabatan::all();
        $sertifikasi = Sertifikasi::where('kode', '!=', 'NDT-UT')->get();

        foreach (range(1, 25) as $i) {
            $karyawan = Karyawan::create([
                'nip'           => 'GK' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama'          => fake()->name(),
                'jenis_kelamin' => fake()->randomElement(['L', 'L', 'L', 'P']),
                'tanggal_lahir' => fake()->dateTimeBetween('-55 years', '-20 years'),
                'no_hp'         => '08' . fake()->numerify('##########'),
                'email'         => fake()->unique()->safeEmail(),
                'alamat'        => fake()->address(),
                'tanggal_masuk' => fake()->dateTimeBetween('-12 years', 'now'),
                'status_kerja'  => fake()->randomElement(['Tetap', 'Kontrak', 'Harian']),
                'departemen_id' => $departemen->random()->id,
                'jabatan_id'    => $jabatan->random()->id,
            ]);

            // 3 karyawan terakhir sengaja tanpa detail (demo LEFT/RIGHT JOIN)
            if ($i <= 22) {
                $karyawan->detail()->create([
                    'no_ktp'      => fake()->unique()->numerify('35##############'),
                    'npwp'        => fake()->numerify('##.###.###.#-###.###'),
                    'no_bpjs'     => fake()->numerify('#############'),
                    'nama_bank'   => fake()->randomElement(['BRI', 'BNI', 'Mandiri', 'BCA']),
                    'no_rekening' => fake()->numerify('##########'),
                ]);
            }

            foreach ($sertifikasi->random(rand(0, 2)) as $s) {
                $terbit = Carbon::instance(fake()->dateTimeBetween('-3 years', '-1 month'));
                $karyawan->sertifikasi()->attach($s->id, [
                    'no_sertifikat'      => $s->kode . '/' . fake()->numerify('####') . '/' . $terbit->year,
                    'tanggal_terbit'     => $terbit,
                    'tanggal_kadaluarsa' => $terbit->copy()->addYears(2),
                ]);
            }
        }
    }
}