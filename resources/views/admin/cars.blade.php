@extends('layouts.app')

@section('title', 'إدارة السيارات | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))

@php
    $todayStr = \Carbon\Carbon::now(config('app.timezone'))->toDateString();

    $allUnavailabilities = $cars->flatMap(function ($car) {
        return ($car->unavailabilities ?? collect())->map(function ($item) use ($car) {
            $item->setRelation('car', $car);
            return $item;
        });
    })->sortByDesc('start_date');
@endphp

@section('content')
<div class="w-[90%] max-w-7xl mx-auto pt-28 sm:pt-32 pb-16 space-y-8">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-zinc-800">
        <div>
            <div class="text-xs font-bold text-[#E8C87A] mb-1">لوحة الإدارة</div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">إدارة السيارات</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-xs sm:text-sm font-bold text-zinc-200 transition">
                العودة إلى الرئيسية
            </a>

            <a href="{{ route('admin.cars.create') }}"
               class="btn-gold px-4 py-2.5 rounded-xl text-xs sm:text-sm flex items-center gap-2">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>إضافة سيارة</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-xs sm:text-sm text-emerald-200 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-red-950/60 border border-red-500/40 text-xs sm:text-sm text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Cars Table -->
    <div class="rounded-2xl bg-[#121216] border border-zinc-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-zinc-900 border-b border-zinc-800 text-xs text-zinc-400">
                        <th class="py-3.5 px-4 font-bold">السيارة</th>
                        <th class="py-3.5 px-4 font-bold">الفئة</th>
                        <th class="py-3.5 px-4 font-bold">الثمن / اليوم</th>
                        <th class="py-3.5 px-4 font-bold">التوفر</th>
                        <th class="py-3.5 px-4 font-bold text-left">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80 text-xs sm:text-sm">
                    @forelse ($cars as $car)
                        @php
                            $price = (float) ($car->daily_price ?? $car->price_per_day ?? 0);
                            $rawStatus = $car->status ?? (($car->is_available ?? true) ? 'available' : 'unavailable');

                            $carRanges = ($car->unavailabilities ?? collect())->map(function ($u) {
                                return [
                                    'start' => \Carbon\Carbon::parse($u->start_date)->format('Y-m-d'),
                                    'end' => \Carbon\Carbon::parse($u->end_date)->format('Y-m-d'),
                                    'reason' => (string) $u->reason,
                                ];
                            })->values();

                            $hasBlockedDateToday = $carRanges->contains(function ($r) use ($todayStr) {
                                return $todayStr >= $r['start'] && $todayStr <= $r['end'];
                            });

                            $isAvailable = ($rawStatus === 'available') && !$hasBlockedDateToday;
                            $openForm = (string) old('car_id') === (string) $car->id && $errors->any();
                        @endphp

                        <tr class="hover:bg-zinc-900/40 transition align-middle"
                            data-car-row="{{ $car->id }}"
                            data-ranges='@json($carRanges)'>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $car->main_image) }}"
                                         alt="{{ $car->name }}"
                                         class="w-16 h-11 rounded-lg object-cover border border-zinc-800 shrink-0"
                                         onerror="this.src='https://placehold.co/160x110/121216/E8C87A?text=CAR'">
                                    <div>
                                        <div class="font-bold text-white">{{ $car->name }}</div>
                                        <div class="text-xs text-zinc-400">{{ $car->brand }} {{ $car->model }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4 text-zinc-300 whitespace-nowrap">
                                {{ $car->category->name ?? '—' }}
                            </td>

                            <td class="py-4 px-4 font-black text-[#E8C87A] whitespace-nowrap">
                                {{ number_format($price, 0) }} درهم
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 p-1 rounded-xl bg-zinc-900 border border-zinc-800"
                                     data-toggle-group="{{ $car->id }}">
                                    <button type="button"
                                            data-choice="available"
                                            data-form-id="unavail-form-{{ $car->id }}"
                                            class="toggle-avail-btn px-3 py-1 rounded-lg text-xs font-bold cursor-pointer transition {{ $isAvailable ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/40' : 'text-zinc-400 hover:text-white border border-transparent' }}">
                                        متاحة
                                    </button>
                                    <button type="button"
                                            data-choice="unavailable"
                                            data-form-id="unavail-form-{{ $car->id }}"
                                            class="toggle-unavail-btn px-3 py-1 rounded-lg text-xs font-bold cursor-pointer transition {{ !$isAvailable ? 'bg-red-600/30 text-red-200 border border-red-500/60' : 'text-zinc-400 hover:text-white border border-transparent' }}">
                                        غير متاحة
                                    </button>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap text-left">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.cars.edit', $car) }}"
                                       class="px-3 py-1.5 rounded-lg bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-xs font-bold text-[#F9E8B8] transition">
                                        تعديل
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.cars.destroy', $car) }}"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه السيارة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-600/80 hover:bg-red-600 text-white text-xs font-bold transition cursor-pointer">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Inline Form -->
                        <tr id="unavail-form-{{ $car->id }}"
                            class="{{ $openForm ? '' : 'hidden' }} bg-zinc-900/60">
                            <td colspan="5" class="p-4">
                                <form method="POST"
                                      action="{{ route('admin.unavailabilities.store') }}"
                                      data-unavail-form="{{ $car->id }}"
                                      class="p-4 rounded-xl bg-[#0A0A0C] border border-[#E8C87A]/30 space-y-4">
                                    @csrf
                                    <input type="hidden" name="car_id" value="{{ $car->id }}">

                                    <div class="flex items-center justify-between border-b border-zinc-800 pb-2">
                                        <span class="text-xs sm:text-sm font-bold text-[#F9E8B8]">
                                            تحديد فترة عدم توفر: {{ $car->name }}
                                        </span>
                                        <button type="button"
                                                data-close-id="unavail-form-{{ $car->id }}"
                                                data-car-id="{{ $car->id }}"
                                                class="close-unavail text-xs text-zinc-400 hover:text-white cursor-pointer">
                                            إغلاق ✕
                                        </button>
                                    </div>

                                    <div data-date-alert="{{ $car->id }}"
                                         class="hidden p-3 rounded-xl bg-red-950/60 border border-red-500/40 text-xs text-red-200 font-bold">
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                        <div>
                                            <label class="block text-xs text-zinc-400 mb-1">من تاريخ</label>
                                            <input type="date"
                                                   name="start_date"
                                                   value="{{ (string) old('car_id') === (string) $car->id ? old('start_date') : '' }}"
                                                   required
                                                   dir="ltr"
                                                   class="unavail-date-input w-full px-3 py-2 rounded-xl bg-zinc-900 border border-zinc-700 text-xs sm:text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-xs text-zinc-400 mb-1">إلى تاريخ</label>
                                            <input type="date"
                                                   name="end_date"
                                                   value="{{ (string) old('car_id') === (string) $car->id ? old('end_date') : '' }}"
                                                   required
                                                   dir="ltr"
                                                   class="unavail-date-input w-full px-3 py-2 rounded-xl bg-zinc-900 border border-zinc-700 text-xs sm:text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-xs text-zinc-400 mb-1">السبب</label>
                                            <input type="text"
                                                   name="reason"
                                                   value="{{ (string) old('car_id') === (string) $car->id ? old('reason') : '' }}"
                                                   maxlength="191"
                                                   required
                                                   placeholder="مثال: صيانة أو حجز خارجي"
                                                   class="w-full px-3 py-2 rounded-xl bg-zinc-900 border border-zinc-700 text-xs sm:text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                                        </div>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="submit"
                                                class="btn-gold px-5 py-2 rounded-xl text-xs sm:text-sm cursor-pointer">
                                            حفظ فترة عدم التوفر
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-4 text-center text-zinc-400">
                                لا توجد سيارات مسجلة حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Registered Unavailabilities Table -->
    <div class="space-y-4">
        <h2 class="text-lg sm:text-xl font-black text-white">فترات عدم التوفر المسجلة</h2>

        <div class="rounded-2xl bg-[#121216] border border-zinc-800 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-zinc-900 border-b border-zinc-800 text-xs text-zinc-400">
                            <th class="py-3.5 px-4 font-bold">السيارة</th>
                            <th class="py-3.5 px-4 font-bold">الفترة</th>
                            <th class="py-3.5 px-4 font-bold">السبب</th>
                            <th class="py-3.5 px-4 font-bold text-left">إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/80 text-xs sm:text-sm">
                        @forelse ($allUnavailabilities as $unavail)
                            <tr class="hover:bg-zinc-900/40 transition align-middle">
                                <td class="py-3.5 px-4 font-bold text-white whitespace-nowrap">
                                    {{ $unavail->car->name ?? ('سيارة #' . $unavail->car_id) }}
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-[#F9E8B8] whitespace-nowrap" dir="ltr">
                                    {{ \Carbon\Carbon::parse($unavail->start_date)->format('d/m/Y') }}
                                    →
                                    {{ \Carbon\Carbon::parse($unavail->end_date)->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4 text-zinc-300">
                                    {{ $unavail->reason }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-left">
                                    <form method="POST"
                                          action="{{ route('admin.unavailabilities.destroy', $unavail) }}"
                                          onsubmit="return confirm('هل أنت متأكد من حذف فترة عدم التوفر هذه؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-600/80 hover:bg-red-600 text-white text-xs font-bold transition cursor-pointer">
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 px-4 text-center text-zinc-400">
                                    لا توجد فترات عدم توفر مسجلة حالياً.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-car-row]').forEach(function (carRow) {
        const carId = carRow.dataset.carRow;
        const ranges = JSON.parse(carRow.dataset.ranges || '[]');
        const group = document.querySelector(`[data-toggle-group="${carId}"]`);
        const availBtn = group?.querySelector('.toggle-avail-btn');
        const unavailBtn = group?.querySelector('.toggle-unavail-btn');
        const formRow = document.getElementById(`unavail-form-${carId}`);
        const form = formRow?.querySelector('form');
        const startInput = form?.querySelector('input[name="start_date"]');
        const endInput = form?.querySelector('input[name="end_date"]');
        const alertBox = document.querySelector(`[data-date-alert="${carId}"]`);

        function setState(state) {
            if (availBtn) {
                availBtn.className = 'toggle-avail-btn px-3 py-1 rounded-lg text-xs font-bold cursor-pointer transition ' + (
                    state === 'available'
                        ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/40'
                        : 'text-zinc-400 hover:text-white border border-transparent'
                );
            }
            if (unavailBtn) {
                unavailBtn.className = 'toggle-unavail-btn px-3 py-1 rounded-lg text-xs font-bold cursor-pointer transition ' + (
                    state === 'unavailable'
                        ? 'bg-red-600/30 text-red-200 border border-red-500/60'
                        : 'text-zinc-400 hover:text-white border border-transparent'
                );
            }
        }

        function findMatchingRange(sDate, eDate) {
            const checkStart = sDate || eDate;
            const checkEnd = eDate || sDate;
            if (!checkStart && !checkEnd) return null;

            return ranges.find(function (r) {
                return checkStart <= r.end && checkEnd >= r.start;
            }) || null;
        }

        function evaluateSelectedDates() {
            const sVal = startInput?.value || '';
            const eVal = endInput?.value || '';
            if (!sVal && !eVal) {
                if (alertBox) {
                    alertBox.textContent = '';
                    alertBox.classList.add('hidden');
                }
                return;
            }

            const matched = findMatchingRange(sVal, eVal);
            if (matched) {
                setState('unavailable');
                if (alertBox) {
                    alertBox.textContent = `هذا التاريخ موجود ضمن فترة عدم توفر مسجلة (${matched.start} → ${matched.end}) — السبب: ${matched.reason || 'غير محدد'}`;
                    alertBox.classList.remove('hidden');
                }
            } else if (alertBox) {
                alertBox.textContent = '';
                alertBox.classList.add('hidden');
            }
        }

        unavailBtn?.addEventListener('click', function () {
            setState('unavailable');
            formRow?.classList.remove('hidden');
            startInput?.focus();
        });

        availBtn?.addEventListener('click', function () {
            setState('available');
            formRow?.classList.add('hidden');
            if (alertBox) {
                alertBox.textContent = '';
                alertBox.classList.add('hidden');
            }
        });

        startInput?.addEventListener('change', evaluateSelectedDates);
        endInput?.addEventListener('change', evaluateSelectedDates);

        form?.addEventListener('submit', function () {
            formRow?.classList.add('hidden');
        });
    });

    document.querySelectorAll('.close-unavail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const formRow = document.getElementById(btn.dataset.closeId || '');
            formRow?.classList.add('hidden');
        });
    });
});
</script>
@endsection