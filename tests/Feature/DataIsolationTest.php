<?php

use App\Livewire\Applications\Create;
use App\Livewire\Applications\Edit;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

beforeEach(function () {
    $owner = User::factory()->create();
    $company = Company::create(['user_id' => $owner->id, 'name' => 'Geheimfirma']);
    $this->contact = Contact::create(['user_id' => $owner->id, 'company_id' => $company->id, 'name' => 'Maria Muster']);
    createApplication($owner, ['company_id' => $company->id, 'contact_id' => $this->contact->id]);

    $this->actingAs(User::factory()->create());
});

test('companies of other users are not suggested', function (string $component) {
    Livewire::test($component)
        ->set('companyName', 'Geheim')
        ->assertSet('companySuggestions', []);
})->with([Create::class, Edit::class]);

test('contacts of other users cannot be loaded', function () {
    Livewire::test(Create::class)->call('selectContact', $this->contact->id);
})->throws(ModelNotFoundException::class);
