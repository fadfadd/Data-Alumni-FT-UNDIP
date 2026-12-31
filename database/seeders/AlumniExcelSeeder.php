<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class AlumniExcelSeeder extends Seeder
{
    public function run(): void
    {
        $folderPath = storage_path('app/import_alumni');

        if (!File::exists($folderPath)) {
            $this->command->warn("Folder tidak ditemukan: {$folderPath}");
            return;
        }

        // Kosongkan hasil impor sebelumnya agar tidak dobel saat dijalankan ulang

        $files = File::files($folderPath);
        $nimCounter = [];

        foreach ($files as $file) {
            if (strtolower($file->getExtension()) !== 'xlsx') {
                continue;
            }

            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getSheetByName('Master')
                ?? $spreadsheet->getSheetByName('Sheet1')
                ?? $spreadsheet->getActiveSheet();

            $rows = $sheet->toArray(null, true, true, true);
            if (count($rows) <= 1) {
                continue;
            }

            $headerRow = array_shift($rows);
            $headers = [];
            foreach ($headerRow as $col => $val) {
                $cleanKey = strtolower(trim((string) $val));
                $cleanKey = preg_replace('/[^a-z0-9]+/', '_', $cleanKey);
                $headers[$col] = trim($cleanKey, '_');
            }

            $prodi = $this->guessProdiFromFilename($file->getFilename());
            $batch = [];

            foreach ($rows as $idx => $row) {
                $mapped = [];
                foreach ($headers as $col => $key) {
                    if ($key !== '') {
                        $val = isset($row[$col]) ? trim((string) $row[$col]) : '';
                        $mapped[$key] = $val !== '' ? $val : null;
                    }
                }

                $nama = $mapped['nama'] ?? $mapped['nama_proper'] ?? $mapped['nama_alumni'] ?? $mapped['nama_lengkap'] ?? null;
                $nimRaw = $mapped['nim'] ?? null;

                // Lewati baris kosong atau baris header berulang
                if ((!$nama && !$nimRaw) || ($nama && strtolower($nama) === 'nama')) {
                    continue;
                }

                $namaFinal = $nama ?: 'Tanpa Nama';
                $nimClean = $nimRaw ? preg_replace('/\s+/', '', (string) $nimRaw) : null;

                if (!$nimClean) {
                    $nim = 'IMP-' . substr(md5($file->getFilename() . '-' . $idx . '-' . $namaFinal), 0, 12);
                } elseif (!isset($nimCounter[$nimClean])) {
                    $nimCounter[$nimClean] = 1;
                    $nim = $nimClean;
                } else {
                    $nimCounter[$nimClean]++;
                    $nim = $nimClean . '-DUP' . $nimCounter[$nimClean];
                }

                $nim = mb_substr($nim, 0, 30);

                // Lewati NIM yang sudah terdaftar agar data lama tidak tertimpa.
                if (DB::table('alumni')->where('nim', $nim)->exists()) {
                    $this->command->warn("NIM {$nim} sudah terdaftar. Baris dilewati.");
                    continue;
                }

                $tglLulus = $this->parseDate($mapped['tanggal_lulus'] ?? $mapped['tgl_lulus'] ?? null);
                $tglLahir = $this->parseDate($mapped['tanggal_lahir'] ?? $mapped['tgl_lahir'] ?? null);

                // Validasi rentang tahun lulus 1965-2007
                $tahunLulus = null;
                if ($tglLulus) {
                    $yr = (int) substr($tglLulus, 0, 4);
                    if ($yr >= 1965 && $yr <= 2007) {
                        $tahunLulus = $yr;
                    } else {
                        $tglLulus = null;
                    }
                } elseif (!empty($mapped['tahun_lulus']) && preg_match('/\b(19|20)\d{2}\b/', (string) $mapped['tahun_lulus'], $m)) {
                    $yr = (int) $m[0];
                    if ($yr >= 1965 && $yr <= 2007) {
                        $tahunLulus = $yr;
                    }
                }

                // Tandai wisuda 2007 yang bertanggal lulus akhir 2006 agar masuk hitungan lulusan 2007
                $periodeWisuda = (string) ($mapped['periode_wisuda'] ?? '');
                $tglWisuda = $this->parseDate($mapped['tanggal_wisuda'] ?? null);
                $isWisuda2007 = str_contains($periodeWisuda, '2007') || ($tglWisuda && str_starts_with($tglWisuda, '2007'));
                if ($isWisuda2007 && $tahunLulus === 2006) {
                    $tahunLulus = 2007;
                }

                $alamat = $mapped['alamat'] ?? null;
                $pulau = !empty($mapped['pulau'])
                    ? mb_substr((string) $mapped['pulau'], 0, 255)
                    : $this->detectPulau($alamat);

                $batch[] = [
                    'nama' => mb_substr($namaFinal, 0, 255),
                    'nim' => mb_substr($nim, 0, 30),
                    'program_studi' => $prodi,
                    'tanggal_lulus' => $tglLulus,
                    'tahun_lulus' => $tahunLulus,
                    'jenis_kelamin' => isset($mapped['jenis_kelamin']) ? mb_substr((string) $mapped['jenis_kelamin'], 0, 20) : null,
                    'tempat_lahir' => isset($mapped['tempat_lahir']) ? mb_substr((string) $mapped['tempat_lahir'], 0, 255) : null,
                    'tanggal_lahir' => $tglLahir,
                    'alamat' => $alamat,
                    'kota' => isset($mapped['kota']) ? mb_substr((string) $mapped['kota'], 0, 255) : null,
                    'pulau' => $pulau,
                    'no_telepon' => isset($mapped['no_telepon']) ? mb_substr((string) $mapped['no_telepon'], 0, 20) : (isset($mapped['no_telp']) ? mb_substr((string) $mapped['no_telp'], 0, 20) : null),
                    'email' => $mapped['email'] ?? null,
                    'angkatan' => null,
                    'tahun_masuk' => null,
                    'judul_ta' => $mapped['judul_ta'] ?? $mapped['judul_skripsi'] ?? null,
                    'diinput_oleh' => 'Admin Fakultas',
                    'metode_input' => 'Impor',
                    'is_verified' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($batch)) {
                foreach (array_chunk($batch, 500) as $chunk) {
                    DB::table('alumni')->insert($chunk);
                }
            }
        }
    }

    private function parseDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value) && (float) $value > 20000 && (float) $value < 60000) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }

        try {
            $dt = Carbon::parse((string) $value);
            $year = (int) $dt->format('Y');
            if ($year < 1900 || $year > 2100) {
                return null;
            }
            return $dt->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function detectPulau(?string $alamat): string
    {
        if (!$alamat || trim($alamat) === '') {
            return 'Tidak Diketahui';
        }
        $a = strtolower($alamat);

        if (preg_match('/sumatera|sumsel|sumbar|sumut|medan|palembang|lampung|padang|pekanbaru|riau|batam|kepri|jambi|bengkulu|aceh|bangka|belitung|pangkal\s*pinang/', $a)) {
            return 'Sumatera';
        }
        if (preg_match('/kalimantan|kaltim|kalsel|kalbar|kalteng|kaltara|balikpapan|samarinda|banjarmasin|pontianak|palangkaraya|tarakan/', $a)) {
            return 'Kalimantan';
        }
        if (preg_match('/sulawesi|sulsel|sulut|sulteng|sultra|gorontalo|makassar|manado|palu|kendari/', $a)) {
            return 'Sulawesi';
        }
        if (preg_match('/papua|jayapura|sorong|manokwari|merauke|timika/', $a)) {
            return 'Papua';
        }
        if (preg_match('/bali|denpasar|ntb|ntt|lombok|mataram|kupang|maluku|ambon|ternate/', $a)) {
            return 'Lainnya';
        }

        return 'Jawa';
    }

    private function guessProdiFromFilename(string $filename): string
    {
        $lower = strtolower($filename);
        if (str_contains($lower, 'arsitektur')) return 'Teknik Arsitektur';
        if (str_contains($lower, 'elektro')) return 'Teknik Elektro';
        if (str_contains($lower, 'industri')) return 'Teknik Industri';
        if (str_contains($lower, 'kimia')) return 'Teknik Kimia';
        if (str_contains($lower, 'lingkungan')) return 'Teknik Lingkungan';
        if (str_contains($lower, 'mesin')) return 'Teknik Mesin';
        if (str_contains($lower, 'sipil')) return 'Teknik Sipil';
        if (str_contains($lower, 'planologi')) return 'Teknik Planologi';

        return pathinfo($filename, PATHINFO_FILENAME);
    }
}