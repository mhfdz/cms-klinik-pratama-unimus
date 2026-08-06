<x-app-layout>
    <x-slot name="title">Ubah Konten</x-slot>

    <x-admin.page-header
        eyebrow="Content Management"
        title="Ubah konten"
        description="Perbarui detail produksi dan jadwal publikasi konten."
    >
        <x-slot name="actions">
            <a href="{{ route('contents.show', $content) }}" class="inline-flex rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke detail</a>
        </x-slot>
    </x-admin.page-header>

    <form method="POST" action="{{ route('contents.update', $content) }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PATCH')
        <x-admin.content.form
            :content="$content"
            :platforms="$platforms"
            :content-types="$contentTypes"
            :workflow-statuses="$workflowStatuses"
            :default-workflow="$defaultWorkflow"
            :design-statuses="$designStatuses"
            :upload-statuses="$uploadStatuses"
            :users="$users"
        />

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('contents.show', $content) }}" class="inline-flex justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Batal</a>
            <button type="submit" class="inline-flex justify-center rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Simpan perubahan</button>
        </div>
    </form>
</x-app-layout>
