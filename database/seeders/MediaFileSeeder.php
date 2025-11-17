<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MediaFile;
use App\Models\User;

class MediaFileSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            MediaFile::create([
                'file_name' => 'Sample File for ' . $user->name,
                'path' => 'uploads/sample-file.txt',
                'type' => 'document',
                'disk' => 'local',
                'uploaded_by' => $user->id,
            ]);
        }
    }
}
