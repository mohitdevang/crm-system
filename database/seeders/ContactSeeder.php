<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\CustomField;
use App\Models\ContactCustomField;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Custom Fields first
        $customFields = [
            [
                'field_name' => 'birthday',
                'field_label' => 'Birthday',
                'field_type' => 'date',
                'is_required' => false,
            ],
            [
                'field_name' => 'company_name',
                'field_label' => 'Company Name',
                'field_type' => 'text',
                'is_required' => false,
            ],
            [
                'field_name' => 'address',
                'field_label' => 'Address',
                'field_type' => 'textarea',
                'is_required' => false,
            ],
            [
                'field_name' => 'website',
                'field_label' => 'Website',
                'field_type' => 'text',
                'is_required' => false,
            ],
            [
                'field_name' => 'notes',
                'field_label' => 'Notes',
                'field_type' => 'textarea',
                'is_required' => false,
            ],
        ];

        $createdCustomFields = [];
        foreach ($customFields as $field) {
            $createdCustomFields[$field['field_name']] = CustomField::create($field);
        }

        // Create Contacts with dummy data
        $contacts = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1-555-0101',
                'gender' => 'male',
                'custom_fields' => [
                    'birthday' => '1985-05-15',
                    'company_name' => 'Tech Solutions Inc.',
                    'address' => '123 Main Street, New York, NY 10001',
                    'website' => 'https://techsolutions.com',
                ],
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+1-555-0102',
                'gender' => 'female',
                'custom_fields' => [
                    'birthday' => '1990-08-22',
                    'company_name' => 'Design Studio LLC',
                    'address' => '456 Oak Avenue, Los Angeles, CA 90001',
                    'notes' => 'Preferred contact method: Email',
                ],
            ],
            [
                'name' => 'Michael Johnson',
                'email' => 'michael.j@example.com',
                'phone' => '+1-555-0103',
                'gender' => 'male',
                'custom_fields' => [
                    'company_name' => 'Global Enterprises',
                    'website' => 'https://globalent.com',
                    'notes' => 'VIP Client',
                ],
            ],
            [
                'name' => 'Sarah Williams',
                'email' => 'sarah.williams@example.com',
                'phone' => '+1-555-0104',
                'gender' => 'female',
                'custom_fields' => [
                    'birthday' => '1988-12-10',
                    'company_name' => 'Marketing Pro',
                    'address' => '789 Pine Road, Chicago, IL 60601',
                ],
            ],
            [
                'name' => 'David Brown',
                'email' => 'david.brown@example.com',
                'phone' => '+1-555-0105',
                'gender' => 'male',
                'custom_fields' => [
                    'company_name' => 'Finance Corp',
                    'website' => 'https://financecorp.com',
                    'notes' => 'Regular monthly meetings',
                ],
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'phone' => '+1-555-0106',
                'gender' => 'female',
                'custom_fields' => [
                    'birthday' => '1992-03-25',
                    'address' => '321 Elm Street, Houston, TX 77001',
                    'notes' => 'New client, follow up needed',
                ],
            ],
            [
                'name' => 'Robert Wilson',
                'email' => 'robert.wilson@example.com',
                'phone' => '+1-555-0107',
                'gender' => 'male',
                'custom_fields' => [
                    'company_name' => 'Innovation Labs',
                    'website' => 'https://innovationlabs.com',
                    'address' => '654 Maple Drive, Phoenix, AZ 85001',
                ],
            ],
            [
                'name' => 'Lisa Anderson',
                'email' => 'lisa.anderson@example.com',
                'phone' => '+1-555-0108',
                'gender' => 'female',
                'custom_fields' => [
                    'birthday' => '1987-07-18',
                    'company_name' => 'Creative Agency',
                    'notes' => 'Interested in premium package',
                ],
            ],
            [
                'name' => 'James Taylor',
                'email' => 'james.taylor@example.com',
                'phone' => '+1-555-0109',
                'gender' => 'male',
                'custom_fields' => [
                    'company_name' => 'Software Solutions',
                    'website' => 'https://softwaresolutions.com',
                    'address' => '987 Cedar Lane, Philadelphia, PA 19101',
                    'notes' => 'Technical lead',
                ],
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'maria.garcia@example.com',
                'phone' => '+1-555-0110',
                'gender' => 'female',
                'custom_fields' => [
                    'birthday' => '1991-11-30',
                    'company_name' => 'Consulting Group',
                    'address' => '147 Birch Boulevard, San Antonio, TX 78201',
                ],
            ],
        ];

        foreach ($contacts as $contactData) {
            $customFieldsData = $contactData['custom_fields'] ?? [];
            unset($contactData['custom_fields']);

            $contact = Contact::create($contactData);

            // Add custom fields to contact
            foreach ($customFieldsData as $fieldName => $value) {
                if (isset($createdCustomFields[$fieldName]) && $value) {
                    ContactCustomField::create([
                        'contact_id' => $contact->id,
                        'custom_field_id' => $createdCustomFields[$fieldName]->id,
                        'field_value' => $value,
                    ]);
                }
            }
        }

        $this->command->info('Created ' . count($contacts) . ' contacts with custom fields!');
    }
}

