<?php

use App\Livewire\Applications\Edit;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs($user = User::factory()->create());
    $company = Company::create(['user_id' => $user->id, 'name' => 'Acme']);
    $this->contact = Contact::create(['user_id' => $user->id, 'company_id' => $company->id, 'name' => 'Maria Muster']);
    $this->application = createApplication($user, ['company_id' => $company->id, 'contact_id' => $this->contact->id]);
});

test('a changed email address is saved', function () {
    Livewire::test(Edit::class)
        ->call('loadApplication', $this->application->id)
        ->set('contactEmail', 'maria@example.com')
        ->call('save');

    expect($this->contact->fresh()->email)->toBe('maria@example.com');
});

test('a contact does not move along to another company', function () {
    Livewire::test(Edit::class)
        ->call('loadApplication', $this->application->id)
        ->set('companyName', 'Andere Firma')
        ->call('save');

    $application = $this->application->fresh();

    expect($application->contact->company_id)->toBe($application->company_id);
});
