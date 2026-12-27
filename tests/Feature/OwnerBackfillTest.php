<?php

use App\Models\Company;
use App\Models\Contact;
use App\Models\User;

test('shared companies and contacts are split per user', function () {
    $company = Company::create(['name' => 'Acme']);
    $contact = Contact::create(['company_id' => $company->id, 'name' => 'Maria Muster']);
    [$first, $second] = User::factory()->count(2)->create()->all();

    $a = createApplication($first, ['company_id' => $company->id, 'contact_id' => $contact->id]);
    $b = createApplication($second, ['company_id' => $company->id, 'contact_id' => $contact->id]);

    (require database_path('migrations/2026_12_27_000000_add_user_id_to_companies_and_contacts.php'))->backfill();

    foreach ([$a->fresh(), $b->fresh()] as $application) {
        expect($application->company->user_id)->toBe($application->user_id)
            ->and($application->contact->user_id)->toBe($application->user_id)
            ->and($application->contact->company_id)->toBe($application->company_id);
    }
});
