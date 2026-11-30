<?php

namespace App\Livewire\Admin;

use App\Models\Media;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Livewire\Attributes\On;

class MediaManager extends Component
{
    use WithFileUploads;

    /** Upload **/
    public array $files = [];
    public bool $showUploader = false;

    /** Contexte (Article, Projet, Service) **/
    public ?string $mediableType = null;
    public ?int $mediableId = null;

    /**
     * Initialisation
     */
    public function mount($mediableType = null, $mediableId = null)
    {
        $this->mediableType = $mediableType;
        $this->mediableId   = $mediableId;
    }

    /**
     * Validation
     */
    protected function rules(): array
    {
        return [
            'files'   => 'nullable|array|max:5',
            'files.*' => 'file|max:10240|mimes:jpeg,png,jpg,gif,svg,pdf,doc,docx,txt,zip',
        ];
    }

    /**
     * ✅ TOUS les médias (globaux + liés à n’importe quoi)
     */
    public function getMediasProperty()
    {
        return Media::query()
            ->orderBy('ordre')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Upload
     */
    public function uploadFiles()
    {
        $this->validate();

        if (empty($this->files)) {
            return;
        }

        foreach ($this->files as $file) {
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('media', $filename, 'public');

            $isImage = str_starts_with($file->getMimeType(), 'image/');

            Media::create([
                'fichier'       => $path,
                'nom_original'  => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'extension'     => $file->getClientOriginalExtension(),
                'taille'        => $file->getSize(),
                'type'          => $isImage ? 'image' : 'file',
                'alt'           => '',
                'mediable_type' => $this->mediableType,
                'mediable_id'   => $this->mediableId,
                'principal'     => false,
                'ordre'         => (Media::max('ordre') ?? 0) + 1,
            ]);
        }

        $this->reset(['files', 'showUploader']);

        session()->flash('message', 'Fichiers uploadés avec succès');
    }

    /**
     * Attacher un média libre au contexte courant
     */
    public function attachMedia($mediaId)
    {
        if (!$this->mediableType || !$this->mediableId) {
            return;
        }

        Media::where('id', $mediaId)
            ->whereNull('mediable_type')
            ->update([
                'mediable_type' => $this->mediableType,
                'mediable_id'   => $this->mediableId,
                'principal'     => false,
            ]);

        session()->flash('message', 'Média attaché avec succès');
    }

    /**
     * Supprimer
     */
    public function deleteMedia($id)
    {
        Media::findOrFail($id)->delete();

        session()->flash('message', 'Média supprimé');
    }

    /**
     * Définir principal (UNIQUEMENT dans le contexte courant)
     */
    public function setPrincipal($id)
    {
        if (!$this->mediableType || !$this->mediableId) {
            return;
        }

        Media::where('mediable_type', $this->mediableType)
            ->where('mediable_id', $this->mediableId)
            ->update(['principal' => false]);

        Media::where('id', $id)->update(['principal' => true]);

        session()->flash('message', 'Média principal défini');
    }

    /**
     * Drag & drop ordre global
     */
    #[On('updateOrder')]
    public function updateOrder($orderedIds)
    {
        foreach ($orderedIds as $index => $id) {
            Media::where('id', $id)->update([
                'ordre' => $index + 1,
            ]);
        }
    }

    /**
     * Render
     */
    public function render()
    {
        return view('livewire.admin.media-manager', [
            'medias' => $this->medias,
        ]);
    }
}
