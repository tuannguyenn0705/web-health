<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Text columns that may hold the legacy brand name or legacy palette hex codes inside stored HTML.
     *
     * @var array<string, list<string>>
     */
    private array $columns = [
        'posts' => ['title', 'excerpt', 'content', 'reviewer_credentials', 'key_takeaways', 'clinical_references', 'promo_card'],
        'pages' => ['title', 'content', 'meta_title', 'meta_description'],
        'settings' => ['value'],
        'deals' => ['title', 'description', 'badge_text', 'sub_badge_text', 'button_text', 'dosage_summary', 'certification_badge', 'affiliate_url', 'coupon_code'],
        'ingredients' => ['summary', 'mechanism_of_action', 'synergies', 'cautions_interactions', 'optimal_timing'],
        'categories' => ['description'],
    ];

    /**
     * Legacy terracotta / forest palette mapped onto the Halewell clinical teal palette.
     *
     * @var array<string, string>
     */
    private array $palette = [
        '0E2A1F' => '0C2B2E', '163D2E' => '12393B', 'DFEAE2' => 'DCE8E6', '5C6F66' => '5B7472',
        'EEF4F0' => 'EDF7F4', '1B6B50' => '0A6E63', 'F7F9F7' => 'F6FAF9', 'C85A32' => '0F8B7D',
        '18221F' => '0C2B2E', '2D3B36' => '2A4446', 'E6E4DD' => 'E3ECEA', 'B8334A' => '1F6FA8',
        '182742' => '123A52', 'FBF6EE' => 'EFF7F5', '24302C' => '203B3D', 'FCD34D' => '7FE0CF',
        'F59E0B' => '5CC9B6', 'D97706' => '0A6E63', 'FEF6E6' => 'EAF7F4', '9A5B0A' => '0A6E63',
        'F9F8F5' => 'F6FAF9', 'E4D5BE' => 'CFE3DF', '28406E' => '1F5C8A', 'FDF2EC' => 'E8F6F3',
        'F3DFB6' => 'C9E8E1', 'C81E3A' => 'D9465A', '0F6A7B' => '1F6FA8', 'FDF8F4' => 'F3FAF8',
        'F0EEE8' => 'EAF1F0', 'B84A24' => '0A6E63', 'A32940' => 'B23A4A', 'F4D7C8' => 'C3E6DF',
        'EFE3D0' => 'DCEBE8', 'EA580C' => '0F8B7D', 'E8DFD1' => 'D5E5E2', 'B4690E' => '0A6E63',
        '121D2B' => '0B2427', 'FDBA8C' => '9ADCCF', 'F2EFE9' => 'EEF4F3', 'E7CFC0' => 'CBE4DF',
        '3B5BA5' => '2A6FB5', '0E5E6F' => '1F5C8A', '0E1826' => '0A2326', '08101A' => '061A1D',
        'FFEDD5' => 'DDF2EE', 'ECE0CC' => 'D8E9E6', 'C2410C' => '0A6E63', '0D1622' => '0A2326',
        '0B1624' => '0A2326', '0B1420' => '08201F', 'FFFDF9' => 'FAFDFC', 'FFF7ED' => 'F0FAF8',
        'FED7AA' => 'BFE6DE', 'FB923C' => '3DB5A3', 'FDE68A' => 'BDEFE5', '0B1320' => '082326',
        '1E2D45' => '123D40', 'EDE2D0' => 'D8E9E6', 'EEDBC8' => 'CFE6E1', 'A94824' => '0A6E63',
        '1E3358' => '12454A', '122038' => '0A2C30',
    ];

    /**
     * Rewrite stored content so the live database matches the Halewell Health rebrand.
     */
    public function up(): void
    {
        $replacements = $this->replacements();

        foreach ($this->columns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existingColumns = array_values(array_filter($columns, fn (string $column): bool => Schema::hasColumn($table, $column)));

            if ($existingColumns === []) {
                continue;
            }

            DB::table($table)->select(['id', ...$existingColumns])->orderBy('id')->chunkById(100, function ($rows) use ($table, $existingColumns, $replacements): void {
                foreach ($rows as $row) {
                    $changes = [];

                    foreach ($existingColumns as $column) {
                        if (! is_string($row->{$column}) || $row->{$column} === '') {
                            continue;
                        }

                        $updated = strtr($row->{$column}, $replacements);

                        if ($updated !== $row->{$column}) {
                            $changes[$column] = $updated;
                        }
                    }

                    if ($changes !== []) {
                        DB::table($table)->where('id', $row->id)->update($changes);
                    }
                }
            });
        }

        $this->moveUserEmailsToNewDomain();
    }

    /**
     * Move staff accounts from @vitalisjournal.org to @halewell.net, skipping any address already taken.
     */
    private function moveUserEmailsToNewDomain(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        DB::table('users')->where('email', 'like', '%@vitalisjournal.org')->get(['id', 'email'])->each(function (object $user): void {
            $newEmail = str_replace('@vitalisjournal.org', '@halewell.net', $user->email);

            if (DB::table('users')->where('email', $newEmail)->doesntExist()) {
                DB::table('users')->where('id', $user->id)->update(['email' => $newEmail]);
            }
        });
    }

    /**
     * The rebrand is a one-way content rewrite.
     */
    public function down(): void
    {
        //
    }

    /**
     * Build the full case-sensitive replacement table (brand names, domain, sample referral codes and hex codes).
     *
     * @return array<string, string>
     */
    private function replacements(): array
    {
        $replacements = [
            'Vitalis Journal' => 'Halewell Health',
            'VITALIS JOURNAL' => 'HALEWELL HEALTH',
            'Vitalis' => 'Halewell',
            'VITALIS' => 'HALEWELL',
            'vitalisjournal.org' => 'halewell.net',
            'vitalisjournal' => 'halewell',
        ];

        foreach ($this->palette as $legacy => $current) {
            $replacements['#'.$legacy] = '#'.$current;
            $replacements['#'.strtolower($legacy)] = '#'.$current;
        }

        return $replacements;
    }
};
