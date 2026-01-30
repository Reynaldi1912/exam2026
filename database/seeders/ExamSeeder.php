<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Option;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exam = Exam::create([
            'title' => 'Ujian Akhir Semester',
            'description' => 'Teknologi Web Modern • Kls 12 RPL',
            'duration_minutes' => 90,
            'is_active' => true,
        ]);

        // 1. Multiple Choice
        $q1 = Question::create([
            'exam_id' => $exam->id,
            'type' => 'multiple_choice',
            'content' => 'Framework CSS manakah yang menggunakan pendekatan utility-first dan memungkinkan pembuatan desain kustom tanpa menulis CSS tradisional?',
            'score' => 10,
        ]);
        Option::create(['question_id' => $q1->id, 'content' => 'Bootstrap', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'content' => 'Tailwind CSS', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'content' => 'Bulma', 'is_correct' => false]);

        // 2. Complex Multiple Choice
        $q2 = Question::create([
            'exam_id' => $exam->id,
            'type' => 'complex_multiple_choice',
            'content' => 'Elemen manakah yang termasuk Semantic HTML? (Pilih lebih dari satu)',
            'score' => 10,
        ]);
        Option::create(['question_id' => $q2->id, 'content' => '<article>', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'content' => '<div>', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'content' => '<footer>', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'content' => '<span>', 'is_correct' => false]);

        // 3. True / False
        $q3 = Question::create([
            'exam_id' => $exam->id,
            'type' => 'true_false',
            'content' => '"JavaScript hanya dapat berjalan di sisi klien (browser) dan tidak mungkin berjalan di sisi server."',
            'score' => 10,
        ]);
        Option::create(['question_id' => $q3->id, 'content' => 'Benar', 'is_correct' => false]);
        Option::create(['question_id' => $q3->id, 'content' => 'Salah', 'is_correct' => true]);

        // 4. Essay
        Question::create([
            'exam_id' => $exam->id,
            'type' => 'essay',
            'content' => 'Jelaskan secara rinci perbedaan antara metode HTTP GET dan POST serta kapan sebaiknya masing-masing digunakan!',
            'score' => 20,
        ]);

        // 5. Short Essay
        Question::create([
            'exam_id' => $exam->id,
            'type' => 'essay',
            'content' => 'Apa kepanjangan dari istilah API dalam pengembangan perangkat lunak?',
            'score' => 10,
        ]);
    }
}
