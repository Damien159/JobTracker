<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Unternehmen')]
class Index extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function render(): View
    {
        $companies = Company::ownedBy(Auth::id())
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->withCount(['applications', 'contacts'])
            ->withMax('applications', 'application_date')
            ->orderBy('name')
            ->get();

        return view('livewire.companies.index', [
            'companies' => $companies,
            'hasAny' => Company::ownedBy(Auth::id())->exists(),
        ]);
    }
}
