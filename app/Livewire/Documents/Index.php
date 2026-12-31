<?php

namespace App\Livewire\Documents;

use App\Enums\DocumentType;
use App\Models\ApplicationDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Unterlagen')]
class Index extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'typ', except: '')]
    public string $type = '';

    public function render(): View
    {
        $documents = $this->ownDocuments()
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('original_filename', 'like', '%'.$this->search.'%')
                        ->orWhereHas('application.company', fn ($c) => $c->where('name', 'like', '%'.$this->search.'%'));
                });
            })
            ->when(DocumentType::tryFrom($this->type) !== null, fn ($q) => $q->where('type', $this->type))
            ->with('application.company')
            ->latest('uploaded_at')
            ->latest('id')
            ->get();

        return view('livewire.documents.index', [
            'documents' => $documents,
            'hasAny' => $this->ownDocuments()->exists(),
        ]);
    }

    /** @return Builder<ApplicationDocument> */
    private function ownDocuments(): Builder
    {
        return ApplicationDocument::query()
            ->whereHas('application', fn ($q) => $q->where('user_id', Auth::id()));
    }
}
