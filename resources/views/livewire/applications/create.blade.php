<div>
    @include('livewire.applications.partials.form', [
        'heading' => 'Neue Bewerbung',
        'submitLabel' => 'Bewerbung speichern',
        'idPrefix' => 'create-'.$this->getId(),
    ])
</div>
