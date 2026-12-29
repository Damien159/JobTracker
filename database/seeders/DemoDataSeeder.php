<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    // Alle Firmen und Stellen sind erfunden: [Firma, Stelle, Tage her, Status, Quelle]
    private const APPLICATIONS = [
        ['Alpenbyte GmbH', 'Junior Web Developer', 2, 'beworben', 'linkedin'],
        ['Donaucode KG', 'PHP Entwickler', 9, 'beworben', 'karriereportal'],
        ['Praterwerk AG', 'Fullstack Developer', 16, 'interview', 'empfehlung'],
        ['Kahlenberg Software', 'Frontend Developer', 31, 'absage', 'firmenwebsite'],
        ['Wienfluss Digital', 'Junior .NET Developer', 45, 'zusage', 'linkedin'],
        ['Marchfeld Systems', 'Software Tester', 70, 'absage', 'sonstiges'],
        ['Lobau Labs', 'Laravel Developer', 100, 'interview', 'karriereportal'],
        ['Steinfeld IT', 'Application Developer', 130, 'absage', 'firmenwebsite'],
    ];

    public function seedFor(User $user): void
    {
        foreach (self::APPLICATIONS as [$name, $title, $daysAgo, $status, $source]) {
            $company = Company::create(['user_id' => $user->id, 'name' => $name]);
            $appliedAt = now()->subDays($daysAgo);
            $contact = Contact::create([
                'user_id' => $user->id,
                'company_id' => $company->id,
                'name' => 'Recruiting '.$name,
                'email' => 'jobs@example.com',
            ]);

            $application = Application::create([
                'user_id' => $user->id,
                'company_id' => $company->id,
                'contact_id' => $contact->id,
                'job_title' => $title,
                'application_date' => $appliedAt,
                'application_type' => 'ausschreibung',
                'source' => $source,
            ]);

            $application->statusHistories()->create(['status' => 'beworben', 'changed_at' => $appliedAt]);

            if ($status !== 'beworben') {
                $application->statusHistories()->create(['status' => $status, 'changed_at' => $appliedAt->copy()->addDay()]);
            }
        }
    }
}
