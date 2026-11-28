<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarCategory;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::firstOrCreate(['id' => 1]);

        $categories = CarCategory::withCount('cars')->get();

        $featuredCars = Car::with('category')
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            ['value' => 500, 'suffix' => '+', 'label' => 'عميل سعيد', 'sub' => 'وثقوا بنا في رحلاتهم'],
            ['value' => max(180, Car::count()), 'suffix' => '+', 'label' => 'سيارة متوفرة', 'sub' => 'تشكيلة 2027 متجددة'],
            ['value' => 24, 'suffix' => '/7', 'label' => 'خدمة العملاء', 'sub' => 'دعم متواصل دائما'],
            ['value' => 10, 'suffix' => '+', 'label' => 'سنوات الخبرة', 'sub' => 'منذ 2017 في المغرب'],
        ];

        $brands = [
            ['name' => 'BMW', 'sub' => 'M • Series • X', 'tagline' => 'BMW M POWER', 'desc' => 'قوة وأداء', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/f/f4/BMW_logo_%28gray%29.svg'],
            ['name' => 'Mercedes', 'sub' => 'AMG • S-Class', 'tagline' => 'MERCEDES-AMG', 'desc' => 'فخامة ألمانية', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/90/Mercedes-Logo.svg'],
            ['name' => 'Audi', 'sub' => 'RS • Q • A', 'tagline' => 'AUDI SPORT', 'desc' => 'تكنولوجيا quattro', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/9/92/Audi-Logo_2016.svg'],
            ['name' => 'Porsche', 'sub' => '911 • Cayenne', 'tagline' => 'PORSCHE 911', 'desc' => 'أسطورة رياضية', 'logo' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDsfoVVWeEaTOUR_AMc8eyXbDiQPPyksHJjUD2W3nz-w&s=10'],
            ['name' => 'Range Rover', 'sub' => 'Vogue • Sport', 'tagline' => 'RANGE ROVER', 'desc' => 'فخامة بريطانية', 'logo' => 'https://upload.wikimedia.org/wikipedia/en/9/9f/Land_Rover_logo_black.svg'],
            ['name' => 'Volkswagen', 'sub' => 'Golf • Tiguan', 'tagline' => 'VOLKSWAGEN', 'desc' => 'اعتمادية وأناقة', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/6/6d/Volkswagen_logo_2019.svg'],
            ['name' => 'Cupra', 'sub' => 'Formentor • Leon', 'tagline' => 'CUPRA', 'desc' => 'روح شبابية رياضية', 'logo' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT7is-PSN6_VQqHAcEO5eC88Jk8sKI_pdfHu9er8W3T_g&s=10'],
        ];

        $services = [
            ['num' => '01', 'title' => 'سيارات فاخرة', 'desc' => 'أحدث السيارات بأفضل المواصفات العالمية - صيانة دورية وحالة وكالة في كل مرة تستلم فيها سيارتك.', 'tag' => '180 سيارة • 2027'],
            ['num' => '02', 'title' => 'تأمين شامل', 'desc' => 'ضمان الحماية والراحة طوال مدة الإيجار - سوق وأنت مرتاح البال، حنا مكلفين بكلشي.', 'tag' => 'حماية 100%'],
            ['num' => '03', 'title' => 'حجز سريع', 'desc' => 'خطوات بسيطة للحصول على السيارة فورا - اختار، احجز، واستلم. بلا أوراق كثيرة وبلا انتظار.', 'tag' => 'في 2 دقائق'],
            ['num' => '04', 'title' => 'خدمة التوصيل', 'desc' => 'توصيل السيارة لأي مدينة داخل المغرب - وللمطار والفندق ديالك.', 'tag' => 'كل المدن'],
            ['num' => '05', 'title' => 'دعم متواصل 24/7', 'desc' => 'فريقنا معاك في أي وقت - قبل الحجز، أثناء الرحلة، وبعد التسليم. مكالمة وحدة كافية.', 'tag' => '24 ساعة / 7 أيام'],
            ['num' => '06', 'title' => 'أسعار شفافة', 'desc' => 'بلا مصاريف مخبية وبلا مفاجآت - السعر لي كتشوفو هو السعر لي كتخلصو. واضح من الأول.', 'tag' => 'بلا مصاريف خفية'],
        ];

        $reviews = [
            ['initial' => 'م', 'text' => 'خدمة ممتازة وسيارات نظيفة وفاخرة. تجربة رائعة وسأقوم بالحجز مرة أخرى. التوصيل كان في الوقت بالضبط.', 'name' => 'محمد', 'city' => 'الدار البيضاء • Mercedes C-Class'],
            ['initial' => 'س', 'text' => 'أفضل شركة لتأجير السيارات، تعامل راقٍ وأسعار مناسبة. حجزت في 2 دقائق واستلمت سيارة بحالة وكالة.', 'name' => 'سارة', 'city' => 'طنجة • Range Rover'],
            ['initial' => 'ي', 'text' => 'استلمت السيارة في الوقت المحدد وكانت بحالة ممتازة. الفريق كان معايا في الواتساب من الأول حتى التسليم.', 'name' => 'يوسف', 'city' => 'الناظور • BMW M4'],
        ];

        $faqs = [
            ['q' => 'ما هي الوثائق المطلوبة للحجز ؟', 'a' => 'بطاقة الهوية ورخصة السياقة السارية. فقط - كتصيفطهم لينا ف واتساب وكنكملو ليك الحجز في 2 دقائق.', 'highlight' => null],
            ['q' => 'هل التأمين مشمول ؟', 'a' => 'نعم، جميع السيارات تشمل تأميناً شاملاً. سوق وأنت مرتاح البال - حنا مكلفين بكلشي طوال مدة الإيجار.', 'highlight' => null],
            ['q' => 'هل يمكن توصيل السيارة ؟', 'a' => 'نعم، نوفر خدمة التوصيل لأي مدينة داخل المغرب - للمطار، للفندق، وللدار ديالك.', 'highlight' => null],
            ['q' => 'كيفاش كنخلص ؟ واش التسبيق ضروري ؟', 'a' => 'باش نرسلو ليك السيارة ونحجزوها بإسمك، خاصك تصيفط تسبيق. التسبيق كيتنقص من المبلغ الإجمالي، والباقي كتخلصو عند التسليم. طرق الدفع: تحويل بنكي أو كاش. السعر لي كتشوفو هو السعر لي كتخلصو - بلا مصاريف مخبية.', 'highlight' => 'نعم، التسبيق ضروري لتأكيد الحجز.'],
        ];

        return view('pages.home', compact(
            'settings',
            'categories',
            'featuredCars',
            'stats',
            'brands',
            'services',
            'reviews',
            'faqs'
        ));
    }
}