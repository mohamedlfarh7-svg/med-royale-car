@extends('layouts.app')

@section('title', 'اتصل بنا | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))
@section('meta_description', 'تواصل مع MED ROYALE CAR في طنجة عبر الهاتف، الواتساب، أو البريد الإلكتروني للاستفسار أو حجز سيارة فاخرة.')

@php
    $agencyName = $settings?->company_name ?? 'MED ROYALE CAR';
    $phoneDisplay = '06 49 49 10 43';
    $phoneRaw = '0649491043';
    $whatsappDisplay = '+44 7960 412207';
    $whatsappNumber = '447960412207';
    $emailAddress = 'draees43@gmail.com';
    $locationLabel = 'طنجة، المغرب (Tanger)';
    $whatsappText = urlencode("السلام عليكم {$agencyName}، أود الاستفسار بخصوص كراء سيارة.");
    $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$whatsappText}";
@endphp

@section('content')
<style>
  .reveal { opacity:0; transform: translateY(35px); transition: all .9s cubic-bezier(.22,1,.36,1); }
  .reveal.active { opacity:1; transform: translateY(0); }
  .gold-line { width:60px; height:2px; background: linear-gradient(90deg, #E8C87A, transparent); }
  .gold-line-center { width:80px; height:3px; background: linear-gradient(90deg, transparent, #E8C87A, transparent); border-radius:99px; }

  .field { position: relative; }
  .field label {
    display:block; font-size:11px; font-weight:800; color:#F9E8B8;
    margin-bottom:8px; letter-spacing:.03em;
  }
  .field .input-wrap { position: relative; display: block; }
  .field input, .field textarea {
    width:100%;
    background: rgba(255,255,255,.03);
    border:1px solid rgba(255,255,255,.10);
    border-radius: 16px;
    padding: 15px 16px 15px 46px;
    color:#fff;
    font-size:14px;
    transition:.3s;
    outline:none;
  }
  .field input:focus, .field textarea:focus {
    border-color: rgba(232,200,122,.6);
    background: rgba(232,200,122,.04);
    box-shadow: 0 0 0 4px rgba(232,200,122,.12), 0 10px 30px rgba(0,0,0,.3);
    transform: translateY(-1px);
  }
  .field .field-icon {
    position:absolute;
    left:16px;
    top:17px;
    color:#8b8b93;
    font-size:14px;
    transition:.3s;
    pointer-events:none;
    line-height:1;
  }
  .field input:focus ~ .field-icon,
  .field textarea:focus ~ .field-icon {
    color:#E8C87A;
  }
  .field ::placeholder { color:#6b6b72; }

  .contact-row {
    display:flex; align-items:center; gap:16px; padding: 20px 4px;
    border-bottom:1px solid rgba(255,255,255,.07); transition:.3s;
  }
  .contact-row:hover {
    background: linear-gradient(90deg, rgba(232,200,122,.06), transparent);
    padding-right:12px;
  }
  .contact-row:last-child { border-bottom:0; }

  .icon-circle {
    width:54px; height:54px; min-width:54px; border-radius:99px;
    background: linear-gradient(145deg, rgba(232,200,122,.18), rgba(232,200,122,.05));
    border:1px solid rgba(232,200,122,.35);
    display:flex; align-items:center; justify-content:center;
    color:#E8C87A; font-size:18px;
  }

  @keyframes pulseDot {
    0%{box-shadow:0 0 0 0 rgba(52,211,153,.6)}
    100%{box-shadow:0 0 0 10px rgba(52,211,153,0)}
  }
  .live-dot {
    width:9px; height:9px; background:#34d399; border-radius:99px;
    animation: pulseDot 1.8s infinite; display:inline-block;
  }

  .floating-wa {
    position: fixed;
    bottom: 24px;
    left: 24px;
    z-index: 45;
    width: 56px;
    height: 56px;
    border-radius: 9999px;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    box-shadow: 0 14px 32px rgba(22, 163, 74, 0.45);
    border: 1px solid rgba(255, 255, 255, 0.25);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .floating-wa:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 18px 40px rgba(22, 163, 74, 0.6);
  }
</style>

<div class="w-full max-w-[1280px] mx-auto pt-28 sm:pt-36 pb-20 px-5 sm:px-8 space-y-16 overflow-hidden">

    <div class="text-center max-w-2xl mx-auto space-y-4 reveal">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/[0.05] border border-[#E8C87A]/30 text-[#F9E8B8] text-[11px] font-bold tracking-wider">
            <span class="live-dot"></span> متواجدون الآن • خدمة 24/7 • طنجة
        </span>
        <h1 class="text-4xl sm:text-6xl font-black text-white leading-[1.1]">تواصل <span class="gold italic">معنا</span></h1>
        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed">فريق <strong class="text-white">{{ $agencyName }}</strong> رهن إشارتكم للرد على استفساراتكم وطلبات الحجز.</p>
        <div class="gold-line-center mx-auto"></div>
    </div>

    @if(session('success'))
        <div class="max-w-4xl mx-auto p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-sm text-emerald-200 font-bold flex items-center gap-3 reveal">
            <i class="fa-solid fa-circle-check text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-4xl mx-auto p-4 rounded-2xl bg-red-500/10 border border-red-500/30 text-sm text-red-200 space-y-1 reveal">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

        <div class="lg:col-span-5 space-y-8 reveal">
            <div>
                <div class="contact-row">
                    <div class="icon-circle"><i class="fa-solid fa-phone"></i></div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[11px] font-bold text-zinc-400 block">الهاتف المباشر • TÉLÉPHONE</span>
                        <a href="tel:{{ $phoneRaw }}" dir="ltr" class="text-lg font-black text-white hover:text-[#E8C87A] transition block">{{ $phoneDisplay }}</a>
                    </div>
                    <button type="button"
                            data-copy="{{ $phoneDisplay }}"
                            aria-label="نسخ رقم الهاتف"
                            class="copy-info-btn w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-[#F9E8B8] flex items-center justify-center cursor-pointer transition">
                        <i class="fa-regular fa-copy text-sm"></i>
                    </button>
                </div>

                <div class="contact-row">
                    <div class="icon-circle" style="border-color:rgba(52,211,153,.4); background:rgba(16,185,129,.1); color:#6ee7b7;"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[11px] font-bold text-zinc-400 block">واتساب • WHATSAPP</span>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" dir="ltr" class="text-lg font-black text-emerald-300 hover:text-emerald-200 block">{{ $whatsappDisplay }}</a>
                        <span class="text-[11px] text-emerald-400/80">تواصل مباشر وفوري</span>
                    </div>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-full bg-emerald-500 text-white text-xs font-black hover:bg-emerald-400 transition shrink-0">
                        مراسلة
                    </a>
                </div>

                <div class="contact-row">
                    <div class="icon-circle"><i class="fa-solid fa-envelope"></i></div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[11px] font-bold text-zinc-400 block">البريد الإلكتروني • EMAIL</span>
                        <a href="mailto:{{ $emailAddress }}" dir="ltr" class="text-[15px] font-bold text-white hover:text-[#E8C87A] truncate block">{{ $emailAddress }}</a>
                    </div>
                    <button type="button"
                            data-copy="{{ $emailAddress }}"
                            aria-label="نسخ البريد الإلكتروني"
                            class="copy-info-btn w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 text-[#F9E8B8] flex items-center justify-center cursor-pointer transition">
                        <i class="fa-regular fa-copy text-sm"></i>
                    </button>
                </div>

                <div class="contact-row">
                    <div class="icon-circle"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="flex-1">
                        <span class="text-[11px] font-bold text-zinc-400 block">المقر والمدينة</span>
                        <p class="font-black text-white">{{ $locationLabel }}</p>
                        <p class="text-xs text-zinc-400">التوصيل متوفر لمطار طنجة ابن بطوطة والفنادق</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-6 pt-2">
                <div><p class="text-2xl font-black text-white">24/7</p><p class="text-[11px] text-zinc-400">خدمة متواصلة</p></div>
                <div class="w-px bg-white/10"></div>
                <div><p class="text-2xl font-black text-white">5 min</p><p class="text-[11px] text-zinc-400">معدل الرد</p></div>
                <div class="w-px bg-white/10"></div>
                <div><p class="text-2xl font-black text-[#E8C87A]">4.9 ★</p><p class="text-[11px] text-zinc-400">تقييم الزبناء</p></div>
            </div>
        </div>

        <div class="lg:col-span-7 reveal">
            <div class="space-y-2 pb-6">
                <span class="text-xs font-black text-[#E8C87A] tracking-widest">ENVOYEZ-NOUS UN MESSAGE</span>
                <h2 class="text-3xl font-black text-white">أرسل لنا رسالة</h2>
                <div class="gold-line"></div>
                <p class="text-sm text-zinc-400">املأ النموذج وسيتواصل معك فريقنا في أقرب وقت ممكن.</p>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="field">
                        <label for="contact_name">الاسم الكامل *</label>
                        <div class="input-wrap">
                            <input type="text" id="contact_name" name="name" value="{{ old('name') }}" required placeholder="أدخل اسمك الكامل">
                            <i class="fa-regular fa-user field-icon"></i>
                        </div>
                    </div>

                    <div class="field">
                        <label for="contact_email">البريد الإلكتروني *</label>
                        <div class="input-wrap">
                            <input type="email" id="contact_email" name="email" value="{{ old('email') }}" required dir="ltr" placeholder="example@email.com">
                            <i class="fa-regular fa-envelope field-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label for="contact_subject">الموضوع *</label>
                    <div class="input-wrap">
                        <input type="text" id="contact_subject" name="subject" value="{{ old('subject') }}" required placeholder="مثال: استفسار حول كراء سيارة في طنجة">
                        <i class="fa-solid fa-tag field-icon"></i>
                    </div>
                </div>

                <div class="field">
                    <label for="contact_message">الرسالة *</label>
                    <div class="input-wrap">
                        <textarea id="contact_message" name="message" rows="5" required placeholder="اكتب تفاصيل طلبك أو التواريخ المطلوبة...">{{ old('message') }}</textarea>
                        <i class="fa-regular fa-message field-icon"></i>
                    </div>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <span class="text-xs text-zinc-400">
                        أو تواصل معنا مباشرة عبر <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="text-emerald-300 font-bold hover:underline">الواتساب</a>
                    </span>
                    <button type="submit" class="w-full sm:w-auto px-8 py-4 rounded-full bg-[#E8C87A] text-black text-sm font-black hover:bg-[#F9E8B8] hover:scale-[1.02] active:scale-95 transition cursor-pointer shadow-[0_15px_40px_rgba(232,200,122,.25)] flex items-center justify-center gap-2">
                        <span>إرسال الرسالة</span>
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-x-6 gap-y-2 text-[11px] text-zinc-500">
                <span>بياناتك محمية</span>
                <span>رد سريع مضمون</span>
                <span>{{ $locationLabel }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Floating WhatsApp Button -->
<a href="{{ $whatsappUrl }}"
   target="_blank"
   rel="noopener"
   aria-label="تواصل عبر واتساب"
   class="floating-wa">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) e.target.classList.add('active');
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

    function copyText(text, cb) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(cb);
            return;
        }
        const t = document.createElement('textarea');
        t.value = text;
        t.style.position = 'fixed';
        t.style.opacity = '0';
        document.body.appendChild(t);
        t.select();
        document.execCommand('copy');
        document.body.removeChild(t);
        cb();
    }

    document.querySelectorAll('.copy-info-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const icon = btn.querySelector('i');
            copyText(btn.dataset.copy, () => {
                if (!icon) return;
                icon.className = 'fa-solid fa-check text-sm text-emerald-300';
                setTimeout(() => {
                    icon.className = 'fa-regular fa-copy text-sm';
                }, 1600);
            });
        });
    });
});
</script>
@endsection