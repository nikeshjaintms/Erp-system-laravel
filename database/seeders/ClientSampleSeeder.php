<?php

namespace Database\Seeders;

use App\Models\clients;
use Illuminate\Database\Seeder;

class ClientSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            'Larsen & Toubro Heavy Eng',
            'Reliance Infrastructure',
            'Adani Green Energy Ltd',
            'Tata Steel Projects Corp',
            'Bharat Petroleum Corp',
            'Godrej Heavy Engineering',
            'Mahindra & Mahindra Plant',
            'JSW Steel Manufacturing',
            'Ultratech Cement Facility',
            'Hindalco Industrial Hub',
            'BHEL Power Sector',
            'Siemens India Automation',
            'ABB India Engineering',
            'Thermax Boilers Unit',
            'Kirloskar Brothers Pump',
        ];

        foreach ($companies as $idx => $company) {
            $num = $idx + 1;
            clients::firstOrCreate(
                ['email' => 'contact.client'.$num.'@industry.com'],
                [
                    'client_code' => 'CL-'.str_pad((string) $num, 4, '0', STR_PAD_LEFT),
                    'name' => $company,
                    'phone' => '98'.str_pad((string) (10000000 + $num), 8, '0', STR_PAD_LEFT),
                    'gst_number' => '27AAAC'.str_pad((string) $num, 4, '0', STR_PAD_LEFT).'A1Z5',
                    'site_address' => 'Plot '.$num.', Industrial MIDC Phase 2',
                    'permanent_address' => 'Corporate Tower #'.$num.', Business Park',
                ]
            );
        }
    }
}
