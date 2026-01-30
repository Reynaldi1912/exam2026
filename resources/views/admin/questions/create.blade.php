@extends('layouts.app')

@section('title', 'Tambah Soal Baru')

@section('content')
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.exams.questions.index', $exam->id) }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Tambah Soal</h2>
            <p class="text-slate-500">{{ $exam->title }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8 w-full">
        <form action="{{ route('admin.exams.questions.store', $exam->id) }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left: Question Details (Wider) -->
                <div class="lg:col-span-3 space-y-6">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-sm font-bold text-slate-700">Konten Soal</label>
                            
                            <!-- Type Selector Moved Here -->
                            <div class="flex items-center gap-2">
                                <label class="text-xs font-bold text-slate-500">Tipe:</label>
                                <select name="type" id="typeSelect" class="bg-slate-50 border border-slate-200 rounded-lg text-sm px-3 py-1 focus:border-blue-500 outline-none font-medium">
                                    <option value="multiple_choice">Pilihan Ganda</option>
                                    <option value="complex_multiple_choice">Pilihan Ganda Kompleks</option>
                                    <option value="matching">Menjodohkan</option>
                                    <option value="short_essay">Uraian Pendek</option>
                                    <option value="essay">Uraian Panjang</option>
                                    <option value="true_false">Benar / Salah</option>
                                </select>
                            </div>
                        </div>
                        <textarea name="content" id="editor-content">{{ old('content') }}</textarea>
                    </div>

                    <div id="optionsContainer" class="space-y-6">
                        <!-- Options will be injected here via JS based on type -->
                    </div>
                    
                    <div class="pt-6 border-t border-slate-100">
                        <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-save"></i> Simpan Soal
                        </button>
                    </div>
                </div>

                <!-- Right: Instructions/Info (Narrower) -->
                <div class="space-y-6">
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
                        <h4 class="font-bold text-blue-800 mb-2"><i class="fa-solid fa-info-circle mr-1"></i> Informasi</h4>
                        <p class="text-sm text-blue-600 mb-3">
                            Bobot nilai soal ini akan mengikuti pengaturan default dari ujian ini.
                        </p>
                        <div class="text-xs text-blue-500 space-y-1">
                            <p>• P. Ganda: <strong>{{ $exam->grading_weights['multiple_choice'] ?? 5 }}</strong> poin</p>
                            <p>• PG Kompleks: <strong>{{ $exam->grading_weights['complex_multiple_choice'] ?? 5 }}</strong> poin</p>
                            <p>• Menjodohkan: <strong>{{ $exam->grading_weights['matching'] ?? 5 }}</strong> poin</p>
                            <p>• Uraian Pendek: <strong>{{ $exam->grading_weights['short_essay'] ?? 5 }}</strong> poin</p>
                            <p>• Uraian Panjang: <strong>{{ $exam->grading_weights['essay'] ?? 10 }}</strong> poin</p>
                            <p>• Benar/Salah: <strong>{{ $exam->grading_weights['true_false'] ?? 1 }}</strong> poin</p>
                        </div>
                    </div>
                    
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-5">
                       <h4 class="font-bold text-slate-700 mb-2">Tips</h4>
                       <ul class="text-xs text-slate-500 space-y-2 list-disc pl-4">
                           <li>Gunakan gambar yang jelas.</li>
                           <li>Untuk rumus matematika, bisa gunakan screenshot/gambar.</li>
                           <li>Jangan lupa kunci jawaban.</li>
                       </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Dynamic Option Row Templates (Hidden, used by JS) -->
    <template id="tpl-multiple_choice-row">
        <div class="flex items-start gap-3 option-row" data-index="{INDEX}">
            <div class="pt-4">
                <input type="radio" name="correct_option" value="{INDEX}" class="w-5 h-5 text-blue-600 cursor-pointer">
            </div>
            <div class="flex-1 space-y-2">
                <div class="flex justify-between">
                    <span class="text-xs font-bold text-slate-400 option-label">Opsi {LABEL}</span>
                    <button type="button" onclick="removeOption(this)" class="text-red-500 hover:text-red-700 text-xs"><i class="fa-solid fa-trash"></i></button>
                </div>
                <textarea name="options[{INDEX}]" class="option-editor" placeholder="Tulis jawaban..."></textarea>
            </div>
        </div>
    </template>

    <template id="tpl-complex_multiple_choice-row">
        <div class="flex items-start gap-3 option-row" data-index="{INDEX}">
            <div class="pt-4">
                <input type="checkbox" name="correct_options[]" value="{INDEX}" class="w-5 h-5 text-blue-600 rounded cursor-pointer">
            </div>
            <div class="flex-1 space-y-2">
                 <div class="flex justify-between">
                    <span class="text-xs font-bold text-slate-400 option-label">Opsi {LABEL}</span>
                    <button type="button" onclick="removeOption(this)" class="text-red-500 hover:text-red-700 text-xs"><i class="fa-solid fa-trash"></i></button>
                </div>
                <textarea name="options[{INDEX}]" class="option-editor" placeholder="Tulis jawaban..."></textarea>
            </div>
        </div>
    </template>

    <template id="tpl-matching-row">
        <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100 option-row relative" data-index="{INDEX}">
            <button type="button" onclick="removeOption(this)" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-xs"><i class="fa-solid fa-trash"></i></button>
            <div class="flex-1 space-y-2">
                <span class="text-xs font-bold text-slate-400">Sisi Kiri (Pernyataan)</span>
                <textarea name="options[{INDEX}][left]" class="option-editor" placeholder="Pertanyaan..."></textarea>
            </div>
            <div class="flex items-center justify-center pt-8 text-slate-300">
                <i class="fa-solid fa-arrow-right-long text-xl"></i>
            </div>
            <div class="flex-1 space-y-2">
                <span class="text-xs font-bold text-slate-400">Sisi Kanan (Pasangan)</span>
                <textarea name="options[{INDEX}][right]" class="option-editor" placeholder="Pasangan..."></textarea>
            </div>
        </div>
    </template>

    <div id="dynamic-buttons-container" class="hidden mt-4">
        <button type="button" onclick="addOptionRow()" class="px-4 py-2 bg-blue-50 text-blue-600 font-bold rounded-lg border border-blue-100 hover:bg-blue-100 transition text-sm">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Opsi
        </button>
    </div>

    <!-- Static Wrappers for renderOptions to clear/fill -->
    <template id="tpl-multiple_choice">
        <label class="block text-sm font-bold text-slate-700 mb-2">Opsi Jawaban</label>
        <div id="dynamic-options-list" class="space-y-6"></div>
    </template>

    <template id="tpl-complex_multiple_choice">
        <label class="block text-sm font-bold text-slate-700 mb-2">Opsi Jawaban (Centang yang benar)</label>
        <div id="dynamic-options-list" class="space-y-6"></div>
    </template>

    <template id="tpl-matching">
         <label class="block text-sm font-bold text-slate-700 mb-2">Pasangan Jawaban (Kiri - Kanan)</label>
         <p class="text-xs text-slate-500 mb-4">Siswa akan mencocokkan pernyataan di kiri dengan jawaban di kanan.</p>
         <div id="dynamic-options-list" class="space-y-4"></div>
    </template>

    <template id="tpl-short_essay">
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-800 flex items-start gap-2">
            <i class="fa-solid fa-pen-nib mt-1"></i>
            <div>
                <p class="font-bold">Informasi Soal Uraian Pendek</p>
                <p>Soal ini akan dinilai secara manual oleh guru (sama seperti Uraian Panjang, namun jawaban diharapkan lebih singkat).</p>
            </div>
        </div>
    </template>

    <template id="tpl-essay">
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-800 flex items-start gap-2">
            <i class="fa-solid fa-pen-nib mt-1"></i>
            <div>
                <p class="font-bold">Informasi Soal Uraian Panjang</p>
                <p>Soal ini membutuhkan jawaban detail dan akan dinilai secara manual oleh guru.</p>
            </div>
        </div>
    </template>
    
    <template id="tpl-true_false">
        <label class="block text-sm font-bold text-slate-700 mb-2">Kunci Jawaban</label>
        <div class="grid grid-cols-2 gap-4">
            <label class="cursor-pointer">
                <input type="radio" name="is_true" value="1" class="peer sr-only">
                <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-blue-500 peer-checked:bg-blue-50 text-center font-bold text-slate-600 peer-checked:text-blue-600 hover:bg-slate-50 transition">
                    BENAR
                </div>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="is_true" value="0" class="peer sr-only">
                <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-red-500 peer-checked:bg-red-50 text-center font-bold text-slate-600 peer-checked:text-red-600 hover:bg-slate-50 transition">
                    SALAH
                </div>
            </label>
        </div>
    </template>

    <!-- CKEditor CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable { min-height: 150px; }
        .ck-editor__editable_inline { padding: 0 15px; }
    </style>

    <script>
        // Custom Upload Adapter for Base64
        class MyUploadAdapter {
            constructor(loader) { this.loader = loader; }
            upload() {
                return this.loader.file.then(file => new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = () => resolve({ default: reader.result });
                    reader.onerror = error => reject(error);
                }));
            }
            abort() {}
        }
        function MyCustomUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader);
            };
        }

        const typeSelect = document.getElementById('typeSelect');
        const container = document.getElementById('optionsContainer');
        const buttonsContainer = document.getElementById('dynamic-buttons-container');
        let editors = []; // Store active editors to destroy them later
        let optionCount = 0;

        // Init Main Editor (Question Content)
        ClassicEditor
            .create(document.querySelector('#editor-content'), {
                extraPlugins: [MyCustomUploadAdapterPlugin],
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'imageUpload', 'insertTable', '|', 'undo', 'redo']
            })
            .catch(error => console.error(error));

        async function renderOptions() {
            const type = typeSelect.value;
            
            // Destroy existing option editors
            for (let editor of editors) {
                await editor.destroy();
            }
            editors = []; // Reset list
            optionCount = 0;

            container.innerHTML = ''; // Clear DOM
            
            // Check for row template to decide if dynamic
            const rowTpl = document.getElementById(`tpl-${type}-row`);
            const baseTpl = document.getElementById(`tpl-${type}`);

            if (baseTpl) {
                container.appendChild(baseTpl.content.cloneNode(true));
                
                if (rowTpl) {
                    // It's a dynamic type (MC, Matching)
                    // Add initial 4 rows
                    const listContainer = document.getElementById('dynamic-options-list');
                    container.appendChild(buttonsContainer); // Move button here
                    buttonsContainer.classList.remove('hidden');

                    for(let i=0; i<2; i++) { // Start with 2 options
                        addOptionRow(type, listContainer); 
                    }
                } else {
                    buttonsContainer.classList.add('hidden');
                    // Static type (True/False, Essay)
                    // Init editors if any exist
                   initEditorsInNode(container); 
                }
            } else {
                buttonsContainer.classList.add('hidden');
            }
        }

        function addOptionRow(forcedType = null, forcedContainer = null) {
            const type = forcedType || typeSelect.value;
            const listContainer = forcedContainer || document.getElementById('dynamic-options-list');
            const tpl = document.getElementById(`tpl-${type}-row`);
            
            if(!tpl || !listContainer) return;

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = tpl.innerHTML
                .replace(/{INDEX}/g, optionCount)
                .replace(/{LABEL}/g, String.fromCharCode(65 + optionCount));
            
            const newRow = tempDiv.firstElementChild;
            listContainer.appendChild(newRow);

            // Init Editors in this new row
            initEditorsInNode(newRow);
            
            optionCount++;
            updateLabels();
        }

        function removeOption(btn) {
            const rows = document.querySelectorAll('.option-row');
            if(rows.length <= 2) {
                alert('Minimal 2 opsi jawaban harus tersedia!');
                return;
            }

            const row = btn.closest('.option-row');
            // Destroy editors in this row before removing
            row.querySelectorAll('.option-editor').forEach(textarea => {
                 // cleanup if possible
            });
            
            row.remove();
            updateLabels();
        }

        function updateLabels() {
            const rows = document.querySelectorAll('.option-row');
            rows.forEach((row, index) => {
                const label = row.querySelector('.option-label');
                if(label) label.textContent = 'Opsi ' + String.fromCharCode(65 + index);
                
                // Update Radio Value to match index order if needed for consistency
                const radio = row.querySelector('input[type="radio"]');
                if(radio) radio.value = index;
                
                const checkbox = row.querySelector('input[type="checkbox"]');
                if(checkbox) checkbox.value = index;

                // Update textarea names to keep array sequence correct (0,1,2..)
                // This is crucial for backend array mapping
                row.querySelectorAll('textarea').forEach(textarea => {
                     const name = textarea.getAttribute('name');
                     if(name) {
                         // Replace first number found in brackets
                         textarea.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
                     }
                });
            });
            optionCount = rows.length;
        }

        function initEditorsInNode(node) {
            node.querySelectorAll('.option-editor').forEach(textarea => {
                ClassicEditor
                    .create(textarea, {
                        extraPlugins: [MyCustomUploadAdapterPlugin],
                        toolbar: ['bold', 'italic', 'imageUpload', '|', 'undo', 'redo'],
                    })
                    .then(editor => {
                        editors.push(editor);
                        editor.ui.view.editable.element.style.minHeight = '80px';
                    })
                    .catch(error => console.error(error));
            });
        }

        typeSelect.addEventListener('change', renderOptions);
        document.addEventListener('DOMContentLoaded', renderOptions);
    </script>
@endsection
