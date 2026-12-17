<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BiroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Memuat data dari file lokal yang di-gitignore (database/seeders/data/biros.json)
     * jika tersedia. Jika tidak, hanya membuat data dummy pada environment local/testing.
     */
    public function run(): void
    {
        $biros = $this->loadBiroData();

        if ($biros === []) {
            return;
        }

        $biroRole = Role::firstOrCreate(['name' => 'biro']);

        foreach ($biros as $biroData) {
            $attributes = [
                'username'  => $biroData['username'],
                'name'      => $biroData['name'],
                'email'     => $biroData['email'],
                'password'  => Hash::make($biroData['password']),
                'kode_biro' => $biroData['kode_biro'],
            ];

            $user = User::where('username', $biroData['username'])
                ->orWhere('email', $biroData['email'])
                ->first();

            if ($user) {
                $user->update($attributes);
            } else {
                $user = User::create($attributes);
            }

            $user->roles()->syncWithoutDetaching([$biroRole->id]);

            $koordinator = $biroData['koordinator'] ?? null;
            if (is_array($koordinator)) {
                $user->koordinatorBiro()->delete();
                $user->koordinatorBiro()->create([
                    'nama'     => $koordinator['nama'],
                    'email'    => $koordinator['email'],
                    'username' => $koordinator['username'],
                    'password' => $koordinator['password'],
                    'telepon'  => $koordinator['telepon'] ?? null,
                ]);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadBiroData(): array
    {
        $localDataPath = database_path('seeders/data/biros.json');

        if (is_file($localDataPath)) {
            $decoded = json_decode(file_get_contents($localDataPath) ?: '[]', true);

            return is_array($decoded) ? $decoded : [];
        }

        if (! app()->environment(['local', 'testing'])) {
            return [];
        }

        return $this->dummyBiros();
    }

    /**
     * Data dummy untuk kebutuhan development/testing lokal (tanpa data production).
     *
     * @return array<int, array<string, mixed>>
     */
    private function dummyBiros(): array
    {
        $samples = [
            ['001', 'Biro Contoh ITB', 'biro_contoh_001', 'Koordinator Contoh 1'],
            ['002', 'Biro Contoh IPB', 'biro_contoh_002', 'Koordinator Contoh 2'],
            ['003', 'Biro Contoh UI', 'biro_contoh_003', 'Koordinator Contoh 3'],
            ['004', 'Biro Contoh ITS', 'biro_contoh_004', 'Koordinator Contoh 4'],
            ['005', 'Biro Contoh UGM', 'biro_contoh_005', 'Koordinator Contoh 5'],
        ];

        return array_map(static function (array $sample): array {
            [$kode, $name, $username, $koordinatorName] = $sample;
            $email = "{$username}@example.com";

            return [
                'kode_biro'   => $kode,
                'name'        => $name,
                'username'    => $username,
                'email'       => $email,
                'password'    => 'password',
                'koordinator' => [
                    'nama'     => $koordinatorName,
                    'email'    => $email,
                    'username' => $username,
                    'password' => 'password',
                    'telepon'  => null,
                ],
            ];
        }, $samples);
    }
}
