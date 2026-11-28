<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@medroyalecar.ma'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin12345!'),
            ]
        );

        Setting::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'MED ROYALE CAR',
                'phone' => '+212 6 00 00 00 00',
                'email' => 'contact@medroyalecar.ma',
                'address' => 'المغرب',
                'whatsapp' => '212600000000',
                'hero_title' => 'تجربة كراء سيارات فاخرة وعملية بأفضل الأسعار',
                'hero_subtitle' => 'اختر سيارتك المناسبة واحجز بسهولة مع تأكيد سريع وموثوق',
                'about_text' => 'نقدم خدمات كراء السيارات بمعايير جودة عالية وصيانة دورية منتظمة.',
            ]
        );

        $categories = [
            ['name' => 'Sport', 'slug' => 'sport'],
            ['name' => 'SUV', 'slug' => 'suv'],
            ['name' => 'Sedan', 'slug' => 'sedan'],
            ['name' => 'Economy', 'slug' => 'economy'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = CarCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name']]
            );
        }

        $cars = [
            [
                'category_id' => $catModels['suv']->id,
                'name' => 'Range Rover Evoque',
                'slug' => 'range-rover-evoque',
                'brand' => 'Land Rover',
                'model' => 'Evoque',
                'year' => 2024,
                'description' => 'سيارة SUV عصرية تجمع بين الفخامة والراحة في المدينة والطرق السريعة.',
                'fuel_type' => 'Diesel',
                'horsepower' => 180,
                'transmission' => 'Automatique',
                'seats' => 5,
                'doors' => 5,
                'features' => ['تكييف هوائي', 'بلوتوث', 'شاشة لمس', 'كاميرا خلفية'],
                'daily_price' => 850.00,
                'main_image' => 'cars/default-suv.jpg',
                'status' => 'available',
            ],
            [
                'category_id' => $catModels['economy']->id,
                'name' => 'Dacia Logan',
                'slug' => 'dacia-logan',
                'brand' => 'Dacia',
                'model' => 'Logan',
                'year' => 2024,
                'description' => 'خيار اقتصادي ومريح للتنقل اليومي والرحلات الطويلة باستهلاك منخفض للوقود.',
                'fuel_type' => 'Diesel',
                'horsepower' => 100,
                'transmission' => 'Manuel',
                'seats' => 5,
                'doors' => 4,
                'features' => ['تكييف هوائي', 'بلوتوث', 'مثبت سرعة'],
                'daily_price' => 280.00,
                'main_image' => 'cars/default-economy.jpg',
                'status' => 'available',
            ],
        ];

        foreach ($cars as $car) {
            Car::firstOrCreate(
                ['slug' => $car['slug']],
                $car
            );
        }
    }
}