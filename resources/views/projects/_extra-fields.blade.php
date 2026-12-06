{{-- Field tambahan project (dipakai oleh form create dan edit) --}}
@php
    $input = 'w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none';
    $label = 'mb-1 block text-sm font-medium text-gray-700';
@endphp

<div class="mb-4">
    <label for="short_description" class="{{ $label }}">Deskripsi Singkat</label>
    <input type="text" name="short_description" id="short_description" maxlength="255"
        value="{{ old('short_description', $project?->short_description) }}"
        class="{{ $input }}">
    <p class="mt-1 text-xs text-gray-500">Tampil di kartu project. Maksimal 255 karakter.</p>
    @error('short_description')
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="project_url" class="{{ $label }}">Link Demo</label>
        <input type="url" name="project_url" id="project_url" placeholder="https://"
            value="{{ old('project_url', $project?->project_url) }}"
            class="{{ $input }}">
        @error('project_url')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="repository_url" class="{{ $label }}">Link Repository</label>
        <input type="url" name="repository_url" id="repository_url" placeholder="https://"
            value="{{ old('repository_url', $project?->repository_url) }}"
            class="{{ $input }}">
        @error('repository_url')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="status" class="{{ $label }}">Status</label>
        <select name="status" id="status" class="{{ $input }}">
            <option value="published" @selected(old('status', $project?->status ?? 'published') === 'published')>
                Published (tampil di website)
            </option>
            <option value="draft" @selected(old('status', $project?->status ?? 'published') === 'draft')>
                Draft (disembunyikan)
            </option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-end">
        <label class="flex items-center gap-2 pb-2 text-sm text-gray-700">
            <input type="checkbox" name="is_featured" value="1"
                @checked(old('is_featured', $project?->is_featured ?? false))>
            Tampilkan sebagai Featured di Home
        </label>
    </div>
</div>
