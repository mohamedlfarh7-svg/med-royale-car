@extends('layouts.app')

@section('title', $car->name . ' | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))
@section('meta_description', \Illuminate\Support\Str::limit($car->description ?? ($car->brand . ' ' . $car->model . ' ' . $car->year), 155))

@php
    $todayStr = \Carbon\Carbon::now(config('app.timezone'))->toDateString();

    $blockedRanges = ($car->unavailabilities ?? collect())->map(function ($u) {
        return [
            'start' => \Carbon\Carbon::parse($u->start_date)->format('Y-m-d'),
            'end' => \Carbon\Carbon::parse($u->end_date)->format('Y-m-d'),
            'start_display' => \Carbon\Carbon::parse($u->start_date)->format('d/m/Y'),
            'end_display' => \Carbon\Carbon::parse($u->end_date)->format('d/m/Y'),
            'reason' => (string) ($u->reason ?? 'غير متاحة'),
        ];
    })->values();

    $activeTodayRange = $blockedRanges->first(function ($r) use ($todayStr) {
        return $todayStr >= $r['start'] && $todayStr <= $r['end'];
    });

    $isCarCurrentlyAvailable = ($car->status === 'available') && is_null($activeTodayRange);
@endphp

@push('schema')
@php
    $carSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Car',
        'name' => $car->name,
        'brand' => ['@type' => 'Brand', 'name' => $car->brand],
        'model' => $car->model,
        'vehicleModelDate' => (string) $car->year,
        'fuelType' => $car->fuel_type,
        'vehicleTransmission' => $car->transmission,
        'seatingCapacity' => $car->seats,
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'MAD',
            'price' => (float) $car->daily_price,
            'availability' => $isCarCurrentlyAvailable ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
    ];
@endphp
<script type="application/ld+json">
    {!! json_encode($carSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
<div class="w-[85%] max-w-7xl mx-auto pt-28 sm:pt-32 pb-16">
    <!-- Breadcrumb -->
    <div class="mb-6 text-xs sm:text-sm text-zinc-400 flex flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#E8C87A] transition">الرئيسية</a>
        <span class="text-zinc-600">/</span>
        <a href="{{ route('cars.index') }}" class="hover:text-[#E8C87A] transition">الأسطول</a>
        <span class="text-zinc-600">/</span>
        <span class="text-[#F9E8B8] font-semibold">{{ $car->name }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Left / Main Car Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="relative rounded-2xl overflow-hidden bg-[#121216] border border-[#E8C87A]/20 aspect-[16/10] shadow-xl">
                <img src="{{ asset('storage/' . $car->main_image) }}"
                     alt="{{ $car->name }}"
                     class="w-full h-full object-cover"
                     onerror="this.src='https://placehold.co/900x560/121216/E8C87A?text=MED+ROYALE+CAR'">

                <!-- Availability Overlay Badge -->
                <div class="absolute top-4 right-4">
                    @if ($isCarCurrentlyAvailable)
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-950/85 text-emerald-200 border border-emerald-400/50 text-xs font-extrabold backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>متاحة حالياً</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-950/85 text-red-200 border border-red-400/50 text-xs font-extrabold backdrop-blur-sm">
                            <span class="w-2 h-2 rounded-full bg-red-400"></span>
                            <span>غير متاحة حالياً</span>
                        </span>
                    @endif
                </div>
            </div>

            @if ($car->images && $car->images->count())
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                    @foreach ($car->images as $img)
                        <div class="rounded-xl overflow-hidden bg-[#121216] border border-zinc-800 hover:border-[#E8C87A]/40 transition aspect-[16/10]">
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 alt="{{ $car->name }}"
                                 class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="p-6 sm:p-7 rounded-2xl bg-[#121216] border border-zinc-800/90 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-zinc-800">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs text-[#E8C87A] font-bold tracking-wide">{{ $car->category->name ?? '' }}</span>
                            @if ($isCarCurrentlyAvailable)
                                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-200 border border-emerald-400/40 font-bold">
                                    متاحة (Available)
                                </span>
                            @else
                                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-red-500/15 text-red-200 border border-red-400/40 font-bold">
                                    غير متاحة (Unavailable)
                                </span>
                            @endif
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">{{ $car->name }}</h1>
                    </div>
                    <div class="text-left">
                        <div class="text-2xl sm:text-3xl font-black gold">{{ number_format($car->daily_price, 0) }} درهم</div>
                        <div class="text-xs text-zinc-400 mt-0.5">لليوم الواحد</div>
                    </div>
                </div>

                @if ($car->description)
                    <p class="text-zinc-300 text-sm sm:text-base leading-relaxed">{{ $car->description }}</p>
                @endif

                @if ($blockedRanges->count())
                    <div class="p-4 rounded-xl bg-zinc-900/80 border border-zinc-800 space-y-2">
                        <div class="text-xs font-bold text-[#F9E8B8]">فترات محجوزة أو غير متاحة للسيارة:</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($blockedRanges as $range)
                                <span class="px-3 py-1 rounded-lg bg-red-950/50 border border-red-500/35 text-xs text-red-200 font-mono" dir="ltr">
                                    {{ $range['start_display'] }} → {{ $range['end_display'] }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-1 text-sm">
                    <div class="p-3.5 rounded-xl bg-zinc-900/90 border border-zinc-800">
                        <span class="text-xs text-zinc-400 block mb-0.5">ناقل الحركة</span>
                        <span class="font-bold text-white">{{ $car->transmission }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-zinc-900/90 border border-zinc-800">
                        <span class="text-xs text-zinc-400 block mb-0.5">الوقود</span>
                        <span class="font-bold text-white">{{ $car->fuel_type }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-zinc-900/90 border border-zinc-800">
                        <span class="text-xs text-zinc-400 block mb-0.5">القوة</span>
                        <span class="font-bold text-white">{{ $car->horsepower }} HP</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-zinc-900/90 border border-zinc-800">
                        <span class="text-xs text-zinc-400 block mb-0.5">المقاعد</span>
                        <span class="font-bold text-white">{{ $car->seats }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-zinc-900/90 border border-zinc-800">
                        <span class="text-xs text-zinc-400 block mb-0.5">الأبواب</span>
                        <span class="font-bold text-white">{{ $car->doors }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-zinc-900/90 border border-zinc-800">
                        <span class="text-xs text-zinc-400 block mb-0.5">السنة</span>
                        <span class="font-bold text-white">{{ $car->year }}</span>
                    </div>
                </div>

                @if (!empty($car->features))
                    <div class="pt-2">
                        <h2 class="text-sm font-bold text-zinc-200 mb-3">التجهيزات</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($car->features as $feature)
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-zinc-900 border border-[#E8C87A]/25 text-zinc-200">{{ $feature }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right / Booking Form (Step 1) -->
        <div class="lg:col-span-1">
            <form method="POST"
                  action="{{ route('bookings.store') }}"
                  enctype="multipart/form-data"
                  id="bookingForm"
                  class="p-6 rounded-2xl bg-[#121216] border border-[#E8C87A]/35 space-y-4 lg:sticky lg:top-24 shadow-2xl">
                @csrf
                <input type="hidden" name="car_id" value="{{ $car->id }}">

                <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                    <h2 class="text-xl font-black text-white">طلب حجز السيارة</h2>
                    <span class="text-[11px] px-2.5 py-1 rounded-full bg-[#E8C87A]/15 text-[#F9E8B8] border border-[#E8C87A]/30 font-bold">الخطوة 1/2</span>
                </div>

                <!-- Live Availability Status Banner -->
                <div id="availabilityStatusBox"
                     class="p-3 rounded-xl border text-xs font-bold flex items-center gap-2 {{ $isCarCurrentlyAvailable ? 'bg-emerald-950/50 border-emerald-500/40 text-emerald-200' : 'bg-red-950/50 border-red-500/40 text-red-200' }}">
                    <span id="availabilityDot" class="w-2 h-2 rounded-full shrink-0 {{ $isCarCurrentlyAvailable ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                    <span id="availabilityStatusText">
                        @if ($isCarCurrentlyAvailable)
                            السيارة متاحة للحجز — اختر التواريخ للتحقق من الفترة.
                        @elseif ($activeTodayRange)
                            السيارة غير متاحة اليوم ({{ $activeTodayRange['start_display'] }} → {{ $activeTodayRange['end_display'] }}).
                        @else
                            السيارة غير متاحة حالياً.
                        @endif
                    </span>
                </div>

                @if ($errors->any())
                    <div class="p-3 rounded-xl bg-red-950/60 border border-red-500/40 text-xs text-red-200 space-y-1">
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">الاسم الكامل</label>
                    <input type="text"
                           name="customer_name"
                           value="{{ old('customer_name') }}"
                           required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">رقم الهاتف</label>
                    <input type="text"
                           name="customer_phone"
                           value="{{ old('customer_phone') }}"
                           required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">مكان الاستلام (اختياري)</label>
                    <input type="text"
                           name="pickup_location"
                           value="{{ old('pickup_location') }}"
                           placeholder="مثال: المطار أو المدينة"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">تاريخ البداية</label>
                        <input type="date"
                               name="start_date"
                               id="start_date"
                               value="{{ old('start_date') }}"
                               required
                               class="w-full px-3 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">تاريخ النهاية</label>
                        <input type="date"
                               name="end_date"
                               id="end_date"
                               value="{{ old('end_date') }}"
                               required
                               class="w-full px-3 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                    </div>
                </div>

                <p id="dateOverlapError" class="hidden text-xs font-bold text-red-300 bg-red-950/60 border border-red-500/40 p-2.5 rounded-xl"></p>

                <!-- Documents Upload (CIN & Permis) -->
                <div class="p-3.5 rounded-xl bg-zinc-900/70 border border-zinc-800 space-y-3">
                    <div class="text-xs font-bold text-[#F9E8B8]">الوثائق المطلوبة (ملف حجز آمن)</div>

                    <div>
                        <label class="block text-xs text-zinc-400 mb-1 font-semibold">صورة البطاقة الوطنية (CIN)</label>
                        <input type="file"
                               name="cin_image"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               class="w-full text-xs text-zinc-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#E8C87A]/15 file:text-[#F9E8B8] hover:file:bg-[#E8C87A]/25 cursor-pointer">
                    </div>

                    <div>
                        <label class="block text-xs text-zinc-400 mb-1 font-semibold">صورة رخصة السياقة (Permis)</label>
                        <input type="file"
                               name="permis_image"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               class="w-full text-xs text-zinc-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#E8C87A]/15 file:text-[#F9E8B8] hover:file:bg-[#E8C87A]/25 cursor-pointer">
                    </div>
                </div>

                <!-- Summary + Advance / Deposit -->
                <div class="p-4 rounded-xl bg-zinc-900/95 border border-zinc-800 space-y-2.5 text-sm">
                    <div class="flex justify-between text-zinc-400">
                        <span>عدد الأيام:</span>
                        <span id="daysCount" class="font-bold text-white">0</span>
                    </div>
                    <div class="flex justify-between text-zinc-400">
                        <span>السعر اليومي:</span>
                        <span class="text-zinc-200">{{ number_format($car->daily_price, 0) }} درهم</span>
                    </div>
                    <div class="flex justify-between text-zinc-400">
                        <span>المجموع التقديري:</span>
                        <span id="totalPrice" class="font-bold text-white">0 درهم</span>
                    </div>
                    <div class="pt-2.5 border-t border-zinc-800 flex justify-between items-center">
                        <span class="font-bold text-[#F9E8B8]">التسبيق المطلوب (30%):</span>
                        <span id="depositAmount" class="text-lg font-black text-[#E8C87A]">0 درهم</span>
                    </div>
                </div>

                <!-- Deposit Confirmation Box -->
                <div class="p-3.5 rounded-xl bg-amber-500/10 border border-[#E8C87A]/35 space-y-2.5">
                    <p class="text-xs text-zinc-200 leading-relaxed">
                        في الخطوة التالية ستظهر لك معلومات التحويل لإرسال <strong class="text-[#F9E8B8]">التسبيق (30%)</strong> ورفع وصل التحويل لتأكيد الطلب.
                    </p>
                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                        <input type="checkbox"
                               name="deposit_confirmed"
                               id="depositConfirmed"
                               value="1"
                               {{ old('deposit_confirmed') ? 'checked' : '' }}
                               class="mt-0.5 w-4 h-4 rounded accent-[#E8C87A] cursor-pointer">
                        <span class="text-xs font-bold text-[#F9E8B8] leading-snug">
                            أؤكد أنني سأقوم بإرسال التسبيق المطلوب لتثبيت الحجز
                        </span>
                    </label>
                    <p id="depositError" class="hidden text-xs font-bold text-red-400">
                        يرجى تأكيد إرسال التسبيق أولاً قبل إرسال طلب الحجز.
                    </p>
                </div>

                <button type="submit"
                        id="submitBookingBtn"
                        class="w-full py-3.5 rounded-xl btn-gold text-sm flex items-center justify-center gap-2 cursor-pointer">
                    <span>المتابعة إلى خطوة التسبيق</span>
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const daysEl = document.getElementById('daysCount');
    const totalEl = document.getElementById('totalPrice');
    const depositEl = document.getElementById('depositAmount');
    const form = document.getElementById('bookingForm');
    const depositCheckbox = document.getElementById('depositConfirmed');
    const depositError = document.getElementById('depositError');
    const overlapError = document.getElementById('dateOverlapError');
    const statusBox = document.getElementById('availabilityStatusBox');
    const statusDot = document.getElementById('availabilityDot');
    const statusText = document.getElementById('availabilityStatusText');

    const dailyPrice = {{ (float) $car->daily_price }};
    const depositRate = 0.30;
    const carStatus = @json($car->status);
    const todayStr = @json($todayStr);
    const blockedRanges = @json($blockedRanges);

    function formatMad(amount) {
        return Math.round(amount).toLocaleString('ar-MA') + ' درهم';
    }

    function findBlockedRange(sVal, eVal) {
        const checkStart = sVal || eVal;
        const checkEnd = eVal || sVal;
        if (!checkStart && !checkEnd) return null;

        return blockedRanges.find(function (r) {
            return checkStart <= r.end && checkEnd >= r.start;
        }) || null;
    }

    function setAvailabilityBanner(isAvail, message) {
        if (!statusBox || !statusDot || !statusText) return;
        statusBox.className = 'p-3 rounded-xl border text-xs font-bold flex items-center gap-2 ' + (
            isAvail
                ? 'bg-emerald-950/50 border-emerald-500/40 text-emerald-200'
                : 'bg-red-950/50 border-red-500/40 text-red-200'
        );
        statusDot.className = 'w-2 h-2 rounded-full shrink-0 ' + (
            isAvail ? 'bg-emerald-400' : 'bg-red-400'
        );
        statusText.textContent = message;
    }

    function calculate() {
        const sVal = startInput.value;
        const eVal = endInput.value;

        const matchedSelected = findBlockedRange(sVal, eVal);
        const matchedToday = (!sVal && !eVal && todayStr) ? findBlockedRange(todayStr, todayStr) : null;

        if (matchedSelected) {
            if (overlapError) {
                overlapError.textContent = `التاريخ المختار متداخل مع فترة غير متاحة (${matchedSelected.start_display} → ${matchedSelected.end_display}).`;
                overlapError.classList.remove('hidden');
            }
            setAvailabilityBanner(false, `غير متاحة في هذه الفترة (${matchedSelected.start_display} → ${matchedSelected.end_display})`);
        } else {
            if (overlapError) {
                overlapError.textContent = '';
                overlapError.classList.add('hidden');
            }
            if (carStatus !== 'available' || matchedToday) {
                setAvailabilityBanner(false, 'السيارة غير متاحة حالياً — اختر فترة أخرى للتحقق.');
            } else if (sVal && eVal && new Date(eVal) >= new Date(sVal)) {
                setAvailabilityBanner(true, 'متاحة في الفترة المختارة (Available)');
            } else {
                setAvailabilityBanner(true, 'متاحة للحجز (Available)');
            }
        }

        if (!sVal || !eVal) {
            daysEl.textContent = '0';
            totalEl.textContent = '0 درهم';
            depositEl.textContent = '0 درهم';
            return;
        }

        const start = new Date(sVal);
        const end = new Date(eVal);

        if (end < start) {
            daysEl.textContent = '0';
            totalEl.textContent = '0 درهم';
            depositEl.textContent = '0 درهم';
            return;
        }

        const diffDays = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        const days = diffDays > 0 ? diffDays : 1;
        const total = days * dailyPrice;
        const deposit = total * depositRate;

        daysEl.textContent = days;
        totalEl.textContent = formatMad(total);
        depositEl.textContent = formatMad(deposit);
    }

    function syncDepositState() {
        if (depositCheckbox.checked) {
            depositError.classList.add('hidden');
        }
    }

    form.addEventListener('submit', function (e) {
        const matchedSelected = findBlockedRange(startInput.value, endInput.value);
        if (matchedSelected) {
            e.preventDefault();
            if (overlapError) {
                overlapError.textContent = `لا يمكن الحجز في هذه الفترة لأنها غير متاحة (${matchedSelected.start_display} → ${matchedSelected.end_display}).`;
                overlapError.classList.remove('hidden');
                overlapError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        if (!depositCheckbox.checked) {
            e.preventDefault();
            depositError.classList.remove('hidden');
            depositCheckbox.focus();
            depositError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    depositCheckbox.addEventListener('change', syncDepositState);
    startInput.addEventListener('change', calculate);
    endInput.addEventListener('change', calculate);
    calculate();
});
</script>
@endsection