<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'John Smith',      'address' => '123 Main Street',    'city' => 'New York',    'phone' => '212-555-0101', 'postbox' => '10001', 'region' => 'NY', 'company' => 'Acme Corp',       'contact_email' => 'john@acme.com'],
            ['name' => 'Jane Doe',        'address' => '456 Oak Avenue',    'city' => 'Los Angeles', 'phone' => '310-555-0202', 'postbox' => '90001', 'region' => 'CA', 'company' => 'Globex Inc',      'contact_email' => 'jane@globex.com'],
            ['name' => 'Bob Johnson',     'address' => '789 Pine Road',     'city' => 'Chicago',     'phone' => '312-555-0303', 'postbox' => '60601', 'region' => 'IL', 'company' => 'Initech',        'contact_email' => 'bob@initech.com'],
            ['name' => 'Alice Williams',  'address' => '321 Elm Street',    'city' => 'Houston',     'phone' => '713-555-0404', 'postbox' => '77001', 'region' => 'TX', 'company' => 'Umbrella Corp',   'contact_email' => 'alice@umbrella.com'],
            ['name' => 'Charlie Brown',   'address' => '654 Maple Drive',   'city' => 'Phoenix',     'phone' => '602-555-0505', 'postbox' => '85001', 'region' => 'AZ', 'company' => 'Hooli',           'contact_email' => 'charlie@hooli.com'],
            ['name' => 'Diana Prince',    'address' => '987 Cedar Lane',    'city' => 'Philadelphia','phone' => '215-555-0606', 'postbox' => '19101', 'region' => 'PA', 'company' => 'Wayne Enterprises','contact_email' => 'diana@wayne.com'],
            ['name' => 'Edward Norton',   'address' => '147 Birch Blvd',    'city' => 'San Antonio', 'phone' => '210-555-0707', 'postbox' => '78201', 'region' => 'TX', 'company' => 'Cyberdyne',      'contact_email' => 'edward@cyberdyne.com'],
            ['name' => 'Fiona Apple',     'address' => '258 Walnut Court',  'city' => 'San Diego',   'phone' => '619-555-0808', 'postbox' => '92101', 'region' => 'CA', 'company' => 'Stark Industries','contact_email' => 'fiona@stark.com'],
            ['name' => 'George Lucas',    'address' => '369 Cherry Ave',    'city' => 'Dallas',      'phone' => '214-555-0909', 'postbox' => '75201', 'region' => 'TX', 'company' => 'Oscorp',          'contact_email' => 'george@oscorp.com'],
            ['name' => 'Hannah Montana',  'address' => '741 Spruce Circle', 'city' => 'San Jose',    'phone' => '408-555-1010', 'postbox' => '95101', 'region' => 'CA', 'company' => 'Massive Dynamic', 'contact_email' => 'hannah@massive.com'],
            ['name' => 'Ivan Petrov',     'address' => '852 Ash Street',    'city' => 'Austin',      'phone' => '512-555-1111', 'postbox' => '73301', 'region' => 'TX', 'company' => 'Soylent Corp',    'contact_email' => 'ivan@soylent.com'],
            ['name' => 'Julia Roberts',   'address' => '963 Poplar Way',    'city' => 'Jacksonville','phone' => '904-555-1212', 'postbox' => '32099', 'region' => 'FL', 'company' => 'Wonka Industries', 'contact_email' => 'julia@wonka.com'],
            ['name' => 'Kevin Hart',      'address' => '159 Willow Path',   'city' => 'Fort Worth',  'phone' => '817-555-1313', 'postbox' => '76101', 'region' => 'TX', 'company' => 'LexCorp',         'contact_email' => 'kevin@lexcorp.com'],
            ['name' => 'Lisa Simpson',    'address' => '742 Evergreen Ter', 'city' => 'Columbus',    'phone' => '614-555-1414', 'postbox' => '43201', 'region' => 'OH', 'company' => 'Springfield Power','contact_email' => 'lisa@sprinfield.com'],
            ['name' => 'Michael Jordan',  'address' => '23 Basketball Ct',  'city' => 'Charlotte',   'phone' => '704-555-1515', 'postbox' => '28201', 'region' => 'NC', 'company' => 'Air Jordan Inc',   'contact_email' => 'michael@airjordan.com'],
        ];

        foreach ($customers as $data) {
            Customer::create($data);
        }
    }
}
