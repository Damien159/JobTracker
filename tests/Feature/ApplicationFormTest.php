<?php

use App\Livewire\Applications\Create;
use App\Livewire\Applications\Edit;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

test('a company of another user cannot be selected', function (string $component) {
    $foreign = Company::create(['user_id' => User::factory()->create()->id, 'name' => 'Fremdfirma']);
    $this->actingAs(User::factory()->create());

    Livewire::test($component)->call('selectCompany', $foreign->id);
})->with([Create::class, Edit::class])->throws(ModelNotFoundException::class);

test('selecting a company takes its name from the database and offers its contacts', function (string $component) {
    $this->actingAs($user = User::factory()->create());
    $company = Company::create(['user_id' => $user->id, 'name' => "O'Brien & Partner"]);
    Contact::create(['user_id' => $user->id, 'company_id' => $company->id, 'name' => 'Maria Muster']);

    Livewire::test($component)
        ->call('selectCompany', $company->id)
        ->assertSet('companyName', "O'Brien & Partner")
        ->assertSet('selectedCompanyId', $company->id)
        ->assertSet('contactSuggestions.0.name', 'Maria Muster');
})->with([Create::class, Edit::class]);

test('an empty salary is stored as null', function () {
    $this->actingAs($user = User::factory()->create());

    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->set('desiredSalary', '')
        ->call('save')
        ->assertHasNoErrors();

    expect($user->applications()->first()->desired_salary)->toBeNull();
});
