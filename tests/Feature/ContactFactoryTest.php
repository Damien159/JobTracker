<?php

use App\Models\Contact;

test('a contact has the same owner as its company', function () {
    $contact = Contact::factory()->create();

    expect($contact->user_id)->toBe($contact->company->user_id);
});
