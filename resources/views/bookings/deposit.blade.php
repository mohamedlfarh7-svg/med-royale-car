@extends('layouts.app')

@section('title', 'تأكيد التسبيق ' . $booking->reference . ' | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))

@php
    $beneficiaryName = 'MOHAMMED LAMANGAR';
    $ribValue = '011349000001200006219386';
    $swiftValue = 'BMCEMAMC';
    $phoneDisplay = '06 49 49 10 43';
    $whatsappDisplay = '+44 7960 412207';
    $whatsappNumber = '447960412207';

    $agencyName = $settings?->company_name ?? 'MED ROYALE CAR';

    $transferAgencies = [
        'CashPlus',
        'Wafacash',
        'Western Union',
        'MoneyGram',
        'Ria Money Transfer',
        'Sendwave',
        'Moneytrans',
        'Transfast',
        'WorldRemit',
        'Remitly',
        'Taptap Send',
        'MyEasyTransfer',
    ];

    $whatsappText = urlencode(
        "السلام عليكم {$agencyName}، قمت بإرسال وصل التسبيق لطلب الحجز رقم {$booking->reference} الخاص بالسيارة "
        . ($booking->car->name ?? '')
        . " ومبلغ التسبيق (30%): "
        . number_format($booking->deposit_amount, 0)
        . " درهم."
    );
    $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$whatsappText}";

    $isSubmittedView = !empty($booking->deposit_receipt) && in_array($booking->status, ['pending', 'confirmed', 'completed'], true);

    $statusBadge = match ($booking->status) {
        'awaiting_deposit' => [
            'label' => 'بانتظار إرسال التسبيق',
            'class' => 'bg-amber-500/15 text-[#F9E8B8] border-[#E8C87A]/40',
        ],
        'pending' => [
            'label' => 'تم الإرسال — قيد المراجعة',
            'class' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/40',
        ],
        'confirmed' => [
            'label' => 'مؤكد — التواريخ محجوزة',
            'class' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/40',
        ],
        'completed' => [
            'label' => 'مكتمل',
            'class' => 'bg-zinc-700/40 text-zinc-200 border-zinc-600',
        ],
        'rejected' => [
            'label' => 'مرفوض',
            'class' => 'bg-red-500/15 text-red-200 border-red-400/40',
        ],
        default => [
            'label' => $booking->status,
            'class' => 'bg-zinc-800 text-zinc-300 border-zinc-700',
        ],
    };
@endphp

@section('content')
<div class="w-[85%] max-w-6xl mx-auto pt-28 sm:pt-32 pb-16 space-y-6">
    <!-- Top Header + Step Indicator -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-zinc-800">
        <div>
            <div class="text-xs text-zinc-400 mb-1">
                <span>الحجز</span>
                <span class="mx-1.5 text-zinc-600">/</span>
                <span class="text-[#E8C87A] font-bold">{{ $booking->reference }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">تأكيد تسبيق الحجز (30%)</h1>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs px-3 py-1.5 rounded-full bg-[#E8C87A]/15 text-[#F9E8B8] border border-[#E8C87A]/35 font-bold">
                الخطوة 2/2
            </span>
            <span class="text-xs px-3.5 py-1.5 rounded-full border font-bold {{ $statusBadge['class'] }}">
                {{ $statusBadge['label'] }}
            </span>
        </div>
    </div>

    @if (session('success') && !$isSubmittedView)
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-[#E8C87A]/40 text-xs sm:text-sm text-[#F9E8B8] font-bold">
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

    @if ($isSubmittedView)
        <!-- Clean Success Confirmation Card -->
        <div class="max-w-3xl mx-auto p-6 sm:p-8 rounded-2xl bg-[#121216] border border-emerald-500/40 shadow-2xl space-y-6 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-500/15 border border-emerald-400/40 flex items-center justify-center text-emerald-300 text-3xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="space-y-2">
                <span class="inline-block text-xs px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-200 border border-emerald-400/30 font-bold">
                    تم الإرسال بنجاح
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-white">
                    تم إرسال وصل التسبيق وطلب الحجز بنجاح
                </h2>
                <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed max-w-xl mx-auto">
                    {{ session('success') ?? 'توصلنا بوصل التسبيق الخاص بطلبك، وسيقوم فريق الوكالة بمراجعته وتأكيد حجزك في أقرب وقت.' }}
                </p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-zinc-900/90 border border-zinc-800 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs sm:text-sm">
                <div>
                    <span class="text-zinc-400 block mb-1">رقم المرجع</span>
                    <span class="font-mono font-black text-[#E8C87A] text-base">{{ $booking->reference }}</span>
                </div>
                <div>
                    <span class="text-zinc-400 block mb-1">السيارة</span>
                    <span class="font-bold text-white">{{ $booking->car->name ?? '—' }}</span>
                </div>
                <div>
                    <span class="text-zinc-400 block mb-1">التسبيق (30%)</span>
                    <span class="font-black text-[#F9E8B8] text-base">{{ number_format($booking->deposit_amount, 0) }} درهم</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <a href="{{ route('home') }}"
                   class="w-full sm:w-auto px-6 py-3.5 rounded-xl btn-gold text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-house text-xs"></i>
                    <span>العودة إلى الصفحة الرئيسية</span>
                </a>

                <a href="{{ route('cars.index') }}"
                   class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-sm font-bold text-zinc-200 flex items-center justify-center gap-2 transition">
                    <span>تصفح باقي السيارات</span>
                </a>

                <a href="{{ $whatsappUrl }}"
                   target="_blank"
                   rel="noopener"
                   class="w-full sm:w-auto px-5 py-3.5 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-400/40 text-sm font-bold text-emerald-200 flex items-center justify-center gap-2 transition">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>تأكيد عبر واتساب</span>
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-start">
            <!-- Left: Booking Summary -->
            <div class="lg:col-span-1 p-6 rounded-2xl bg-[#121216] border border-zinc-800 space-y-5">
                <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                    <h2 class="text-base font-black text-white">ملخص طلب الحجز</h2>
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-zinc-900 text-[#E8C87A] border border-[#E8C87A]/25">
                        {{ $booking->reference }}
                    </span>
                </div>

                @if ($booking->car)
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('storage/' . $booking->car->main_image) }}"
                             alt="{{ $booking->car->name }}"
                             class="w-20 h-14 rounded-xl object-cover border border-zinc-800 shrink-0"
                             onerror="this.src='https://placehold.co/160x110/121216/E8C87A?text=CAR'">
                        <div>
                            <div class="text-sm font-black text-white">{{ $booking->car->name }}</div>
                            <div class="text-xs text-zinc-400">{{ $booking->car->brand }} {{ $booking->car->model }}</div>
                        </div>
                    </div>
                @endif

                <div class="space-y-2.5 text-xs sm:text-sm pt-1 border-t border-zinc-800/80">
                    <div class="flex justify-between">
                        <span class="text-zinc-400">الزبون:</span>
                        <span class="font-bold text-white">{{ $booking->customer_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-400">الهاتف:</span>
                        <span class="font-semibold text-zinc-200" dir="ltr">{{ $booking->customer_phone }}</span>
                    </div>
                    @if ($booking->pickup_location)
                        <div class="flex justify-between gap-3">
                            <span class="text-zinc-400">مكان الاستلام:</span>
                            <span class="font-semibold text-zinc-200 text-left">{{ $booking->pickup_location }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-zinc-400">الفترة:</span>
                        <span class="font-semibold text-zinc-200" dir="ltr">
                            {{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-400">عدد الأيام:</span>
                        <span class="font-bold text-white">{{ $booking->total_days }} أيام</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-400">المجموع الكلي:</span>
                        <span class="font-bold text-white">{{ number_format($booking->total_price, 0) }} درهم</span>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-amber-500/10 border border-[#E8C87A]/35 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-[#F9E8B8]">التسبيق المطلوب (30%)</div>
                        <div class="text-[11px] text-zinc-400 mt-0.5">لتثبيت السيارة وحجز التواريخ</div>
                    </div>
                    <div class="text-xl font-black text-[#E8C87A]">
                        {{ number_format($booking->deposit_amount, 0) }} درهم
                    </div>
                </div>

                <button type="button"
                        id="copyLinkBtn"
                        data-url="{{ route('bookings.deposit.show', $booking->reference) }}"
                        class="w-full py-2.5 px-4 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-xs font-bold text-zinc-200 flex items-center justify-center gap-2 transition cursor-pointer">
                    <i class="fa-solid fa-link text-[#E8C87A]"></i>
                    <span id="copyLinkText">نسخ رابط متابعة الحجز</span>
                </button>
            </div>

            <!-- Right: Payment Instructions + Upload Receipt Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Transfer Details Card -->
                <div class="p-6 rounded-2xl bg-[#121216] border border-[#E8C87A]/30 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-800 pb-3">
                        <h2 class="text-lg font-black text-white">معلومات التحويل البنكي ووكالات الإرسال</h2>
                        <span class="text-xs text-zinc-400">المرجع: <strong class="text-[#F9E8B8] font-mono">{{ $booking->reference }}</strong></span>
                    </div>

                    <!-- Beneficiary -->
                    <div class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-zinc-400">اسم المستفيد (Bénéficiaire)</span>
                        <span class="font-mono text-sm font-black text-[#F9E8B8] tracking-wide">{{ $beneficiaryName }}</span>
                    </div>

                    <!-- RIB -->
                    <div class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-zinc-400">RIB</span>
                            <button type="button"
                                    data-copy="{{ $ribValue }}"
                                    class="copy-btn px-3 py-1 rounded-lg bg-[#E8C87A]/15 hover:bg-[#E8C87A]/25 text-[#F9E8B8] text-xs font-bold border border-[#E8C87A]/30 transition cursor-pointer">
                                <span>نسخ RIB</span>
                            </button>
                        </div>
                        <div class="font-mono text-sm sm:text-base font-bold text-white tracking-wider break-all select-all" dir="ltr">
                            {{ $ribValue }}
                        </div>
                    </div>

                    <!-- BIC / SWIFT -->
                    <div class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-zinc-400">BIC / SWIFT</span>
                            <button type="button"
                                    data-copy="{{ $swiftValue }}"
                                    class="copy-btn px-3 py-1 rounded-lg bg-[#E8C87A]/15 hover:bg-[#E8C87A]/25 text-[#F9E8B8] text-xs font-bold border border-[#E8C87A]/30 transition cursor-pointer">
                                <span>نسخ SWIFT</span>
                            </button>
                        </div>
                        <div class="font-mono text-sm sm:text-base font-bold text-white tracking-wider select-all" dir="ltr">
                            {{ $swiftValue }}
                        </div>
                    </div>

                    <!-- CashPlus, Wafacash & International Transfer Agencies -->
                    <div class="p-4 rounded-xl bg-zinc-900/70 border border-zinc-800 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#F9E8B8]">وكالات وشبكات تحويل الأموال (CashPlus / Wafacash / التحويل الدولي)</span>
                        </div>
                        <p class="text-xs text-zinc-400 leading-relaxed">
                            يمكنك إرسال مبلغ التسبيق عبر <strong class="text-zinc-200">CashPlus</strong> أو <strong class="text-zinc-200">Wafacash</strong> أو أي من شبكات التحويل التالية:
                        </p>
                        <div class="flex flex-wrap gap-2 pt-0.5">
                            @foreach ($transferAgencies as $agency)
                                <span class="px-3 py-1 rounded-full bg-zinc-900 border border-zinc-700/80 text-xs font-semibold text-zinc-200">
                                    {{ $agency }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Phone & WhatsApp -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                        <div class="p-4 rounded-xl bg-zinc-900/80 border border-zinc-800 space-y-1.5">
                            <div class="text-xs font-bold text-zinc-400">TÉLÉPHONE</div>
                            <a href="tel:0649491043"
                               class="inline-flex items-center gap-2 font-mono text-sm font-bold text-white hover:text-[#E8C87A] transition"
                               dir="ltr">
                                <i class="fa-solid fa-phone text-[#E8C87A] text-xs"></i>
                                <span>{{ $phoneDisplay }}</span>
                            </a>
                        </div>

                        <div class="p-4 rounded-xl bg-zinc-900/80 border border-zinc-800 space-y-1.5">
                            <div class="text-xs font-bold text-zinc-400">WHATSAPP</div>
                            <a href="{{ $whatsappUrl }}"
                               target="_blank"
                               rel="noopener"
                               class="inline-flex items-center gap-2 font-mono text-sm font-bold text-emerald-300 hover:text-emerald-200 transition"
                               dir="ltr">
                                <i class="fa-brands fa-whatsapp text-emerald-400 text-sm"></i>
                                <span>{{ $whatsappDisplay }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Upload Deposit Receipt Form -->
                @if ($booking->status === 'awaiting_deposit')
                    <form method="POST"
                          action="{{ route('bookings.deposit.confirm', $booking->reference) }}"
                          enctype="multipart/form-data"
                          class="p-6 rounded-2xl bg-[#121216] border border-zinc-800 space-y-5">
                        @csrf

                        <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                            <div>
                                <h2 class="text-lg font-black text-white">رفع وصل أو سكرينشوت التسبيق</h2>
                                <p class="text-xs text-zinc-400 mt-0.5">الصيغ المسموحة: JPG, JPEG, PNG, WEBP — الحد الأقصى 4MB</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">طريقة الإرسال (اختياري)</label>
                                <select name="payment_method"
                                        class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                                    <option value="">اختر طريقة التحويل</option>
                                    <option value="rib" {{ old('payment_method') === 'rib' ? 'selected' : '' }}>تحويل بنكي (RIB / SWIFT)</option>
                                    <option value="cashplus" {{ old('payment_method') === 'cashplus' ? 'selected' : '' }}>CashPlus</option>
                                    <option value="wafacash" {{ old('payment_method') === 'wafacash' ? 'selected' : '' }}>Wafacash</option>
                                    <option value="western_union" {{ old('payment_method') === 'western_union' ? 'selected' : '' }}>Western Union</option>
                                    <option value="moneygram" {{ old('payment_method') === 'moneygram' ? 'selected' : '' }}>MoneyGram</option>
                                    <option value="ria" {{ old('payment_method') === 'ria' ? 'selected' : '' }}>Ria Money Transfer</option>
                                    <option value="sendwave" {{ old('payment_method') === 'sendwave' ? 'selected' : '' }}>Sendwave</option>
                                    <option value="moneytrans" {{ old('payment_method') === 'moneytrans' ? 'selected' : '' }}>Moneytrans</option>
                                    <option value="transfast" {{ old('payment_method') === 'transfast' ? 'selected' : '' }}>Transfast</option>
                                    <option value="worldremit" {{ old('payment_method') === 'worldremit' ? 'selected' : '' }}>WorldRemit</option>
                                    <option value="remitly" {{ old('payment_method') === 'remitly' ? 'selected' : '' }}>Remitly</option>
                                    <option value="taptap_send" {{ old('payment_method') === 'taptap_send' ? 'selected' : '' }}>Taptap Send</option>
                                    <option value="myeasytransfer" {{ old('payment_method') === 'myeasytransfer' ? 'selected' : '' }}>MyEasyTransfer</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">مرجع التحويل البنكي / الوكالة (اختياري)</label>
                                <input type="text"
                                       name="transfer_reference"
                                       value="{{ old('transfer_reference') }}"
                                       placeholder="مثال: VIR-98412 أو رقم الوصل"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-zinc-900 border border-zinc-700 text-sm text-white focus:border-[#E8C87A] focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs text-zinc-400 mb-1.5 font-semibold">صورة الوصل أو لقطة الشاشة (إجباري)</label>
                            <input type="file"
                                   name="deposit_receipt"
                                   accept="image/jpeg,image/png,image/webp"
                                   required
                                   class="w-full text-xs text-zinc-300 p-3 rounded-xl bg-zinc-900 border border-dashed border-zinc-700 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#E8C87A]/15 file:text-[#F9E8B8] hover:file:bg-[#E8C87A]/25 cursor-pointer">
                        </div>

                        <button type="submit"
                                class="w-full py-3.5 rounded-xl btn-gold text-sm flex items-center justify-center gap-2 cursor-pointer">
                            <span>إرسال وصل التسبيق وتأكيد الطلب</span>
                            <i class="fa-solid fa-check-circle text-sm"></i>
                        </button>
                    </form>
                @else
                    <div class="p-6 rounded-2xl bg-[#121216] border border-zinc-800 text-sm text-zinc-300 space-y-2">
                        <div class="font-bold text-white">حالة الحجز الحالية: {{ $statusBadge['label'] }}</div>
                        <p class="text-xs text-zinc-400 leading-relaxed">
                            هذا الحجز لم يعد في مرحلة استقبال وصل التسبيق. إذا احتجت لأي مساعدة، تواصل مع الوكالة واذكر كود المرجع <strong class="font-mono text-[#E8C87A]">{{ $booking->reference }}</strong>.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyLinkBtn = document.getElementById('copyLinkBtn');
    const copyLinkText = document.getElementById('copyLinkText');

    function copyToClipboard(text, onSuccess) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(onSuccess);
            return;
        }
        const temp = document.createElement('textarea');
        temp.value = text;
        temp.style.position = 'fixed';
        temp.style.opacity = '0';
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        onSuccess();
    }

    document.querySelectorAll('.copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const labelEl = btn.querySelector('span');
            copyToClipboard(btn.dataset.copy, function () {
                if (!labelEl) return;
                const prev = labelEl.textContent;
                labelEl.textContent = 'تم النسخ ✓';
                setTimeout(() => { labelEl.textContent = prev; }, 2000);
            });
        });
    });

    if (copyLinkBtn && copyLinkText) {
        copyLinkBtn.addEventListener('click', function () {
            copyToClipboard(copyLinkBtn.dataset.url, function () {
                const prev = copyLinkText.textContent;
                copyLinkText.textContent = 'تم نسخ الرابط ✓';
                setTimeout(() => { copyLinkText.textContent = prev; }, 2000);
            });
        });
    }
});
</script>
@endsection