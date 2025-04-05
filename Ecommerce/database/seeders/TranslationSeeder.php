<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('translations')->insert([
            ['arabic' => 'مرحبا', 'english' => 'Hello'],
            ['arabic' => 'كيف حالك؟', 'english' => 'How are you?'],
            ['arabic' => 'شكراً', 'english' => 'Thank you'],
            ['arabic' => 'مع السلامة', 'english' => 'Goodbye'],
            ['arabic' => 'نعم', 'english' => 'Yes'],
            ['arabic' => 'لا', 'english' => 'No'],
        ]);
    }
}
