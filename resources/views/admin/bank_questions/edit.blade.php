@extends('layouts.app')

@section('title', 'Edit Soal Bank: ' . $questionBank->title)

@section('content')
    <div class="mb-8 flex items-center gap-4">
        <a href="{{ route('admin.question-banks.show', $questionBank->id) }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Soal</h2>
            <p class="text-slate-500">{{ $questionBank->title }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8 w-full">
        <form action="{{ route('admin.question-banks.questions.update', [$questionBank->id, $question->id]) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Left: Question Details (Wider) -->
                <div class="lg:col-span-3 space-y-6">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-sm font-bold text-slate-700">Konten Soal</label>
                            
                            <div class="flex items-center gap-2">
                                <label class="text-xs font-bold text-slate-500">Tipe:</label>
                                <select name="type" id="typeSelect" class="bg-slate-50 border border-slate-200 rounded-lg text-sm px-3 py-1 focus:border-blue-500 outline-none font-medium">
                                    <option value="multiple_choice" {{ $question->type == 'multiple_choice' ? 'selected' : '' }}>Pilihan Ganda</option>
                                    <option value="complex_multiple_choice" {{ $question->type == 'complex_multiple_choice' ? 'selected' : '' }}>Pilihan Ganda Kompleks</option>
                                    <option value="matching" {{ $question->type == 'matching' ? 'selected' : '' }}>Menjodohkan</option>
                                    <option value="short_essay" {{ $question->type == 'short_essay' ? 'selected' : '' }}>Uraian Pendek</option>
                                    <option value="essay" {{ $question->type == 'essay' ? 'selected' : '' }}>Uraian Panjang</option>
                                    <option value="true_false" {{ $question->type == 'true_false' ? 'selected' : '' }}>Benar / Salah</option>
                                </select>
                            </div>
                        </div>
                        <textarea name="content" id="editor-content">{{ old('content', $question->content) }}</textarea>
                    </div>

                    <div id="optionsContainer" class="space-y-6">
                        <!-- Options will be injected here via JS based on type -->
                    </div>
                    
                    <div class="pt-6 border-t border-slate-100">
                        <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-save"></i> Perbarui Soal
                        </button>
                    </div>
                </div>

                <!-- Right: Settings (Narrower) -->
                <div class="space-y-6">
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-5">
                       <h4 class="font-bold text-slate-700 mb-2">Bobot Nilai</h4>
                       <p class="text-xs text-slate-500 mb-3">Nilai default untuk soal ini.</p>
                       <input type="number" name="score" value="{{ old('score', $question->score) }}" min="0" step="0.1" class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 outline-none">
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Templates -->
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
         <div id="dynamic-options-list" class="space-y-4"></div>
    </template>

    <template id="tpl-short_essay">
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-800 flex items-start gap-2">
            <i class="fa-solid fa-pen-nib mt-1"></i>
            <div>
                <p class="font-bold">Informasi Soal Uraian Pendek</p>
                <p>Soal ini akan dinilai secara manual oleh guru.</p>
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

    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable { min-height: 150px; }
        .ck-editor__editable_inline { padding: 0 15px; }
    </style>

    <script>
        const existingType = @json($question->type);
        const existingOptions = @json($question->options);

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
        let editors = []; 
        let optionCount = 0;

        ClassicEditor
            .create(document.querySelector('#editor-content'), {
                extraPlugins: [MyCustomUploadAdapterPlugin],
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'imageUpload', 'insertTable', '|', 'undo', 'redo']
            })
            .catch(error => console.error(error));

        async function renderOptions(forceType = null) {
            const type = forceType || typeSelect.value;
            for (let editor of editors) await editor.destroy();
            editors = []; optionCount = 0; container.innerHTML = '';
            
            const rowTpl = document.getElementById(`tpl-${type}-row`);
            const baseTpl = document.getElementById(`tpl-${type}`);

            if (baseTpl) {
                container.appendChild(baseTpl.content.cloneNode(true));
                if (rowTpl) {
                    const listContainer = document.getElementById('dynamic-options-list');
                    container.appendChild(buttonsContainer); 
                    buttonsContainer.classList.remove('hidden');

                    if (existingType === type && existingOptions.length > 0) {
                        for(let i=0; i<existingOptions.length; i++) {
                             addOptionRow(type, listContainer, existingOptions[i]);
                        }
                    } else {
                        for(let i=0; i<2; i++) addOptionRow(type, listContainer); 
                    }
                } else {
                    buttonsContainer.classList.add('hidden');
                    if (type === 'true_false' && existingType === 'true_false') {
                         const trueOpt = existingOptions.find(o => o.is_correct == 1);
                         if (trueOpt) { // Benar is Correct
                             if (trueOpt.content === 'Benar') {
                                 setTimeout(() => { 
                                     const r = container.querySelector('input[name="is_true"][value="1"]'); if(r) r.checked = true; 
                                 }, 50);
                             }
                         } else { // Salah must be correct (logic check)
                             setTimeout(() => { 
                                 const r = container.querySelector('input[name="is_true"][value="0"]'); if(r) r.checked = true; 
                             }, 50);
                         }
                    }
                }
            } else {
                buttonsContainer.classList.add('hidden');
            }
        }

        function addOptionRow(forcedType = null, forcedContainer = null, data = null) {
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

            if(data) {
                if (type === 'multiple_choice' && data.is_correct) {
                     newRow.querySelector('input[type="radio"]').checked = true;
                } else if (type === 'complex_multiple_choice' && data.is_correct) {
                     newRow.querySelector('input[type="checkbox"]').checked = true;
                }

                if (type === 'matching') {
                     const leftInput = newRow.querySelector(`textarea[name="options[${optionCount}][left]"]`);
                     const rightInput = newRow.querySelector(`textarea[name="options[${optionCount}][right]"]`);
                     if(leftInput) leftInput.value = data.content; 
                     if(rightInput) rightInput.value = data.matching_pair; 
                } else {
                     const input = newRow.querySelector('textarea.option-editor');
                     if(input) input.value = data.content;
                }
            }

            initEditorsInNode(newRow);
            optionCount++;
            updateLabels();
        }

        function removeOption(btn) {
            const rows = document.querySelectorAll('.option-row');
            if(rows.length <= 2) { alert('Minimal 2 opsi jawaban harus tersedia!'); return; }
            btn.closest('.option-row').remove();
            updateLabels();
        }

        function updateLabels() {
            const rows = document.querySelectorAll('.option-row');
            rows.forEach((row, index) => {
                const label = row.querySelector('.option-label');
                if(label) label.textContent = 'Opsi ' + String.fromCharCode(65 + index);
                
                const radio = row.querySelector('input[type="radio"]');
                if(radio) radio.value = index;
                
                const checkbox = row.querySelector('input[type="checkbox"]');
                if(checkbox) checkbox.value = index;

                row.querySelectorAll('textarea').forEach(textarea => {
                     const name = textarea.getAttribute('name');
                     if(name) textarea.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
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
                        if (textarea.value) editor.setData(textarea.value);
                    })
                    .catch(error => console.error(error));
            });
        }

        typeSelect.addEventListener('change', () => renderOptions());
        document.addEventListener('DOMContentLoaded', () => {
             if(typeSelect.value !== existingType) typeSelect.value = existingType;
             renderOptions(existingType);
        });
    </script>
@endsection
