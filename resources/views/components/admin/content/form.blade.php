@props([
    'content' => null,
    'platforms',
    'contentTypes',
    'workflowStatuses',
    'defaultWorkflow',
    'designStatuses',
    'uploadStatuses',
    'users',
])

@php
    $thumbnailUrl = $content?->thumbnail ? Storage::disk('public')->url($content->thumbnail) : null;
@endphp

<div x-data="{ preview: @js($thumbnailUrl) }" class="space-y-8">
    <section>
        <h2 class="text-base font-semibold text-slate-900">Informasi konten</h2>
        <p class="mt-1 text-sm text-slate-500">Lengkapi informasi utama untuk materi komunikasi yang akan dikelola.</p>

        <div class="mt-6 grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="text-sm font-semibold text-slate-700">Judul <span class="text-rose-600">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $content?->title) }}" required autofocus class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <label for="platform" class="text-sm font-semibold text-slate-700">Platform <span class="text-rose-600">*</span></label>
                <select id="platform" name="platform" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Pilih platform</option>
                    @foreach ($platforms as $platform)
                        <option value="{{ $platform }}" @selected(old('platform', $content?->platform) === $platform)>{{ $platform }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('platform')" class="mt-2" />
            </div>

            <div>
                <label for="content_type" class="text-sm font-semibold text-slate-700">Jenis konten <span class="text-rose-600">*</span></label>
                <select id="content_type" name="content_type" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Pilih jenis konten</option>
                    @foreach ($contentTypes as $contentType)
                        <option value="{{ $contentType }}" @selected(old('content_type', $content?->content_type) === $contentType)>{{ $contentType }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('content_type')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <label for="description" class="text-sm font-semibold text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $content?->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 pt-8">
        <h2 class="text-base font-semibold text-slate-900">Alur produksi</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-2">
            <div>
                <label for="user_id" class="text-sm font-semibold text-slate-700">PIC <span class="text-rose-600">*</span></label>
                <select id="user_id" name="user_id" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Pilih PIC</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) old('user_id', $content?->user_id) === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
            </div>

            <div>
                <label for="status" class="text-sm font-semibold text-slate-700">Status workflow <span class="text-rose-600">*</span></label>
                <select id="status" name="status" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($workflowStatuses as $workflow)
                        <option value="{{ $workflow->value }}" @selected(old('status', $content?->status?->value ?? $defaultWorkflow->value) === $workflow->value)>{{ $workflow->value }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>

            <div>
                <label for="design_status" class="text-sm font-semibold text-slate-700">Status desain <span class="text-rose-600">*</span></label>
                <select id="design_status" name="design_status" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($designStatuses as $designStatus)
                        <option value="{{ $designStatus }}" @selected(old('design_status', $content?->design_status ?? 'Belum Dikerjakan') === $designStatus)>{{ $designStatus }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('design_status')" class="mt-2" />
            </div>

            <div>
                <label for="design_deadline" class="text-sm font-semibold text-slate-700">Tenggat desain</label>
                <input id="design_deadline" name="design_deadline" type="date" value="{{ old('design_deadline', $content?->design_deadline?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('design_deadline')" class="mt-2" />
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 pt-8">
        <h2 class="text-base font-semibold text-slate-900">Publikasi dan aset</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-2">
            <div>
                <label for="upload_status" class="text-sm font-semibold text-slate-700">Status upload <span class="text-rose-600">*</span></label>
                <select id="upload_status" name="upload_status" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    @foreach ($uploadStatuses as $uploadStatus)
                        <option value="{{ $uploadStatus }}" @selected(old('upload_status', $content?->upload_status ?? 'Belum Upload') === $uploadStatus)>{{ $uploadStatus }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('upload_status')" class="mt-2" />
            </div>

            <div>
                <label for="posting_date" class="text-sm font-semibold text-slate-700">Tanggal posting <span class="text-rose-600">*</span></label>
                <input id="posting_date" name="posting_date" type="date" value="{{ old('posting_date', $content?->posting_date?->format('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('posting_date')" class="mt-2" />
            </div>

            <div>
                <label for="posting_time" class="text-sm font-semibold text-slate-700">Waktu posting</label>
                <input id="posting_time" name="posting_time" type="time" value="{{ old('posting_time', $content?->posting_time ? substr($content->posting_time, 0, 5) : null) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('posting_time')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <label for="post_url" class="text-sm font-semibold text-slate-700">Link Publikasi (Opsional)</label>
                <input id="post_url" name="post_url" type="url" value="{{ old('post_url', $content?->post_url) }}" placeholder="https://instagram.com/p/..." class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                <x-input-error :messages="$errors->get('post_url')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <label for="thumbnail" class="text-sm font-semibold text-slate-700">Thumbnail</label>
                <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" @change="preview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : preview" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-emerald-800 hover:file:bg-emerald-100" />
                <p class="mt-2 text-xs text-slate-500">JPG, PNG, atau WEBP hingga 10 MB.</p>
                <x-input-error :messages="$errors->get('thumbnail')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <div x-show="preview" x-cloak class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <img :src="preview" alt="Pratinjau thumbnail" class="h-48 w-full rounded-lg object-contain" />
                </div>
                <div x-show="!preview" class="flex h-32 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500">
                    Belum ada thumbnail untuk dipratinjau.
                </div>
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="text-sm font-semibold text-slate-700">Catatan</label>
                <textarea id="notes" name="notes" rows="4" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes', $content?->notes) }}</textarea>
                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
            </div>
        </div>
    </section>
</div>
