<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="form-label">Document Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $documentType->name) }}" class="form-input" required>
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="5" class="form-textarea" placeholder="Add a short guidance note for students requesting this document.">{{ old('description', $documentType->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="grid gap-6 md:grid-cols-[220px_1fr]">
        <div>
            <label for="fee" class="form-label">Fee</label>
            <input type="number" step="0.01" min="0" name="fee" id="fee" value="{{ old('fee', $documentType->fee) }}" class="form-input" required>
            <x-input-error :messages="$errors->get('fee')" class="mt-2" />
        </div>

        <div class="app-panel-muted p-4">
            <label class="inline-flex items-start gap-3 text-sm text-slate-700">
                <input type="checkbox" name="requires_image" value="1" class="form-checkbox mt-1" @checked(old('requires_image', $documentType->requires_image))>
                <span>
                    <span class="block font-semibold text-[color:var(--app-ink-strong)]">Require supporting image upload</span>
                    <span class="mt-1 block leading-7 text-slate-600">Enable this when students must attach an ID, photo, or any image-based supporting requirement.</span>
                </span>
            </label>
        </div>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('document-types.index') }}" class="btn-secondary">Cancel</a>
    </div>
</form>
