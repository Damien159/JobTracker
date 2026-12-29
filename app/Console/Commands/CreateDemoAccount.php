<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateDemoAccount extends Command
{
    protected $signature = 'demo:create {--force : Auch in Produktion ausführen}';

    protected $description = 'Legt ein Demo-Konto mit erfundenen Bewerbungen an';

    public function handle(): int
    {
        if (app()->isProduction() && ! $this->option('force')) {
            $this->error('In Produktion nur mit --force.');

            return self::FAILURE;
        }

        $password = Str::password(16, symbols: false);

        $user = User::firstOrNew(['email' => 'demo@example.com']);
        $user->forceFill(['name' => 'Demo', 'password' => $password, 'email_verified_at' => now()])->save();

        // Nur die Daten des Demo-Kontos werden ersetzt
        $user->applications()->get()->each->delete();
        Contact::ownedBy($user->id)->delete();
        Company::ownedBy($user->id)->delete();

        (new DemoDataSeeder)->seedFor($user);

        $this->info('Login: demo@example.com');
        $this->info('Passwort: '.$password);

        return self::SUCCESS;
    }
}
