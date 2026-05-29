<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Sembrar Oficinas
        $oficinaEquipetrolId = DB::table('oficinas')->insertGetId([
            'nombre' => 'Equipetrol',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $oficinaNorteId = DB::table('oficinas')->insertGetId([
            'nombre' => 'Santa Cruz Central',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 2. Sembrar Usuarios
        // Director
        $directorId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Director Alfa',
            'email' => 'director@alfa.com',
            'password' => Hash::make('password'),
            'telefono' => '+59170000001',
            'rol' => 'Director',
            'activo' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Team Leader
        $teamLiderId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Carlos Líder',
            'email' => 'lider@alfa.com',
            'password' => Hash::make('password'),
            'telefono' => '+59170000002',
            'rol' => 'Team Líder',
            'activo' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Asesor
        $asesorId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Juan Asesor',
            'email' => 'asesor@alfa.com',
            'password' => Hash::make('password'),
            'telefono' => '+59170000003',
            'rol' => 'Asesor',
            'activo' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 3. Sembrar Equipos de Trabajo (Asignar TL a una oficina)
        $equipoId = DB::table('equipos_trabajo')->insertGetId([
            'team_lider_id' => $teamLiderId,
            'oficina_id' => $oficinaEquipetrolId,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 4. Sembrar Asesor Equipo (Vincular Asesor al equipo del TL)
        DB::table('asesor_equipo')->insert([
            'asesor_id' => $asesorId,
            'equipo_id' => $equipoId,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 5. Sembrar Configuración de KPIs
        DB::table('configuracion_kpis')->insert([
            'meta_captaciones_semanal' => 10,
            'porcentaje_umbral_rojo' => 50.00,
            'porcentaje_umbral_amarillo' => 99.00,
            'vigente_desde' => Carbon::now()->startOfWeek()->toDateString(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
