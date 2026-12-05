<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $baseDate = Carbon::create(2026, 12, 1, 12, 0, 0);

        $seeds = DB::table('recursos_products')
            ->whereBetween('sort_order', [1, 33])
            ->where(function ($q) {
                $q->whereNull('created_by_name')
                    ->orWhere('created_by_name', 'Catálogo Inicial');
            })
            ->get(['id', 'sort_order']);

        foreach ($seeds as $seed) {
            $ts = $baseDate->copy()->subMinutes((int) $seed->sort_order);
            DB::table('recursos_products')
                ->where('id', $seed->id)
                ->update([
                    'created_at' => $ts,
                    'created_by_name' => 'Catálogo Inicial',
                ]);
        }
    }

    public function down(): void
    {
        // Sin reversión destructiva de timestamps
    }
};
