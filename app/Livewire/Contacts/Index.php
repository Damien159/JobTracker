<?php

namespace App\Livewire\Contacts;

use App\Models\Contact;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Kontakte')]
class Index extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function render(): View
    {
        $contacts = Contact::ownedBy(Auth::id())
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%')
                        ->orWhereHas('company', fn ($c) => $c->where('name', 'like', '%'.$this->search.'%'));
                });
            })
            ->with('company')
            ->withCount('applications')
            ->orderBy('name')
            ->get();

        return view('livewire.contacts.index', [
            'contacts' => $contacts,
            'hasAny' => Contact::ownedBy(Auth::id())->exists(),
        ]);
    }
}
