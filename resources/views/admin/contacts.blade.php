@extends('layouts.app')

@section('title', 'رسائل الزبناء | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))

@section('content')
<div class="w-[85%] max-w-7xl mx-auto pt-28 sm:pt-32 pb-16 space-y-8">
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-zinc-800">
        <div>
            <div class="text-xs font-bold text-[#E8C87A] mb-1">لوحة الإدارة</div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">رسائل الزبناء</h1>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span class="px-3.5 py-2 rounded-xl bg-zinc-900 border border-[#E8C87A]/30 text-xs font-bold text-[#F9E8B8]">
                إجمالي الرسائل: {{ $contacts->count() }}
            </span>

            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-xs sm:text-sm font-bold text-zinc-200 transition">
                العودة إلى لوحة التحكم
            </a>
        </div>
    </div>

    <!-- Flash Message -->
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/40 text-xs sm:text-sm text-emerald-200 font-bold flex items-center gap-2.5">
            <i class="fa-solid fa-circle-check text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Messages Table / List -->
    <div class="rounded-2xl bg-[#121216] border border-[#E8C87A]/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-zinc-900 border-b border-zinc-800 text-xs text-[#F9E8B8]">
                        <th class="py-3.5 px-4 font-extrabold">المرسل</th>
                        <th class="py-3.5 px-4 font-extrabold">البريد الإلكتروني</th>
                        <th class="py-3.5 px-4 font-extrabold">الموضوع</th>
                        <th class="py-3.5 px-4 font-extrabold">الرسالة</th>
                        <th class="py-3.5 px-4 font-extrabold">التاريخ</th>
                        <th class="py-3.5 px-4 font-extrabold text-left">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80 text-xs sm:text-sm">
                    @forelse ($contacts as $contact)
                        <tr class="hover:bg-zinc-900/45 transition align-top">
                            <td class="py-4 px-4 font-bold text-white whitespace-nowrap">
                                {{ $contact->name }}
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap" dir="ltr">
                                <div class="inline-flex items-center gap-2 font-mono text-xs text-zinc-200">
                                    <a href="mailto:{{ $contact->email }}?subject={{ urlencode('رد بخصوص: ' . $contact->subject) }}"
                                       class="hover:text-[#E8C87A] transition">
                                        {{ $contact->email }}
                                    </a>
                                    <button type="button"
                                            data-copy="{{ $contact->email }}"
                                            class="copy-email-btn px-2 py-1 rounded-md bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-[11px] font-sans font-bold text-[#F9E8B8] cursor-pointer transition">
                                        <span>نسخ</span>
                                    </button>
                                </div>
                            </td>

                            <td class="py-4 px-4 font-bold text-[#F9E8B8]">
                                {{ $contact->subject }}
                            </td>

                            <td class="py-4 px-4 text-zinc-300 max-w-md leading-relaxed whitespace-pre-line">
                                {{ $contact->message }}
                            </td>

                            <td class="py-4 px-4 font-mono text-xs text-zinc-400 whitespace-nowrap" dir="ltr">
                                {{ $contact->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap text-left">
                                <div class="inline-flex items-center gap-2">
                                    <a href="mailto:{{ $contact->email }}?subject={{ urlencode('رد بخصوص: ' . $contact->subject) }}"
                                       class="px-3 py-1.5 rounded-lg bg-[#E8C87A]/15 hover:bg-[#E8C87A]/25 border border-[#E8C87A]/35 text-xs font-bold text-[#F9E8B8] transition">
                                        رد
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.contacts.destroy', $contact) }}"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟');">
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
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center text-zinc-400">
                                لا توجد رسائل واردة حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function copyText(text, onDone) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(onDone);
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
        onDone();
    }

    document.querySelectorAll('.copy-email-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const label = btn.querySelector('span');
            copyText(btn.dataset.copy, function () {
                if (!label) return;
                const old = label.textContent;
                label.textContent = 'تم ✓';
                setTimeout(() => { label.textContent = old; }, 1600);
            });
        });
    });
});
</script>
@endsection