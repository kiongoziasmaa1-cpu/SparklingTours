<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'phone' => '+255776567456',
            'whatsapp' => '+255776567456',
            'social_twitter' => 'https://www.x.com/esparklintoursandsafaris',
            'social_facebook' => 'https://www.facebook.com/esparklintoursandsafaris',
            'social_instagram' => 'https://www.instagram.com/esparklintoursandsafaris',
        ] as $key => $value) {
            DB::table('site_settings')->updateOrInsert(['key' => $key], ['value' => $value]);
        }
    }

    public function down(): void
    {
    }
};
