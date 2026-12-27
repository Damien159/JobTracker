<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['companies', 'contacts'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });
        }

        $this->backfill();
    }

    public function down(): void
    {
        foreach (['companies', 'contacts'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }

    // Besitzer aus den Bewerbungen ableiten; geteilte Einträge je Benutzer kopieren
    public function backfill(): void
    {
        DB::transaction(function () {
            $this->assign('companies', 'company_id');
            $this->assign('contacts', 'contact_id');
        });
    }

    private function assign(string $table, string $column): void
    {
        foreach (DB::table($table)->whereNull('user_id')->orderBy('id')->get() as $row) {
            $users = DB::table('applications')->where($column, $row->id)->distinct()->orderBy('user_id')->pluck('user_id');

            foreach ($users as $index => $userId) {
                if ($index === 0) {
                    DB::table($table)->where('id', $row->id)->update(['user_id' => $userId]);

                    continue;
                }

                $copy = (array) $row;
                unset($copy['id']);
                $copy['user_id'] = $userId;

                // Kontakte müssen auf die Firma desselben Benutzers zeigen
                if ($table === 'contacts') {
                    $copy['company_id'] = DB::table('applications')
                        ->where($column, $row->id)->where('user_id', $userId)->value('company_id');
                }

                $newId = DB::table($table)->insertGetId($copy);

                DB::table('applications')->where($column, $row->id)->where('user_id', $userId)->update([$column => $newId]);
            }
        }
    }
};
