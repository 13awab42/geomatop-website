<div class="space-y-8">

    {{-- TITRE --}}
    <div>
        <label class="block font-semibold mb-1">Titre du service</label>
        <input type="text"
               name="titre"
               value="{{ old('titre', $service->titre ?? '') }}"
               class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
               placeholder="Ex : Cartographie SIG avancée">
    </div>

    {{-- SLUG --}}
    <div>
        <label class="block font-semibold mb-1">Slug (URL)</label>
        <input type="text"
               name="slug"
               value="{{ old('slug', $service->slug ?? '') }}"
               class="w-full border rounded-lg px-4 py-2 bg-gray-50 focus:ring focus:ring-blue-200"
               placeholder="cartographie-sig-avancee">

        <p class="text-sm text-gray-500 mt-1">
            URL finale : <code>/services/slug</code>
        </p>
    </div>

    {{-- DESCRIPTION --}}
    <div>
        <label class="block font-semibold mb-1">Description détaillée</label>
        <textarea name="description"
                  id="editor"
                  rows="6"
                  class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">{{ old('description', $service->description ?? '') }}</textarea>
    </div>

    {{-- SEO --}}
    <div class="border rounded-xl p-6 bg-gray-50 space-y-6">

        <h3 class="font-bold text-lg">🔍 Référencement (SEO)</h3>

        {{-- META TITLE --}}
        <div>
            <label class="block font-semibold mb-1">Meta title</label>
            <input type="text"
                   name="meta_title"
                   value="{{ old('meta_title', $service->meta_title ?? '') }}"
                   class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                   placeholder="Titre SEO (max ~60 caractères)">
        </div>

        {{-- META DESCRIPTION --}}
        <div>
            <label class="block font-semibold mb-1">Meta description</label>
            <textarea name="meta_description"
                      rows="3"
                      class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                      placeholder="Description SEO (150–160 caractères)">{{ old('meta_description', $service->meta_description ?? '') }}</textarea>
        </div>

        {{-- GOOGLE PREVIEW --}}
        <div class="border rounded-xl p-4 bg-white space-y-1">
            <p class="text-xs text-gray-500">Prévisualisation Google</p>

            <div class="text-blue-700 text-lg font-medium seo-title">
                {{ $service->meta_title ?? $service->titre ?? 'Titre du service' }}
            </div>

            <div class="text-green-700 text-sm">
                {{ url('/services') }}/<span class="seo-slug">{{ $service->slug ?? 'slug-du-service' }}</span>
            </div>

            <div class="text-gray-600 text-sm seo-description">
                {{ $service->meta_description ?? 'Description du service (160 caractères max)' }}
            </div>
        </div>
    </div>

    {{-- ACTIF --}}
    <div class="flex items-center gap-3">
        <input type="checkbox"
               name="actif"
               value="1"
               {{ old('actif', $service->actif ?? true) ? 'checked' : '' }}>
        <span class="font-medium">Service actif</span>
    </div>

</div>

{{-- CKEDITOR --}}
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>

<script>
    // CKEditor avec CKFinder upload
    ClassicEditor.create(document.querySelector('#editor'), {
        ckfinder: {
            uploadUrl: "{{ route('admin.editor.upload') }}?_token={{ csrf_token() }}"
        }
    }).catch(error => console.error(error));

    // SEO LIVE PREVIEW
    const titleInput = document.querySelector('input[name="meta_title"]');
    const descInput  = document.querySelector('textarea[name="meta_description"]');
    const slugInput  = document.querySelector('input[name="slug"]');

    const seoTitle = document.querySelector('.seo-title');
    const seoDesc  = document.querySelector('.seo-description');
    const seoSlug  = document.querySelector('.seo-slug');

    titleInput?.addEventListener('input', e => seoTitle.textContent = e.target.value || 'Titre du service');
    descInput?.addEventListener('input', e => seoDesc.textContent  = e.target.value || 'Description du service');
    slugInput?.addEventListener('input', e => seoSlug.textContent  = e.target.value || 'slug-du-service');
</script>
