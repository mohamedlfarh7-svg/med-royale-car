@extends('layouts.app')

@section('title', 'الأسطول | ' . ($settings->company_name ?? 'MED ROYALE CAR'))
@section('meta_description', 'تصفح جميع السيارات المتاحة للكراء حسب الفئة والتاريخ والسعر اليومي.')

@php
    $todayStr = \Carbon\Carbon::now(config('app.timezone'))->toDateString();
    $filterStart = request('start_date');
    $filterEnd = request('end_date');
@endphp

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap');
  *{ font-family:'Tajawal','Cairo',system-ui,sans-serif; }
  .gold-text{ background:linear-gradient(135deg,#FFF3D1,#E8C87A 55%,#C9A24B); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
  .gold-bg{ background:linear-gradient(135deg,#FFF3D1,#E8C87A,#C9A24B); }
  .badge-small{ display:inline-flex; padding:6px 16px; border-radius:99px; background:rgba(255,255,255,.07); border:1px solid rgba(232,200,122,.30); color:#F9E8B8; font-size:11px; font-weight:800; }
  .section-line{ width:80px; height:3px; background:linear-gradient(90deg,transparent,#E8C87A,transparent); border-radius:99px; }

  /* FILTER */
  .filter-box{ background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.08); backdrop-filter:blur(14px); border-radius:22px; }
  .filter-label{ display:block; font-size:12px; color:#A1A1AA; font-weight:700; margin-bottom:6px; }
  .filter-input{
    width:100%; padding:11px 14px; border-radius:14px;
    background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.10);
    color:#fff; font-size:14px; outline:none; transition:all .3s;
  }
  .filter-input:focus{ border-color:rgba(232,200,122,.60); box-shadow:0 0 0 3px rgba(232,200,122,.12); background:rgba(255,255,255,.07); }
  .filter-input::placeholder{ color:#71717A; }
  select.filter-input option{ background:#121216; color:#fff; }
  input[type="date"].filter-input::-webkit-calendar-picker-indicator{ filter:invert(1) sepia(1) saturate(3) hue-rotate(10deg); cursor:pointer; }

  .btn-gold{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; font-weight:900; transition:.3s; box-shadow:0 8px 22px rgba(232,200,122,.30); }
  .btn-gold:hover{ transform:translateY(-2px); box-shadow:0 14px 30px rgba(232,200,122,.45); }
  .btn-ghost{ background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.12); color:#E8E9EC; font-weight:700; transition:.3s; }
  .btn-ghost:hover{ border-color:rgba(232,200,122,.50); color:#F9E8B8; }

  /* CARS - NAFS HOME */
  .car-card{ background:linear-gradient(145deg, rgba(255,255,255,.09), rgba(255,255,255,.02)); border:1px solid rgba(232,200,122,.20); border-radius:24px; overflow:hidden; backdrop-filter:blur(14px); transition:all .5s cubic-bezier(.22,1,.36,1); display:flex; flex-direction:column; }
  .car-card:hover{ transform:translateY(-8px); border-color:rgba(232,200,122,.55); box-shadow:0 22px 44px rgba(0,0,0,.45), 0 0 28px rgba(232,200,122,.18); }
  .car-badge{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; padding:6px 14px; border-radius:99px; font-size:12px; font-weight:900; box-shadow:0 6px 16px rgba(0,0,0,.35); }
  .spec-box{ background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); border-radius:14px; padding:10px 6px; text-align:center; }
  .btn-gold-pro{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; font-weight:900; transition:all .3s; box-shadow:0 8px 22px rgba(232,200,122,.30); }
  .btn-gold-pro:hover{ transform:translateY(-2px); box-shadow:0 14px 30px rgba(232,200,122,.45); }

  /* ADMIN BUTTONS */
  .btn-edit{ background:rgba(232,200,122,.12); border:1px solid rgba(232,200,122,.45); color:#F9E8B8; font-weight:800; font-size:13px; transition:.3s; }
  .btn-edit:hover{ background:#E8C87A; color:#0A0A0C; }
  .btn-delete{ background:rgba(239,68,68,.10); border:1px solid rgba(239,68,68,.40); color:#FCA5A5; font-weight:800; font-size:13px; transition:.3s; }
  .btn-delete:hover{ background:#EF4444; color:#fff; }
  .admin-badge{ background:#E8C87A; color:#0A0A0C; font-size:10px; font-weight:900; padding:4px 10px; border-radius:99px; }

  /* PAGINATION - GOLD */
  nav[role="navigation"] a, nav[role="navigation"] span{ border-color:rgba(255,255,255,.10)!important; background:rgba(255,255,255,.04)!important; color:#E8E9EC!important; }
  nav[role="navigation"] span[aria-current="page"] span{ background:#E8C87A!important; color:#0A0A0C!important; font-weight:900; border-color:#E8C87A!important; }
</style>

<div class="bg-[#0A0A0C] text-white min-h-screen" dir="rtl">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- ===== HEADER + BOUTON ADMIN ===== --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-5 mb-8">
        <div>
            <span class="badge-small">الأسطول الكامل • 180 سيارة</span>
            <h1 class="text-[32px] sm:text-4xl font-black mt-4">أسطول <span class="gold-text">السيارات</span></h1>
            <p class="text-zinc-400 text-[13px] sm:text-sm mt-2">اختر الفئة أو التواريخ للتحقق من التوفر - حجز فوري في 2 دقائق</p>
            <div class="section-line mt-5"></div>
        </div>

        {{-- GHAIR ADMIN KAYCHOF HAD L-BOUTON --}}
        @auth
            @if(auth()->user()->is_admin ?? false)
                <a href="{{ route('admin.cars.create') }}" class="btn-gold shrink-0 px-6 py-3.5 rounded-xl text-sm inline-flex items-center gap-2">
                    <span class="text-lg leading-none">+</span> إضافة سيارة جديدة
                </a>
            @endif
        @endauth
    </div>

    {{-- ===== FILTER ===== --}}
    <form method="GET" action="{{ route('cars.index') }}" class="filter-box p-5 sm:p-6 mb-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <div>
            <label class="filter-label">بحث</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="مثال: Range Rover" class="filter-input">
        </div>
        <div>
            <label class="filter-label">الفئة</label>
            <select name="category" class="filter-input">
                <option value="">الكل</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="filter-label">تاريخ الاستلام</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="filter-input">
        </div>
        <div>
            <label class="filter-label">تاريخ الإرجاع</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="filter-input">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-gold flex-1 px-4 py-3 rounded-xl text-sm">تصفية</button>
            <a href="{{ route('cars.index') }}" class="btn-ghost px-4 py-3 rounded-xl text-sm">إعادة</a>
        </div>
    </form>

    {{-- ===== CARS GRID ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8">
        @forelse ($cars as $car)
            @php
                $isAdmin = auth()->check() && (auth()->user()->is_admin ?? false);

                $ranges = ($car->unavailabilities ?? collect())->map(function ($u) {
                    return [
                        'start' => \Carbon\Carbon::parse($u->start_date)->format('Y-m-d'),
                        'end' => \Carbon\Carbon::parse($u->end_date)->format('Y-m-d'),
                        'reason' => (string) ($u->reason ?? ''),
                    ];
                });

                $checkStart = $filterStart ?: ($filterEnd ?: $todayStr);
                $checkEnd = $filterEnd ?: ($filterStart ?: $todayStr);

                $conflictRange = $ranges->first(function ($r) use ($checkStart, $checkEnd) {
                    return $checkStart <= $r['end'] && $checkEnd >= $r['start'];
                });

                $isCarAvailable = (($car->status ?? 'available') === 'available') && is_null($conflictRange);
            @endphp

            <article class="car-card group">
                <a href="{{ route('cars.show', $car->slug) }}" class="block relative overflow-hidden">
                    <img src="{{ asset('storage/' . $car->main_image) }}" alt="{{ $car->name }}" loading="lazy" class="w-full h-[240px] sm:h-72 object-cover group-hover:scale-110 duration-700" onerror="this.src='https://placehold.co/800x500/121216/E8C87A?text=MED+ROYALE+CAR'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent pointer-events-none"></div>
                    <div class="absolute top-4 right-4"><span class="car-badge">{{ $car->category->name ?? 'فاخرة' }}</span></div>
                    <div class="absolute bottom-4 left-4 flex gap-2">
                        @if ($isCarAvailable)
                            <span class="px-3 py-1.5 rounded-full bg-emerald-950/80 backdrop-blur text-[11px] font-bold text-emerald-200 border border-emerald-400/50">متوفرة الآن</span>
                        @else
                            <span class="px-3 py-1.5 rounded-full bg-red-950/85 backdrop-blur text-[11px] font-bold text-red-200 border border-red-400/50">غير متوفرة</span>
                        @endif
                        @if($isAdmin)
                            <span class="admin-badge">ADMIN</span>
                        @endif
                    </div>
                </a>

                <div class="p-5 sm:p-7 flex-1 flex flex-col">
                    <div class="flex items-center justify-between text-xs text-zinc-400">
                        <span>{{ $car->category->name ?? '' }}</span>
                        <span class="font-bold text-[#F9E8B8]">{{ $car->year }}</span>
                    </div>
                    <h2 class="text-[22px] sm:text-[26px] font-black mt-2">{{ $car->name }}</h2>
                    <p class="text-[13px] text-zinc-400 mt-1">{{ $car->transmission }} • {{ $car->fuel_type }} • {{ $car->horsepower }} HP • {{ $car->seats ?? 5 }} مقاعد</p>

                    <div class="grid grid-cols-3 gap-2 sm:gap-3 mt-5">
                        <div class="spec-box"><p class="text-[11px] text-zinc-400">ناقل الحركة</p><p class="font-bold text-[13px] mt-1">{{ $car->transmission ?? 'أوتوماتيك' }}</p></div>
                        <div class="spec-box"><p class="text-[11px] text-zinc-400">الوقود</p><p class="font-bold text-[13px] mt-1">{{ $car->fuel_type ?? 'ديزل' }}</p></div>
                        <div class="spec-box"><p class="text-[11px] text-zinc-400">المقاعد</p><p class="font-bold text-[13px] mt-1">{{ $car->seats ?? 5 }}</p></div>
                    </div>

                    <div class="flex justify-between items-end mt-6">
                        <div>
                            <p class="text-zinc-500 text-xs">ابتداءً من</p>
                            <div class="flex items-baseline gap-1"><h3 class="text-[30px] sm:text-4xl font-black gold-text">{{ number_format($car->daily_price) }}</h3><span class="text-zinc-400 text-xs">درهم / اليوم</span></div>
                        </div>
                        <span class="text-[11px] text-[#F9E8B8] bg-[#E8C87A]/10 border border-[#E8C87A]/30 px-2.5 py-1 rounded-full">4.9 / 5</span>
                    </div>

                    {{-- ===== BOUTONS: ADMIN vs CLIENT ===== --}}
                    @if($isAdmin)
                        <div class="grid grid-cols-3 gap-2 mt-6">
                            <a href="{{ route('cars.show', $car->slug) }}" class="btn-gold-pro text-center py-3 rounded-xl text-[13px]">عرض</a>
                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn-edit text-center py-3 rounded-xl">تعديل</a>
                            <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('واش متأكد بغيتي تمسح {{ $car->name }} ؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete w-full py-3 rounded-xl">حذف</button>
                            </form>
                        </div>
                    @elseif ($isCarAvailable)
                        <a href="{{ route('cars.show', $car->slug) }}" class="btn-gold-pro block text-center py-3.5 sm:py-4 rounded-xl mt-6 text-[15px]">احجز الآن</a>
                    @else
                        <a href="{{ route('cars.show', $car->slug) }}" class="block text-center py-3.5 sm:py-4 rounded-xl mt-6 text-[14px] font-extrabold bg-red-950/50 text-red-200 border border-red-500/40 hover:bg-red-950/75 transition">
                            غير متوفرة • تفاصيل المواعيد
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-3 text-center py-16">
                <p class="text-4xl font-black gold-text">لا توجد سيارات مطابقة</p>
                <p class="text-zinc-400 text-sm mt-3">جرب تبدل الفئة أو التواريخ</p>
                <a href="{{ route('cars.index') }}" class="btn-gold inline-block mt-6 px-6 py-3 rounded-xl text-sm">عرض كل السيارات</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $cars->withQueryString()->links() }}
    </div>
</div>
</div>
@endsection