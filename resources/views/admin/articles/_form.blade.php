<div class="space-y-8">

    {{-- TITRE --}}
    <div>
        <label class="block font-semibold mb-1">Titre de l’article</label>
        <input type="text"
               name="titre"
               value="{{ old('titre', $article->titre ?? '') }}"
               class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
               placeholder="Ex : Pourquoi la cartographie SIG est essentielle">
    </div>

    {{-- SLUG --}}
    <div>
        <label class="block font-semibold mb-1">Slug (URL)</label>
        <input type="text"
               name="slug"
               value="{{ old('slug', $article->slug ?? '') }}"
               class="w-full border rounded-lg px-4 py-2 bg-gray-50 focus:ring focus:ring-blue-200"
               placeholder="cartographie-sig-essentielle">

        <p class="text-sm text-gray-500 mt-1">
            URL finale : <code>/articles/{slug}</code>
        </p>
    </div>

    {{-- RÉSUMÉ --}}
    <div>
        <label class="block font-semibold mb-1">Résumé</label>
        <textarea name="resume"
                  rows="3"
                  class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                  placeholder="Résumé affiché dans la liste des articles">{{ old('resume', $article->resume ?? '') }}</textarea>
    </div>

    {{-- CONTENU --}}
    <div>
        <label class="block font-semibold mb-1">Contenu de l’article</label>
        <textarea name="contenu"
                  id="editor"
                  rows="12"
                  class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
{{ old('contenu', $article->contenu ?? '') }}
        </textarea>
    </div>

    {{-- DATE DE PUBLICATION --}}
    <div>
        <label class="block font-semibold mb-1">Date de publication</label>
        <input type="datetime-local"
               name="published_at"
               value="{{ old('published_at', optional($article->published_at ?? null)?->format('Y-m-d\TH:i')) }}"
               class="w-full border rounded-lg px-4 py-2">
    </div>

    {{-- SEO --}}
    <div class="border rounded-xl p-6 bg-gray-50 space-y-6">

        <h3 class="font-bold text-lg">🔍 Référencement (SEO)</h3>

        {{-- META TITLE --}}
        <div>
            <label class="block font-semibold mb-1">Meta title</label>
            <input type="text"
                   name="meta_title"
                   value="{{ old('meta_title', $article->meta_title ?? '') }}"
                   class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                   placeholder="Titre SEO (≈ 60 caractères)">
        </div>

        {{-- META DESCRIPTION --}}
        <div>
            <label class="block font-semibold mb-1">Meta description</label>
            <textarea name="meta_description"
                      rows="3"
                      class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                      placeholder="Description SEO (150–160 caractères)">{{ old('meta_description', $article->meta_description ?? '') }}</textarea>
        </div>

        {{-- GOOGLE PREVIEW --}}
        <div class="border rounded-xl p-4 bg-white space-y-1">
            <p class="text-xs text-gray-500">Prévisualisation Google</p>

            <div class="text-blue-700 text-lg font-medium seo-title">
                {{ $article->meta_title ?? $article->titre ?? 'Titre de l’article' }}
            </div>

            <div class="text-green-700 text-sm">
                {{ url('/articles') }}/<span class="seo-slug">{{ $article->slug ?? 'slug-article' }}</span>
            </div>

            <div class="text-gray-600 text-sm seo-description">
                {{ $article->meta_description ?? 'Description de l’article (160 caractères max)' }}
            </div>
        </div>
    </div>

    {{-- PUBLICATION --}}
    <div class="flex items-center gap-3">
        <input type="checkbox"
               name="actif"
               value="1"
               {{ old('actif', $article->actif ?? true) ? 'checked' : '' }}>
        <span class="font-medium">Article publié</span>
    </div>

</div>

{{-- CKEDITOR --}}
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>

<script>
ClassicEditor.create(document.querySelector('#editor'), {
    ckfinder: {
        uploadUrl: "{{ route('admin.editor.upload') }}?_token={{ csrf_token() }}"
    }
}).catch(console.error);

// SEO LIVE PREVIEW
const titleInput = document.querySelector('input[name="meta_title"]');
const descInput  = document.querySelector('textarea[name="meta_description"]');
const slugInput  = document.querySelector('input[name="slug"]');

const seoTitle = document.querySelector('.seo-title');
const seoDesc  = document.querySelector('.seo-description');
const seoSlug  = document.querySelector('.seo-slug');

titleInput?.addEventListener('input', e => {
    seoTitle.textContent = e.target.value || 'Titre de l’article';
});

descInput?.addEventListener('input', e => {
    seoDesc.textContent = e.target.value || 'Description de l’article';
});

slugInput?.addEventListener('input', e => {
    seoSlug.textContent = e.target.value || 'slug-article';
});
</script>
