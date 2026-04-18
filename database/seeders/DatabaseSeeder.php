<?php

namespace Database\Seeders;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            DocumentTypeSeeder::class,
        ]);

        $users = [
            [
                'name' => 'System Administrator',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Records Staff One',
                'email' => 'staff1@example.com',
                'role' => 'staff',
            ],
            [
                'name' => 'Records Staff Two',
                'email' => 'staff2@example.com',
                'role' => 'staff',
            ],
            [
                'name' => 'Student One',
                'email' => 'student1@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Student Two',
                'email' => 'student2@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Student Three',
                'email' => 'student3@example.com',
                'role' => 'student',
            ],
        ];

        foreach ($users as $seededUser) {
            $user = User::updateOrCreate(
                ['email' => $seededUser['email']],
                [
                    'name' => $seededUser['name'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]
            );

            $user->syncRoles([$seededUser['role']]);
        }

        $this->seedDocumentRequests();
    }

    private function seedDocumentRequests(): void
    {
        $students = User::query()
            ->whereIn('email', [
                'student1@example.com',
                'student2@example.com',
                'student3@example.com',
            ])
            ->get()
            ->keyBy('email');

        $documentTypes = DocumentType::query()->pluck('id', 'name');

        $requests = [
            [
                'reference_number' => 'DR-SEED0001',
                'student_email' => 'student1@example.com',
                'document_type' => 'Transcript of Records',
                'purpose' => 'Scholarship renewal requirements',
                'status' => 'pending',
                'admin_remarks' => null,
                'created_at' => Carbon::now()->subDays(9),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0002',
                'student_email' => 'student1@example.com',
                'document_type' => 'Certificate of Enrollment',
                'purpose' => 'Internship application submission',
                'status' => 'processing',
                'admin_remarks' => 'Queued for records verification.',
                'created_at' => Carbon::now()->subDays(8),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0003',
                'student_email' => 'student1@example.com',
                'document_type' => 'Certificate of Graduation',
                'purpose' => 'Board examination requirements',
                'status' => 'completed',
                'admin_remarks' => 'Ready for release at the registrar window.',
                'created_at' => Carbon::now()->subDays(16),
                'processed_at' => Carbon::now()->subDays(12),
            ],
            [
                'reference_number' => 'DR-SEED0004',
                'student_email' => 'student2@example.com',
                'document_type' => 'Diploma',
                'purpose' => 'Employment onboarding documents',
                'status' => 'completed',
                'admin_remarks' => 'Authenticated copy issued.',
                'created_at' => Carbon::now()->subDays(20),
                'processed_at' => Carbon::now()->subDays(14),
            ],
            [
                'reference_number' => 'DR-SEED0005',
                'student_email' => 'student2@example.com',
                'document_type' => 'Transcript of Records',
                'purpose' => 'Graduate school application',
                'status' => 'rejected',
                'admin_remarks' => 'Please settle the outstanding clearance requirement.',
                'created_at' => Carbon::now()->subDays(11),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0006',
                'student_email' => 'student2@example.com',
                'document_type' => 'Certificate of Enrollment',
                'purpose' => 'Visa supporting document',
                'status' => 'pending',
                'admin_remarks' => null,
                'created_at' => Carbon::now()->subDays(4),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0007',
                'student_email' => 'student3@example.com',
                'document_type' => 'Certificate of Graduation',
                'purpose' => 'PRC documentary requirement',
                'status' => 'processing',
                'admin_remarks' => 'Awaiting final document printing.',
                'created_at' => Carbon::now()->subDays(6),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0008',
                'student_email' => 'student3@example.com',
                'document_type' => 'Diploma',
                'purpose' => 'Personal archive copy',
                'status' => 'pending',
                'admin_remarks' => null,
                'created_at' => Carbon::now()->subDays(3),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0009',
                'student_email' => 'student3@example.com',
                'document_type' => 'Transcript of Records',
                'purpose' => 'Transfer credential processing',
                'status' => 'completed',
                'admin_remarks' => 'Claimed by student representative.',
                'created_at' => Carbon::now()->subDays(24),
                'processed_at' => Carbon::now()->subDays(18),
            ],
            [
                'reference_number' => 'DR-SEED0010',
                'student_email' => 'student1@example.com',
                'document_type' => 'Certificate of Enrollment',
                'purpose' => 'Student assistantship renewal',
                'status' => 'completed',
                'admin_remarks' => 'Released through front desk.',
                'created_at' => Carbon::now()->subDays(28),
                'processed_at' => Carbon::now()->subDays(26),
            ],
            [
                'reference_number' => 'DR-SEED0011',
                'student_email' => 'student2@example.com',
                'document_type' => 'Certificate of Graduation',
                'purpose' => 'Civil service application',
                'status' => 'processing',
                'admin_remarks' => 'Pending registrar approval.',
                'created_at' => Carbon::now()->subDays(5),
                'processed_at' => null,
            ],
            [
                'reference_number' => 'DR-SEED0012',
                'student_email' => 'student3@example.com',
                'document_type' => 'Transcript of Records',
                'purpose' => 'Scholarship sponsorship follow-up',
                'status' => 'rejected',
                'admin_remarks' => 'Upload was incomplete. Resubmit with complete attachment.',
                'created_at' => Carbon::now()->subDays(7),
                'processed_at' => null,
            ],
        ];

        $rows = collect($requests)->map(function (array $request) use ($students, $documentTypes) {
            $createdAt = $request['created_at'];
            $processedAt = $request['processed_at'];

            return [
                'reference_number' => $request['reference_number'],
                'user_id' => $students[$request['student_email']]->id,
                'document_type_id' => $documentTypes[$request['document_type']],
                'purpose' => $request['purpose'],
                'status' => $request['status'],
                'image_path' => null,
                'admin_remarks' => $request['admin_remarks'],
                'processed_at' => $processedAt,
                'created_at' => $createdAt,
                'updated_at' => $processedAt ?? $createdAt,
            ];
        })->all();

        DocumentRequest::query()->upsert(
            $rows,
            ['reference_number'],
            [
                'user_id',
                'document_type_id',
                'purpose',
                'status',
                'image_path',
                'admin_remarks',
                'processed_at',
                'created_at',
                'updated_at',
            ]
        );
    }
}
