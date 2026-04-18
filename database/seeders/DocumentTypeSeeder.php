<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentType;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $documentTypes = [
            ['name' => 'Transcript of Records', 'fee' => 100, 'requires_image' => true],
            ['name' => 'Diploma', 'fee' => 200, 'requires_image' => false],
            ['name' => 'Certificate of Enrollment', 'fee' => 50, 'requires_image' => true],
            ['name' => 'Certificate of Graduation', 'fee' => 80, 'requires_image' => false],
        ];

        foreach ($documentTypes as $documentType) {
            DocumentType::updateOrCreate(
                ['name' => $documentType['name']],
                [
                    'fee' => $documentType['fee'],
                    'requires_image' => $documentType['requires_image'],
                ]
            );
        }
    }
}
