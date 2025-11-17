<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provider;
use App\Models\ProviderDocument;

class ProviderDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $providers = Provider::all();

        foreach ($providers as $provider) {
            // ننشئ لكل مزود 2 مستند تجريبي
            ProviderDocument::create([
                'provider_id' => $provider->id,
                'document_type' => 'id',
                'file_path' => 'documents/'.$provider->id.'/id_sample.pdf',
            ]);

            ProviderDocument::create([
                'provider_id' => $provider->id,
                'document_type' => 'license',
                'file_path' => 'documents/'.$provider->id.'/license_sample.pdf',
            ]);
        }
    }
}
