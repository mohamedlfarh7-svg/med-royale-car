@extends('layouts.app')

@section('title', 'إدارة الحجوزات | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))

@php
    $statusMeta = [
        'awaiting_deposit' => [
            'label' => 'بانتظار التسبيق',
            'badge' => 'bg-amber-500/15 text-[#F9E8B8] border-[#E8C87A]/40',
        ],
        'pending' => [
            'label' => 'قيد المراجعة',
            'badge' => 'bg-sky-500/15 text-sky-200 border-sky-400/40',
        ],
        'confirmed' => [
            'label' => 'مؤكد',
            'badge' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/40',
        ],
        'completed' => [
            'label' => 'مكتمل',
            'badge' => 'bg-zinc-700/40 text-zinc-200 border-zinc-600',
        ],
        'rejected' => [
            'label' => 'مرفوض',
            'badge' => 'bg-red-500/15 text-red-200 border-red-400/40',
        ],
    ];
@endphp

@section('content')
<div class="w-[92%] max-w-7xl mx-auto pt-28 sm:pt-32 pb-16 space-y-6">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-zinc-800">
        <div>
            <div class="text-xs text-[#E8C87A] font-bold mb-1">لوحة الإدارة</div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">إدارة الحجوزات والوثائق</h1>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-xs sm:text-sm font-bold text-zinc-200 transition">
            العودة إلى الرئيسية
        </a>
    </div>

    <!-- Real Transfer & Contact Reference Box -->
    <div class="p-4 sm:p-5 rounded-2xl bg-[#121216] border border-[#E8C87A]/25 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
        <div class="p-3 rounded-xl bg-zinc-900/90 border border-zinc-800">
            <span class="text-zinc-400 block mb-0.5">المستفيد</span>
            <span class="font-mono font-bold text-[#F9E8B8]">MOHAMMED LAMANGAR</span>
        </div>
        <div class="p-3 rounded-xl bg-zinc-900/90 border border-zinc-800">
            <span class="text-zinc-400 block mb-0.5">RIB</span>
            <span class="font-mono font-bold text-white break-all" dir="ltr">011349000001200006219386</span>
        </div>
        <div class="p-3 rounded-xl bg-zinc-900/90 border border-zinc-800">
            <span class="text-zinc-400 block mb-0.5">BIC / SWIFT</span>
            <span class="font-mono font-bold text-white" dir="ltr">BMCEMAMC</span>
        </div>
        <div class="p-3 rounded-xl bg-zinc-900/90 border border-zinc-800">
            <span class="text-zinc-400 block mb-0.5">TÉLÉPHONE</span>
            <span class="font-mono font-bold text-white" dir="ltr">06 49 49 10 43</span>
        </div>
        <div class="p-3 rounded-xl bg-zinc-900/90 border border-zinc-800">
            <span class="text-zinc-400 block mb-0.5">WHATSAPP</span>
            <span class="font-mono font-bold text-emerald-300" dir="ltr">+44 7960 412207</span>
        </div>
    </div>

    <!-- Flash / Errors -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-sm text-emerald-200">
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

    <!-- Bookings Table -->
    <div class="rounded-2xl bg-[#121216] border border-zinc-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-zinc-900/95 border-b border-zinc-800 text-xs text-zinc-400">
                        <th class="py-3.5 px-4 font-bold">المرجع</th>
                        <th class="py-3.5 px-4 font-bold">الزبون</th>
                        <th class="py-3.5 px-4 font-bold">السيارة والفترة</th>
                        <th class="py-3.5 px-4 font-bold">المجموع / التسبيق</th>
                        <th class="py-3.5 px-4 font-bold">الوثائق والوصل</th>
                        <th class="py-3.5 px-4 font-bold">الحالة</th>
                        <th class="py-3.5 px-4 font-bold text-left">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80 text-xs sm:text-sm">
                    @forelse ($bookings as $booking)
                        @php
                            $meta = $statusMeta[$booking->status] ?? [
                                'label' => $booking->status,
                                'badge' => 'bg-zinc-800 text-zinc-300 border-zinc-700',
                            ];
                            $depositVal = $booking->deposit_amount ?? round(((float) $booking->total_price) * 0.30, 2);
                        @endphp
                        <tr class="hover:bg-zinc-900/40 transition align-top">
                            <!-- Reference -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-mono font-bold text-[#E8C87A]">
                                    {{ $booking->reference ?? ('#' . $booking->id) }}
                                </div>
                                <div class="text-[11px] text-zinc-500 mt-0.5">
                                    {{ $booking->created_at?->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            <!-- Customer -->
                            <td class="py-4 px-4 space-y-1">
                                <div class="font-bold text-white">{{ $booking->customer_name }}</div>
                                <div class="text-xs text-zinc-400" dir="ltr">{{ $booking->customer_phone }}</div>
                                @if ($booking->pickup_location)
                                    <div class="text-[11px] text-zinc-500">{{ $booking->pickup_location }}</div>
                                @endif
                            </td>

                            <!-- Car & Dates -->
                            <td class="py-4 px-4 space-y-1">
                                <div class="font-bold text-zinc-100">{{ $booking->car->name ?? 'سيارة محذوفة' }}</div>
                                <div class="text-xs text-zinc-400" dir="ltr">
                                    {{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}
                                    →
                                    {{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}
                                </div>
                                <div class="text-[11px] text-zinc-500">{{ $booking->total_days }} أيام</div>
                            </td>

                            <!-- Totals & Deposit -->
                            <td class="py-4 px-4 whitespace-nowrap space-y-1">
                                <div class="text-zinc-300">
                                    المجموع: <strong class="text-white">{{ number_format($booking->total_price, 0) }} درهم</strong>
                                </div>
                                <div class="text-xs font-bold text-[#F9E8B8]">
                                    التسبيق (30%): {{ number_format($depositVal, 0) }} درهم
                                </div>
                            </td>

                            <!-- Documents & Receipt -->
                            <td class="py-4 px-4 space-y-1.5 whitespace-nowrap">
                                <div class="flex flex-wrap gap-1.5">
                                    @if ($booking->cin_image)
                                        <a href="{{ route('admin.bookings.document', [$booking, 'cin']) }}"
                                           target="_blank"
                                           class="px-2.5 py-1 rounded-lg bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-[11px] font-bold text-zinc-200 transition">
                                            CIN
                                        </a>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-zinc-900/50 border border-zinc-800/70 text-[11px] text-zinc-600">
                                            CIN ناقص
                                        </span>
                                    @endif

                                    @if ($booking->permis_image)
                                        <a href="{{ route('admin.bookings.document', [$booking, 'permis']) }}"
                                           target="_blank"
                                           class="px-2.5 py-1 rounded-lg bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-[11px] font-bold text-zinc-200 transition">
                                            Permis
                                        </a>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-zinc-900/50 border border-zinc-800/70 text-[11px] text-zinc-600">
                                            Permis ناقص
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    @if ($booking->deposit_receipt)
                                        <a href="{{ route('admin.bookings.document', [$booking, 'receipt']) }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#E8C87A]/15 hover:bg-[#E8C87A]/25 border border-[#E8C87A]/35 text-[11px] font-bold text-[#F9E8B8] transition">
                                            <i class="fa-solid fa-receipt text-[10px]"></i>
                                            <span>وصل التسبيق</span>
                                        </a>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-500/10 border border-amber-500/20 text-[11px] text-amber-300/80">
                                            لم يُرفع الوصل بعد
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-block px-3 py-1 rounded-full border text-xs font-bold {{ $meta['badge'] }}">
                                    {{ $meta['label'] }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-4 whitespace-nowrap text-left">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if (in_array($booking->status, ['awaiting_deposit', 'pending']))
                                        <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition cursor-pointer">
                                                تأكيد
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-600/80 hover:bg-red-600 text-white text-xs font-bold transition cursor-pointer">
                                                رفض
                                            </button>
                                        </form>
                                    @endif

                                    @if ($booking->status === 'confirmed')
                                        <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-[#E8C87A] hover:bg-[#F9E8B8] text-zinc-950 text-xs font-black transition cursor-pointer">
                                                إكمال
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-zinc-400">
                                لا توجد طلبات حجز حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection