<?php

namespace App\Console\Commands;

use App\Services\Ghl\GhlClient;
use Illuminate\Console\Command;
use Throwable;

class GhlTest extends Command
{
    protected $signature = 'ghl:test {--keep : Do not delete the test contact afterwards}';
    protected $description = 'Check the GHL token and location, and create/update a clearly labelled test contact';

    public function handle(GhlClient $ghl): int
    {
        if (! GhlClient::enabled()) {
            $this->warn('GHL is OFF: GHL_API_TOKEN or GHL_LOCATION_ID is empty in .env.');

            return self::FAILURE;
        }

        try {
            $loc = $ghl->checkLocation();
            $this->info('Token OK. Location: '.($loc['name'] ?? $ghl->locationId()));

            $result = $ghl->upsert([
                'firstName' => 'ZZ TEST', 'lastName' => 'Do Not Contact',
                'email' => 'ghl-test+'.config('app.env').'@example.invalid',
                'tags' => ['api test'], 'source' => 'ghl:test command',
            ]);
            $id = $result['contact']['id'] ?? null;
            $this->info('Test contact upserted: '.$id);

            if ($id && ! $this->option('keep')) {
                $ghl->deleteContact($id);
                $this->info('Test contact deleted.');
            }
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
