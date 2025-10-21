<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            [
                'user_id' => 7,
                'title' => 'Desain Sampul Buku “Panduan Menulis Kreatif”',
                'description' => 'Buat konsep desain cover sesuai brief dari tim marketing dan penulis.',
                'status' => 'to-do',
            ],
            [
                'user_id' => 7,
                'title' => 'Layout Isi Buku “Sejarah Nusantara”',
                'description' => 'Atur layout halaman dan gambar agar siap untuk cetak.',
                'status' => 'done',
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
