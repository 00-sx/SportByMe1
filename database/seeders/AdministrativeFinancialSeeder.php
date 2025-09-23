<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AdministrativeRecord;
use App\Models\FinancialMovement;
use Carbon\Carbon;

class AdministrativeFinancialSeeder extends Seeder
{
    public function run()
    {
        // Registros administrativos de ejemplo
        AdministrativeRecord::create([
            'name' => 'Juan Pérez',
            'type' => 'personal',
            'description' => 'Entrenador principal de fútbol juvenil',
            'document' => '12345678',
            'phone' => '+1234567890',
            'email' => 'juan.perez@sportbyme.com',
            'address' => 'Calle Principal 123, Ciudad',
            'status' => 'activo',
            'start_date' => Carbon::now()->subMonths(6),
            'amount' => 2500.00,
            'notes' => 'Entrenador con 10 años de experiencia'
        ]);

        AdministrativeRecord::create([
            'name' => 'Deportes Unidos S.A.',
            'type' => 'proveedor',
            'description' => 'Proveedor de equipamiento deportivo',
            'document' => '87654321-9',
            'phone' => '+0987654321',
            'email' => 'ventas@deportesunidos.com',
            'address' => 'Av. Deportiva 456, Ciudad',
            'status' => 'activo',
            'start_date' => Carbon::now()->subYear(),
            'notes' => 'Proveedor principal de uniformes y balones'
        ]);

        AdministrativeRecord::create([
            'name' => 'Contrato Cancha Municipal',
            'type' => 'contrato',
            'description' => 'Alquiler de cancha para entrenamientos',
            'status' => 'activo',
            'start_date' => Carbon::now()->startOfYear(),
            'end_date' => Carbon::now()->endOfYear(),
            'amount' => 15000.00,
            'notes' => 'Contrato anual renovable'
        ]);

        // Movimientos financieros de ejemplo
        FinancialMovement::create([
            'type' => 'ingreso',
            'category' => 'Mensualidades',
            'concept' => 'Pago mensualidades enero 2025',
            'amount' => 5000.00,
            'movement_date' => Carbon::now()->startOfMonth(),
            'reference' => 'MEN-2025-01',
            'description' => 'Cobro de mensualidades de 20 estudiantes',
            'status' => 'completado'
        ]);

        FinancialMovement::create([
            'type' => 'ingreso',
            'category' => 'Inscripciones',
            'concept' => 'Inscripciones nuevos estudiantes',
            'amount' => 1200.00,
            'movement_date' => Carbon::now()->subDays(15),
            'reference' => 'INS-2025-01',
            'description' => 'Inscripción de 6 nuevos estudiantes',
            'status' => 'completado'
        ]);

        FinancialMovement::create([
            'type' => 'egreso',
            'category' => 'Salarios',
            'concept' => 'Pago salario entrenador principal',
            'amount' => 2500.00,
            'movement_date' => Carbon::now()->subDays(5),
            'reference' => 'SAL-2025-01-001',
            'description' => 'Salario mensual Juan Pérez',
            'status' => 'completado'
        ]);

        FinancialMovement::create([
            'type' => 'egreso',
            'category' => 'Equipamiento',
            'concept' => 'Compra de balones y conos',
            'amount' => 450.00,
            'movement_date' => Carbon::now()->subDays(10),
            'reference' => 'EQU-2025-001',
            'description' => '10 balones profesionales y 20 conos de entrenamiento',
            'status' => 'completado'
        ]);

        FinancialMovement::create([
            'type' => 'egreso',
            'category' => 'Mantenimiento',
            'concept' => 'Mantenimiento cancha',
            'amount' => 800.00,
            'movement_date' => Carbon::now()->subDays(3),
            'reference' => 'MAN-2025-001',
            'description' => 'Corte de césped y marcado de líneas',
            'status' => 'pendiente'
        ]);

        FinancialMovement::create([
            'type' => 'ingreso',
            'category' => 'Torneos',
            'concept' => 'Inscripción torneo inter-escuelas',
            'amount' => 300.00,
            'movement_date' => Carbon::now()->subDays(1),
            'reference' => 'TOR-2025-001',
            'description' => 'Pago por participación en torneo',
            'status' => 'completado'
        ]);
    }
}
