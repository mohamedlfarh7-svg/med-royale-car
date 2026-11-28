@extends('layouts.app')

@section('title', 'لوحة التحكم | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))

@section('content')
<div class="w-[90%] max-w-7xl mx-auto pt-28 sm:pt-32 pb-16 space-y-8">
    <!-- Header & Quick Navigation -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 pb-6 border-b border-zinc-800">
        <div>
            <div class="text-xs font-bold text-[#E8C87A] mb-1">
                {{ $settings?->company_name ?? 'MED ROYALE CAR' }}
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">لوحة التحكم</h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-1">
                نظرة عامة سريعة على الأسطول، طلبات الحجز، الرسائل، والإيرادات المؤكدة.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs sm:text-sm font-bold">
            <a href="{{ route('admin.cars.index') }}"
               class="px-4 py-2.5 rounded-xl bg-[#121216] hover:bg-zinc-900 border border-zinc-800 hover:border-[#E8C87A]/40 text-zinc-200 hover:text-[#F9E8B8] flex items-center gap-2 transition">
                <i class="fa-solid fa-car text-[#E8C87A] text-xs"></i>
                <span>السيارات</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}"
               class="px-4 py-2.5 rounded-xl bg-[#121216] hover:bg-zinc-900 border border-zinc-800 hover:border-[#E8C87A]/40 text-zinc-200 hover:text-[#F9E8B8] flex items-center gap-2 transition">
                <i class="fa-solid fa-calendar-check text-[#E8C87A] text-xs"></i>
                <span>الحجوزات</span>
            </a>

            <a href="{{ route('admin.contacts.index') }}"
               class="px-4 py-2.5 rounded-xl bg-[#121216] hover:bg-zinc-900 border border-zinc-800 hover:border-[#E8C87A]/40 text-zinc-200 hover:text-[#F9E8B8] flex items-center gap-2 transition">
                <i class="fa-solid fa-envelope text-[#E8C87A] text-xs"></i>
                <span>الرسائل</span>
            </a>

            <a href="{{ route('admin.settings.edit') }}"
               class="px-4 py-2.5 rounded-xl bg-[#121216] hover:bg-zinc-900 border border-zinc-800 hover:border-[#E8C87A]/40 text-zinc-200 hover:text-[#F9E8B8] flex items-center gap-2 transition">
                <i class="fa-solid fa-gear text-[#E8C87A] text-xs"></i>
                <span>الإعدادات</span>
            </a>

            <a href="{{ route('admin.cars.create') }}"
               class="btn-gold px-4 py-2.5 rounded-xl flex items-center gap-2">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>إضافة سيارة</span>
            </a>
        </div>
    </div>

    <!-- Main KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('admin.cars.index') }}"
           class="group p-6 rounded-2xl bg-[#121216] border border-zinc-800 hover:border-[#E8C87A]/45 transition shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-xs sm:text-sm font-bold text-zinc-400 group-hover:text-zinc-200 transition">عدد السيارات</span>
                <div class="w-10 h-10 rounded-xl bg-[#E8C87A]/10 border border-[#E8C87A]/25 flex items-center justify-center text-[#E8C87A]">
                    <i class="fa-solid fa-car-side"></i>
                </div>
            </div>
            <div class="text-3xl sm:text-4xl font-black text-[#E8C87A] mt-4">
                {{ $carsCount ?? 0 }}
            </div>
            <div class="text-[11px] text-zinc-500 mt-2">إدارة الأسطول والأسعار</div>
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="group p-6 rounded-2xl bg-[#121216] border border-zinc-800 hover:border-[#E8C87A]/45 transition shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-xs sm:text-sm font-bold text-zinc-400 group-hover:text-zinc-200 transition">الطلبات الجديدة</span>
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-400/25 flex items-center justify-center text-amber-300">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="text-3xl sm:text-4xl font-black text-[#F9E8B8] mt-4">
                {{ $pendingBookingsCount ?? 0 }}
            </div>
            <div class="text-[11px] text-zinc-500 mt-2">مراجعة الوثائق ووصل التسبيق (30%)</div>
        </a>

        <div class="p-6 rounded-2xl bg-[#121216] border border-zinc-800 shadow-lg">
            <div class="flex items-center justify-between">
                <span class="text-xs sm:text-sm font-bold text-zinc-400">إجمالي الإيرادات المؤكدة</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-400/25 flex items-center justify-center text-emerald-300">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
            </div>
            <div class="text-3xl sm:text-4xl font-black text-[#E8C87A] mt-4">
                {{ number_format($totalRevenue ?? 0, 0) }} <span class="text-base font-bold text-[#F9E8B8]">درهم</span>
            </div>
            <div class="text-[11px] text-zinc-500 mt-2">من الحجوزات المؤكدة والمكتملة</div>
        </div>
    </div>

    <!-- Quick Shortcuts Strip -->
    <div class="p-5 sm:p-6 rounded-2xl bg-[#121216] border border-zinc-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-base font-black text-white">إدارة سريعة لعمليات الحجز</h2>
            <p class="text-xs text-zinc-400">
                افتح قائمة الحجوزات للتحقق من صور <strong class="text-zinc-200">CIN</strong> و<strong class="text-zinc-200">Permis</strong> و<strong class="text-[#F9E8B8]">وصل التسبيق</strong> قبل تأكيد الطلب.
            </p>
        </div>

        <a href="{{ route('admin.bookings.index') }}"
           class="px-5 py-3 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-[#E8C87A]/30 text-xs sm:text-sm font-bold text-[#F9E8B8] inline-flex items-center justify-center gap-2 shrink-0 transition">
            <span>الذهاب إلى الحجوزات</span>
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
    </div>
</div>
@endsection