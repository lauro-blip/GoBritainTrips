<?php

namespace App\Console\Commands;

use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Console\Command;
use Throwable;

class GhlSetup extends Command
{
    protected $signature = 'ghl:setup';
    protected $description = 'Create every GoHighLevel custom field this site writes (skips ones that already exist; safe to re-run)';

    public function handle(GhlClient $ghl): int
    {
        if (! GhlClient::enabled()) {
            $this->error('Set the token and Location ID in Admin > GoHighLevel (or GHL_API_TOKEN and GHL_LOCATION_ID in .env) first.');

            return self::FAILURE;
        }

        try {
            $existing = $ghl->fieldIds(true);
            $this->line('Found '.count($existing).' existing contact custom fields in GHL.');

            $created = $skipped = 0;
            foreach (GhlFields::all() as $name => $type) {
                if (isset($existing[$name])) {
                    $skipped++;

                    continue;
                }
                $ghl->createField($name, $type);
                $this->info("  created: {$name} ({$type})");
                $created++;
            }
            $ghl->fieldIds(true); // refresh cache
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            $this->line('Check the token scopes: contacts.readonly, contacts.write, locations/customFields.readonly, locations/customFields.write.');

            return self::FAILURE;
        }

        $this->newLine();
        $this->info("Done. Created {$created}, already existed {$skipped}.");
        $this->line('Tip: in GHL you may move these fields into folders, but do NOT rename them.');

        return self::SUCCESS;
    }
}
