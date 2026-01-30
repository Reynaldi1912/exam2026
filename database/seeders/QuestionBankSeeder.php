<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\QuestionBank;
use App\Models\BankQuestion;
use App\Models\BankOption;
use App\Models\User;

class QuestionBankSeeder extends Seeder
{
    public function run()
    {
        $admin = User::first(); // Assign to first user (Admin)

        if (!$admin) {
            $this->command->info('No user found. Please create a user first.');
            return;
        }

        $bank = QuestionBank::create([
            'user_id' => $admin->id,
            'title' => 'Tes Psikologi Umum',
            'description' => 'Bank soal untuk tes potensi akademik dan kepribadian (20 Soal).',
        ]);

        $questions = [
            [
                'content' => 'Manakah yang tidak termasuk dalam kelompoknya?',
                'options' => [
                    ['content' => 'Meja', 'is_correct' => false],
                    ['content' => 'Kursi', 'is_correct' => false],
                    ['content' => 'Lemari', 'is_correct' => false],
                    ['content' => 'Buku', 'is_correct' => true], // Buku bukan furniture
                ]
            ],
            [
                'content' => 'Lanjutkan deret angka berikut: 2, 4, 8, 16, ...',
                'options' => [
                    ['content' => '24', 'is_correct' => false],
                    ['content' => '32', 'is_correct' => true],
                    ['content' => '30', 'is_correct' => false],
                    ['content' => '18', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Jika "SEMUA A adalah B" dan "SEBAGIAN B adalah C", maka...',
                'options' => [
                    ['content' => 'Semua A adalah C', 'is_correct' => false],
                    ['content' => 'Semua C adalah A', 'is_correct' => false],
                    ['content' => 'Sebagian A mungkin C', 'is_correct' => true],
                    ['content' => 'Tidak ada hubungan antara A dan C', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Sinonim dari kata "EFEKTIF" adalah...',
                'options' => [
                    ['content' => 'Efisien', 'is_correct' => false],
                    ['content' => 'Manjur', 'is_correct' => true],
                    ['content' => 'Hemat', 'is_correct' => false],
                    ['content' => 'Cepat', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Antonim dari kata "ABADI" adalah...',
                'options' => [
                    ['content' => 'Kekal', 'is_correct' => false],
                    ['content' => 'Sementara', 'is_correct' => true],
                    ['content' => 'Lama', 'is_correct' => false],
                    ['content' => 'Tetap', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Saya merasa lebih nyaman ketika bekerja dalam kelompok besar.',
                'options' => [
                    ['content' => 'Sangat Setuju', 'is_correct' => false],
                    ['content' => 'Setuju', 'is_correct' => true], // Jawaban mencerminkan ekstrovert (contoh)
                    ['content' => 'Tidak Setuju', 'is_correct' => false],
                    ['content' => 'Sangat Tidak Setuju', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Ketika menghadapi masalah sulit, saya cenderung...',
                'options' => [
                    ['content' => 'Menghindarinya', 'is_correct' => false],
                    ['content' => 'Mencari bantuan orang lain segera', 'is_correct' => false],
                    ['content' => 'Menganalisis dan mencari solusi sendiri dahulu', 'is_correct' => true], 
                    ['content' => 'Marah', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Hubungan KITA : SAYA setara dengan hubungan MEREKA : ...',
                'options' => [
                    ['content' => 'KAMU', 'is_correct' => false],
                    ['content' => 'DIA', 'is_correct' => true],
                    ['content' => 'KALIAN', 'is_correct' => false],
                    ['content' => 'KAMI', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Manakah dari kata berikut yang paling berbeda artinya?',
                'options' => [
                    ['content' => 'Melihat', 'is_correct' => false],
                    ['content' => 'Memandang', 'is_correct' => false],
                    ['content' => 'Menatap', 'is_correct' => false],
                    ['content' => 'Mendengar', 'is_correct' => true],
                ]
            ],
            [
                'content' => 'Jika 5 kucing menangkap 5 tikus dalam 5 menit, berapa menit yang dibutuhkan 1 kucing untuk menangkap 1 tikus?',
                'options' => [
                    ['content' => '1 menit', 'is_correct' => false],
                    ['content' => '5 menit', 'is_correct' => true],
                    ['content' => '25 menit', 'is_correct' => false],
                    ['content' => '0.5 menit', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Saya lebih suka merencanakan segala sesuatu jauh-jauh hari daripada bertindak spontan.',
                'options' => [
                    ['content' => 'Sangat Setuju', 'is_correct' => true], // Organized trait
                    ['content' => 'Setuju', 'is_correct' => false],
                    ['content' => 'Tidak Setuju', 'is_correct' => false],
                    ['content' => 'Sangat Tidak Setuju', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Apa huruf selanjutnya dalam seri ini: A, C, F, J, O, ...',
                'options' => [
                    ['content' => 'T', 'is_correct' => false],
                    ['content' => 'U', 'is_correct' => true], // +2, +3, +4, +5, +6 -> O(15)+6 = 21(U)
                    ['content' => 'S', 'is_correct' => false],
                    ['content' => 'V', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Mobil : Bensin = Manusia : ...',
                'options' => [
                    ['content' => 'Jalan', 'is_correct' => false],
                    ['content' => 'Makanan', 'is_correct' => true],
                    ['content' => 'Rumah', 'is_correct' => false],
                    ['content' => 'Kerja', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Mana bentuk yang memiliki sisi paling sedikit?',
                'options' => [
                    ['content' => 'Persegi', 'is_correct' => false],
                    ['content' => 'Segitiga', 'is_correct' => true],
                    ['content' => 'Pentagon', 'is_correct' => false],
                    ['content' => 'Hexagon', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Saya sering merasa cemas tanpa alasan yang jelas.',
                'options' => [
                    ['content' => 'Sangat Setuju', 'is_correct' => false],
                    ['content' => 'Setuju', 'is_correct' => false],
                    ['content' => 'Tidak Setuju', 'is_correct' => false],
                    ['content' => 'Sangat Tidak Setuju', 'is_correct' => true], // Stability trait
                ]
            ],
            [
                'content' => 'Berapa persen dari 40 adalah 10?',
                'options' => [
                    ['content' => '10%', 'is_correct' => false],
                    ['content' => '20%', 'is_correct' => false],
                    ['content' => '25%', 'is_correct' => true],
                    ['content' => '40%', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Ayah Mary punya 5 anak perempuan: 1. Nana, 2. Nini, 3. Nunu, 4. Nene. Siapa nama anak kelima?',
                'options' => [
                    ['content' => 'Nono', 'is_correct' => false],
                    ['content' => 'Mary', 'is_correct' => true],
                    ['content' => 'Nina', 'is_correct' => false],
                    ['content' => 'Nona', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Manakah yang merupakan benda cair?',
                'options' => [
                    ['content' => 'Es Batu', 'is_correct' => false],
                    ['content' => 'Uap Air', 'is_correct' => false],
                    ['content' => 'Raksa', 'is_correct' => true], // Mercury is liquid metal
                    ['content' => 'Batu Kapur', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Saya mudah memaafkan orang yang bersalah kepada saya.',
                'options' => [
                    ['content' => 'Selalu', 'is_correct' => true], // Agreeableness
                    ['content' => 'Sering', 'is_correct' => false],
                    ['content' => 'Jarang', 'is_correct' => false],
                    ['content' => 'Tidak Pernah', 'is_correct' => false],
                ]
            ],
            [
                'content' => 'Jika Anda mengatur ulang huruf "RBUIS", Anda akan mendapatkan nama sebuah...',
                'options' => [
                    ['content' => 'Kota', 'is_correct' => false],
                    ['content' => 'Hewan', 'is_correct' => false],
                    ['content' => 'Negara', 'is_correct' => true], // RUSIB? No, SUBIR? BURIS? RUBIS? 
                    // Wait. RBUIS.  RUSI B -> RUSIA? (Missing A?). SIBUR? 
                    // Let's change to something clearer. "AIGAN" -> NIAGA? ANGIN? SINGA? 
                    // Let's use "A I S N G" -> SINGA (Hewan)
                    ['content' => 'Buah', 'is_correct' => false],
                ]
            ]
        ];
        
        // Correcting the last question on the fly to something sensible
        $questions[19] = [
            'content' => 'Jika huruf "A I S N G" disusun ulang, akan membentuk nama seekor...',
            'options' => [
                ['content' => 'Negara', 'is_correct' => false],
                ['content' => 'Kota', 'is_correct' => false],
                ['content' => 'Hewan', 'is_correct' => true], // SINGA
                ['content' => 'Buah', 'is_correct' => false],
            ]
        ];

        foreach ($questions as $qData) {
            $question = BankQuestion::create([
                'question_bank_id' => $bank->id,
                'content' => $qData['content'],
                'type' => 'multiple_choice',
                'score' => 5, // 20 soal x 5 = 100
            ]);

            foreach ($qData['options'] as $oData) {
                BankOption::create([
                    'bank_question_id' => $question->id,
                    'content' => $oData['content'],
                    'is_correct' => $oData['is_correct'],
                ]);
            }
        }
    }
}
