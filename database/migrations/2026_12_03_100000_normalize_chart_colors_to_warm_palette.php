<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Bring stored chart colors in line with the warm paper palette.
     */
    public function up(): void
    {
        $emotionColors = [
            '#F59E0B' => '#a8731f',
            '#2D5BFF' => '#6a5a8a',
            '#E11D48' => '#a33f22',
            '#7C5CFF' => '#514374',
            '#0EA5A4' => '#3f6249',
            '#65A30D' => '#7a5312',
            '#DB2777' => '#8f3b24',
            '#2BB673' => '#55745c',
        ];

        foreach (DB::table('emotions')->get(['id', 'color']) as $emotion) {
            $color = $emotionColors[strtoupper((string) $emotion->color)] ?? null;

            if ($color !== null) {
                DB::table('emotions')->where('id', $emotion->id)->update(['color' => $color]);
            }
        }

        $trainerColors = [
            '#F59E0B' => '#a8731f',
            '#FBBF24' => '#d9a75d',
            '#B45309' => '#7a5312',
            '#D97706' => '#a8731f',
            '#2D5BFF' => '#a33f22',
            '#7C5CFF' => '#6a5a8a',
            '#FF6B4A' => '#c05a3a',
            '#2BB673' => '#55745c',
            '#0EA5A4' => '#3f6249',
            '#E11D48' => '#a83a3a',
            '#DB2777' => '#8f3b24',
            '#65A30D' => '#7a5312',
        ];

        foreach (DB::table('trainers')->get(['id', 'config']) as $trainer) {
            $config = (string) $trainer->config;
            $updated = str_ireplace(array_keys($trainerColors), array_values($trainerColors), $config);

            if ($updated !== $config) {
                DB::table('trainers')->where('id', $trainer->id)->update(['config' => $updated]);
            }
        }
    }

    public function down(): void
    {
        // The palette normalization is intentionally not reversed.
    }
};
