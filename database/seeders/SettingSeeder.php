<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed default platform settings.
     */
    public function run(): void
    {
        $defaults = [
            'site_name' => 'FoodExpress',
            'contact_email' => 'support@foodexpress.test',
            'contact_phone' => '023 880 999',
            'default_delivery_fee' => '2.00',
            'currency_symbol' => '$',
            'qr_payment_account_name' => 'FoodExpress Co., Ltd',
            'qr_payment_account_number' => '000 123 456',
        ];

        foreach ($defaults as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
