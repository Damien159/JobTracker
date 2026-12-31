<div>
    @include('livewire.applications.partials.form', [
        'heading' => 'Bewerbung bearbeiten',
        'submitLabel' => 'Änderungen speichern',
        'idPrefix' => 'edit-'.$this->getId(),
    ])
</div>
