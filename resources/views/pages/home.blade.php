@extends('layouts.app')
@section('title', $settings->company_name ?? 'MED ROYALE CAR')
@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap');
  :root{ --gold-light:#F9E8B8; --gold:#E8C87A; --gold-dark:#C9A24B; --black:#0A0A0C; }
  *{ font-family:'Tajawal','Cairo',system-ui,sans-serif; }
  .font-ar{ font-family:'Cairo','Tajawal',system-ui,sans-serif; }
  body{ background:var(--black); color:#fff; }
  .gold-text{ background:linear-gradient(135deg,#FFF3D1,#E8C87A 55%,#C9A24B); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
  .gold-bg{ background:linear-gradient(135deg,#FFF3D1,#E8C87A,#C9A24B); }
  .section-line{ width:80px; height:3px; background:linear-gradient(90deg,transparent,#E8C87A,transparent); border-radius:99px; }
  .badge-small{ display:inline-flex; padding:6px 16px; border-radius:99px; background:rgba(255,255,255,.07); border:1px solid rgba(232,200,122,.30); color:#F9E8B8; font-size:11px; font-weight:800; }

  /* ANIMATIONS */
  @keyframes fadeUp{ from{ opacity:0; transform:translateY(35px) scale(.97); } to{ opacity:1; transform:translateY(0) scale(1); } }
  @keyframes goldGlow{ 0%,100%{ text-shadow:0 0 14px rgba(232,200,122,.35); } 50%{ text-shadow:0 0 30px rgba(232,200,122,.75); } }
  @keyframes sweep{ 0%{ transform:translateX(150%) skewX(-20deg); } 100%{ transform:translateX(-240%) skewX(-20deg); } }
  @keyframes kenBurns{ 0%{ transform:scale(1.03); } 100%{ transform:scale(1.13); } }
  @keyframes floatY{ 0%,100%{ transform:translateY(0); } 50%{ transform:translateY(-8px); } }
  @keyframes numberPop{ 0%{ transform:scale(.85); opacity:0; } 60%{ transform:scale(1.08); } 100%{ transform:scale(1); opacity:1; } }
  @keyframes marqueeLeft{ 0%{ transform:translateX(0); } 100%{ transform:translateX(-50%); } }
  @keyframes marqueeRight{ 0%{ transform:translateX(-50%); } 100%{ transform:translateX(0); } }
  @keyframes avisFloat{ 0%,100%{ transform:translate(-50%,-50%) translateZ(200px) rotateY(0deg) scale(1) translateY(0); } 50%{ transform:translate(-50%,-50%) translateZ(200px) rotateY(0deg) scale(1) translateY(-6px); } }
  .reveal{ opacity:0; } .reveal.visible{ animation:fadeUp .9s cubic-bezier(.22,1,.36,1) forwards; }
  .reveal-d1{ animation-delay:.1s; } .reveal-d2{ animation-delay:.25s; } .reveal-d3{ animation-delay:.4s; } .reveal-d4{ animation-delay:.55s; } .reveal-d5{ animation-delay:.70s; }

  /* HERO */
  #hero-3d-stage{ perspective:1600px; } .hero-3d-slide{ transform-style:preserve-3d; will-change:transform,opacity; }
  .hero-3d-slide.active img{ animation:kenBurns 2.5s ease-in-out infinite alternate; } .hero-3d-slide img{ filter:contrast(1.08) saturate(1.05) brightness(.92); }
  .btn-pro{ position:relative; overflow:hidden; background:transparent!important; border:none!important; box-shadow:none!important; color:var(--gold-light); animation:goldGlow 3.2s ease-in-out infinite; transition:all .35s ease; }
  .btn-pro::before{ content:''; position:absolute; inset:0; width:60%; background:linear-gradient(90deg,transparent,rgba(249,232,184,.28),transparent); transform:translateX(150%) skewX(-20deg); pointer-events:none; }
  .btn-pro::after{ content:''; position:absolute; bottom:5px; right:14px; left:14px; height:2px; border-radius:99px; background:linear-gradient(90deg,transparent,var(--gold),transparent); transform:scaleX(.30); opacity:.60; transition:all .4s ease; }
  .btn-pro:hover::before{ animation:sweep .9s ease; } .btn-pro:hover::after{ transform:scaleX(1); opacity:1; } .btn-pro:hover{ transform:translateY(-3px); color:#fff; }
  .btn-pro .icon{ transition:transform .35s ease; } .btn-pro:hover .icon{ transform:translateX(-6px); }
  .btn-pro-secondary{ color:#F5F5F5; animation:none; } .btn-pro-secondary::after{ background:linear-gradient(90deg,transparent,rgba(255,255,255,.7),transparent); }
  .badge-pro{ background:rgba(255,255,255,.08); backdrop-filter:blur(12px); border:1px solid rgba(232,200,122,.35); box-shadow:0 8px 24px rgba(0,0,0,.25), inset 0 1px 0 rgba(255,255,255,.15); }

  /* STATS */
  .stat-item{ background:transparent!important; border:none!important; box-shadow:none!important; }
  .stats-number{ background:linear-gradient(135deg,#FFF3D1,#E8C87A 55%,#C9A24B); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; font-variant-numeric:tabular-nums; animation:goldGlow 2.8s ease-in-out infinite; display:inline-block; }
  .stat-item.visible .stats-number{ animation:numberPop .7s cubic-bezier(.22,1,.36,1) forwards, goldGlow 2.8s ease-in-out infinite .7s; }
  .stat-item.visible{ animation:fadeUp .8s cubic-bezier(.22,1,.36,1) forwards, floatY 4s ease-in-out infinite 1s; }
  .stat-line{ width:42px; height:2px; margin:12px auto 0; background:linear-gradient(90deg,transparent,#E8C87A,transparent); border-radius:99px; }

  /* BRANDS */
  .marquee-wrap{ overflow:hidden; -webkit-mask-image:linear-gradient(to right, transparent, black 6%, black 94%, transparent); mask-image:linear-gradient(to right, transparent, black 6%, black 94%, transparent); }
  .marquee-track{ display:flex; gap:16px; width:max-content; animation:marqueeLeft 35s linear infinite; will-change:transform; padding:4px 0; }
  .marquee-track.reverse{ animation-name:marqueeRight; animation-duration:38s; }
  .brand-item{ flex-shrink:0; width:200px; background:linear-gradient(145deg, rgba(255,255,255,.09), rgba(255,255,255,.02)); backdrop-filter:blur(14px); border:1px solid rgba(232,200,122,.20); border-radius:20px; padding:20px 14px 18px; text-align:center; transition:all .35s ease; }
  .brand-item:hover{ transform:translateY(-4px) scale(1.03); border-color:rgba(232,200,122,.60); box-shadow:0 16px 34px rgba(0,0,0,.45), 0 0 22px rgba(232,200,122,.20); }
  .brand-logo-wrap{ width:64px; height:64px; margin:0 auto 12px; background:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; padding:10px; box-shadow:0 8px 20px rgba(0,0,0,.35), 0 0 0 3px rgba(232,200,122,.25); }
  .brand-logo-wrap img{ width:100%; height:100%; object-fit:contain; }
  .brand-name{ font-size:17px; font-weight:900; color:#fff; } .brand-sub{ font-size:11px; color:#A1A1AA; margin-top:5px; font-weight:600; }
  .brand-item-small{ width:190px; padding:14px 12px; border-radius:16px; } .brand-item-small .brand-name{ font-size:13px; }

  /* CARS */
  .car-card{ background:linear-gradient(145deg, rgba(255,255,255,.09), rgba(255,255,255,.02)); border:1px solid rgba(232,200,122,.20); border-radius:24px; overflow:hidden; backdrop-filter:blur(14px); transition:all .5s cubic-bezier(.22,1,.36,1); }
  .car-card:hover{ transform:translateY(-8px); border-color:rgba(232,200,122,.55); box-shadow:0 22px 44px rgba(0,0,0,.45), 0 0 28px rgba(232,200,122,.18); }
  .car-badge{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; padding:6px 14px; border-radius:99px; font-size:12px; font-weight:900; box-shadow:0 6px 16px rgba(0,0,0,.35); }
  .spec-box{ background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); border-radius:14px; padding:10px 6px; text-align:center; }
  .btn-gold-pro{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; font-weight:900; transition:all .3s; box-shadow:0 8px 22px rgba(232,200,122,.30); }
  .btn-gold-pro:hover{ transform:translateY(-2px); box-shadow:0 14px 30px rgba(232,200,122,.45); }
  .reveal-car{ opacity:0; transform:translateY(30px); transition:all .8s cubic-bezier(.22,1,.36,1); } .reveal-car.visible{ opacity:1; transform:translateY(0); }

  /* SERVICES ZIGZAG */
  .timeline-zigzag{ position:relative; display:flex; flex-direction:column; }
  .timeline-zigzag::before{ content:''; position:absolute; top:10px; bottom:10px; right:50%; transform:translateX(50%); width:2px; background:rgba(255,255,255,.10); border-radius:99px; }
  .timeline-zigzag-progress{ position:absolute; top:10px; right:50%; transform:translateX(50%); width:2px; height:0%; background:linear-gradient(to bottom, #FFF3D1, #E8C87A, #C9A24B); box-shadow:0 0 18px rgba(232,200,122,.70); transition:height .15s linear; z-index:1; }
  .zigzag-item{ position:relative; width:calc(50% - 36px); opacity:0; transform:translateY(40px); transition:all .9s cubic-bezier(.22,1,.36,1); }
  .zigzag-item.visible{ opacity:1; transform:translateY(0); }
  .zigzag-item:nth-child(odd){ align-self:flex-start; margin-left:auto; }
  .zigzag-item:nth-child(even){ align-self:flex-end; margin-right:auto; margin-top:-30px; }
  .zigzag-item + .zigzag-item{ margin-top:28px; } .zigzag-item:nth-child(even) + .zigzag-item{ margin-top:28px; }
  .zigzag-dot{ position:absolute; top:36px; width:16px; height:16px; border-radius:50%; background:#0A0A0C; border:2px solid rgba(232,200,122,.40); transition:all .5s ease; z-index:2; }
  .zigzag-item:nth-child(odd) .zigzag-dot{ left:-44px; } .zigzag-item:nth-child(even) .zigzag-dot{ right:-44px; }
  .zigzag-item.visible .zigzag-dot{ background:#E8C87A; border-color:#E8C87A; box-shadow:0 0 0 6px rgba(232,200,122,.18), 0 0 20px rgba(232,200,122,.60); }
  .zigzag-card{ position:relative; overflow:hidden; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.08); backdrop-filter:blur(8px); border-radius:22px; padding:26px 24px; transition:all .5s ease; }
  .zigzag-card::before{ content:''; position:absolute; top:0; right:0; left:0; height:1px; background:linear-gradient(90deg,transparent,rgba(232,200,122,.60),transparent); opacity:0; transition:opacity .5s; }
  .zigzag-card:hover{ background:rgba(255,255,255,.06); border-color:rgba(232,200,122,.45); transform:translateY(-4px); box-shadow:0 18px 36px rgba(0,0,0,.35), 0 0 24px rgba(232,200,122,.12); }
  .zigzag-card:hover::before{ opacity:1; }
  .zigzag-num{ font-size:52px; line-height:1; font-weight:900; color:transparent; -webkit-text-stroke:1.5px rgba(232,200,122,.55); transition:all .5s; }
  .zigzag-card:hover .zigzag-num{ color:rgba(232,200,122,.90); -webkit-text-stroke:1.5px #E8C87A; text-shadow:0 0 22px rgba(232,200,122,.45); }
  .zigzag-title{ font-size:21px; font-weight:900; color:#fff; margin-top:14px; } .zigzag-card:hover .zigzag-title{ color:#F9E8B8; }
  .zigzag-desc{ color:#A1A1AA; font-size:14px; line-height:1.85; margin-top:8px; }
  .zigzag-tag{ display:inline-block; padding:5px 12px; border-radius:99px; border:1px solid rgba(232,200,122,.25); background:rgba(232,200,122,.07); color:#F9E8B8; font-size:11px; font-weight:800; margin-top:12px; }

  /* EXPERIENCE */
  .exp-img-wrap{ position:relative; border-radius:24px; overflow:hidden; border:1px solid rgba(232,200,122,.30); box-shadow:0 24px 50px rgba(0,0,0,.5); }
  .exp-img-wrap img{ width:100%; height:100%; object-fit:cover; transition:transform .8s ease; display:block; }
  .exp-img-wrap:hover img{ transform:scale(1.06); }
  .exp-img-wrap::after{ content:''; position:absolute; inset:0; background:linear-gradient(to top, rgba(10,10,12,.55), transparent 55%); pointer-events:none; }
  .exp-point{ display:flex; gap:14px; align-items:flex-start; }
  .exp-dot{ width:10px; height:10px; margin-top:8px; flex-shrink:0; border-radius:50%; background:#E8C87A; box-shadow:0 0 12px rgba(232,200,122,.70); }
  .exp-point p{ font-size:15px; font-weight:700; color:#E8E9EC; line-height:1.7; }

  /* AVIS 3D */
  .avis-3d-stage{ perspective:1600px; overflow:hidden; }
  .avis-3d-wrap{ position:relative; height:380px; transform-style:preserve-3d; }
  .avis-card-3d{ position:absolute; top:50%; left:50%; width:330px; max-width:86vw; transform-style:preserve-3d; cursor:pointer; will-change:transform; background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.09); backdrop-filter:blur(14px); border-radius:24px; padding:26px 24px; text-align:center; transition:transform .9s cubic-bezier(.22,1,.36,1), opacity .9s, background .5s, border-color .5s, box-shadow .5s; }
  .avis-card-3d.active{ background:linear-gradient(145deg, rgba(255,255,255,.10), rgba(255,255,255,.03)); border-color:rgba(232,200,122,.55); box-shadow:0 24px 50px rgba(0,0,0,.55), 0 0 30px rgba(232,200,122,.18); animation:avisFloat 4s ease-in-out infinite; }
  .avis-card-3d:not(.active){ opacity:.45; filter:blur(.5px) brightness(.80); } .avis-card-3d:not(.active):hover{ opacity:.80; }
  .avis-avatar{ width:64px; height:64px; margin:0 auto; border-radius:50%; background:linear-gradient(135deg,#FFF3D1,#E8C87A,#C9A24B); color:#0A0A0C; font-size:24px; font-weight:900; display:flex; align-items:center; justify-content:center; box-shadow:0 10px 22px rgba(232,200,122,.35), 0 0 0 3px rgba(232,200,122,.20); }
  .avis-stars{ color:#E8C87A; font-size:16px; letter-spacing:3px; text-shadow:0 0 12px rgba(232,200,122,.50); margin-top:14px; }
  .avis-text{ color:#E8E9EC; font-size:14px; line-height:1.9; margin-top:14px; min-height:84px; }
  .avis-name{ font-weight:900; font-size:16px; color:#fff; margin-top:16px; } .avis-city{ font-size:11px; color:#A1A1AA; margin-top:3px; }
  .avis-dot-btn{ width:10px; height:10px; border-radius:99px; background:rgba(255,255,255,.20); transition:all .4s; cursor:pointer; border:none; padding:0; }
  .avis-dot-btn.active{ width:30px; background:#E8C87A; box-shadow:0 0 12px rgba(232,200,122,.60); }
  .avis-arrow-btn{ width:46px; height:46px; border-radius:50%; border:1px solid rgba(232,200,122,.40); background:rgba(255,255,255,.04); color:#F9E8B8; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .35s; }
  .avis-arrow-btn:hover{ background:#E8C87A; color:#0A0A0C; transform:scale(1.08); box-shadow:0 10px 22px rgba(232,200,122,.35); }

  /* FAQ */
  .faq-item{ background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.08); backdrop-filter:blur(10px); border-radius:18px; overflow:hidden; transition:all .4s; }
  .faq-item.open{ background:rgba(255,255,255,.06); border-color:rgba(232,200,122,.45); box-shadow:0 14px 30px rgba(0,0,0,.35); }
  .faq-btn{ width:100%; display:flex; align-items:center; justify-content:space-between; gap:16px; text-align:right; padding:20px 22px; cursor:pointer; background:none; border:none; color:#fff; }
  .faq-btn h3{ font-size:16px; font-weight:800; transition:color .3s; } .faq-item.open .faq-btn h3{ color:#F9E8B8; }
  .faq-icon{ width:34px; height:34px; flex-shrink:0; border-radius:50%; border:1px solid rgba(232,200,122,.40); display:flex; align-items:center; justify-content:center; font-size:18px; color:#E8C87A; transition:all .45s; }
  .faq-item.open .faq-icon{ background:#E8C87A; color:#0A0A0C; transform:rotate(45deg); border-color:#E8C87A; }
  .faq-body{ max-height:0; overflow:hidden; transition:max-height .5s cubic-bezier(.22,1,.36,1); }
  .faq-body p{ color:#A1A1AA; font-size:14px; line-height:1.9; padding:0 22px 20px; }
  .faq-highlight{ color:#F9E8B8; font-weight:800; }

  /* FOOTER */
  .footer-link{ color:#A1A1AA; font-size:14px; transition:.3s; display:block; padding:4px 0; }
  .footer-link:hover{ color:#F9E8B8; transform:translateX(-4px); }
  .footer-contact-row{ display:flex; gap:12px; align-items:flex-start; color:#E8E9EC; font-size:14px; line-height:1.7; }
  .footer-contact-dot{ width:8px; height:8px; margin-top:7px; flex-shrink:0; border-radius:50%; background:#E8C87A; box-shadow:0 0 10px rgba(232,200,122,.70); }
  .footer-brand-box{ width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg,#FFF3D1,#E8C87A,#C9A24B); color:#0A0A0C; font-size:24px; font-weight:900; display:flex; align-items:center; justify-content:center; box-shadow:0 10px 24px rgba(232,200,122,.30); }

  @media (max-width:767px){
    .timeline-zigzag::before{ right:18px; transform:none; } .timeline-zigzag-progress{ right:18px; transform:none; }
    .zigzag-item, .zigzag-item:nth-child(odd), .zigzag-item:nth-child(even){ width:100%; align-self:stretch; margin:0; padding-right:42px; }
    .zigzag-item + .zigzag-item{ margin-top:22px; }
    .zigzag-item:nth-child(odd) .zigzag-dot{ left:auto; right:-34px; top:32px; } .zigzag-item:nth-child(even) .zigzag-dot{ right:-34px; top:32px; }
    .zigzag-num{ font-size:40px; } .zigzag-title{ font-size:18px; } .zigzag-card{ padding:20px 18px; }
    .avis-3d-wrap{ height:350px; } .avis-card-3d{ width:280px; padding:22px 18px; }
    .faq-btn{ padding:16px 18px; } .faq-btn h3{ font-size:14px; }
  }
  @media (max-width:640px){
    .btn-pro{ width:100%; justify-content:center; padding:15px 10px!important; font-size:17px!important; }
    .brand-item{ width:152px; padding:16px 10px 14px; } .brand-logo-wrap{ width:50px; height:50px; padding:8px; } .brand-name{ font-size:14px; }
    .marquee-track{ gap:10px; animation-duration:26s; } .marquee-track.reverse{ animation-duration:28s; }
  }
  @media (prefers-reduced-motion:reduce){ .btn-pro,.reveal,.stat-item,.marquee-track{ animation:none!important; } .reveal,.stat-item{ opacity:1; } }
</style>

@php
  $companyName = $settings->company_name ?? 'MED ROYALE CAR';
  $brandInitial = mb_substr(trim($companyName), 0, 1) ?: 'M';
  // النمرة الجديدة - +212 649-491043
  $rawWhatsapp = '212649491043';
  $whatsappUrl = 'https://wa.me/' . $rawWhatsapp . '?text=' . urlencode('السلام عليكم ' . $companyName . '، بغيت نستفسر على كراء سيارة.');
  $whatsappDisplay = '+212 649-491043';
  $phoneDisplay = '+212 649-491043';
  $phoneRaw = '212649491043';
  $addressDisplay = $settings->address ?? 'الحسيمة، المغرب';
@endphp

<!-- ================= HERO ================= -->
<section dir="rtl" id="hero" class="relative min-h-[92svh] flex items-center overflow-hidden bg-[#0A0A0C]">
  <div class="pointer-events-none absolute inset-0 z-0 opacity-[0.03]" style="background-image:radial-gradient(circle at 1px 1px, #E8C87A 1px, transparent 0); background-size:30px 30px;"></div>
  <div class="absolute inset-0 z-0 overflow-hidden"><div id="hero-3d-stage" class="relative w-full h-full [transform-style:preserve-3d]"><div class="hero-3d-slide absolute inset-0 opacity-0 transition-[transform,opacity] duration-700 ease-[cubic-bezier(.22,1,.36,1)]"><img src="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1800&q=85" alt="مرسيدس" fetchpriority="high" class="w-full h-full object-cover"></div><div class="hero-3d-slide absolute inset-0 opacity-0 transition-[transform,opacity] duration-700 ease-[cubic-bezier(.22,1,.36,1)]"><img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1800&q=85" alt="بورش" class="w-full h-full object-cover"></div><div class="hero-3d-slide absolute inset-0 opacity-0 transition-[transform,opacity] duration-700 ease-[cubic-bezier(.22,1,.36,1)]"><img src="https://images.unsplash.com/photo-1544636331-e26879cd4d9b?auto=format&fit=crop&w=1800&q=85" alt="سوبر" class="w-full h-full object-cover"></div></div><div class="pointer-events-none absolute inset-0 bg-gradient-to-l from-[#0A0A0C]/95 via-[#0A0A0C]/70 to-[#0A0A0C]/10"></div><div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0A0A0C] via-transparent to-[#0A0A0C]/60"></div><div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_25%_30%,rgba(232,200,122,0.18),transparent_50%)]"></div></div>
  <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-14 sm:py-16 lg:py-24"><div class="max-w-3xl mx-auto lg:mx-0 text-center lg:text-right space-y-5 sm:space-y-6"><div class="reveal badge-pro inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-[#F9E8B8] text-[11px] sm:text-sm font-bold"><span class="relative flex w-2.5 h-2.5"><span class="absolute inset-0 rounded-full bg-[#E8C87A] animate-ping opacity-75"></span><span class="relative w-2.5 h-2.5 rounded-full bg-[#E8C87A]"></span></span>{{ $companyName }} • إصدار 2027 • فخامة بلا حدود</div><h1 class="reveal reveal-d1 text-[42px] leading-[1.08] sm:text-6xl lg:text-7xl xl:text-[82px] font-black tracking-tight" style="text-shadow:0 12px 40px rgba(0,0,0,.85)"><span class="block text-white">تأجير السيارات</span><span class="block gold-text pb-1">الفاخرة والرياضية</span></h1><p class="reveal reveal-d2 text-lg sm:text-2xl lg:text-[28px] font-bold text-[#F9E8B8] leading-snug" style="text-shadow:0 4px 20px rgba(0,0,0,.7)">{{ $settings->hero_subtitle ?? 'تجربة قيادة استثنائية تليق بذوقك الرفيع' }}</p><p class="reveal reveal-d3 text-[15px] sm:text-[17px] lg:text-lg text-[#E8E9EC] leading-[1.9] max-w-2xl mx-auto lg:mx-0 font-medium">{{ $settings->about_text ?? 'منذ عام 2017 ونحن نصنع الفارق في عالم التنقّل الفاخر. أكثر من 180 سيارة حديثة مختارة بعناية فائقة، مع توصيل سريع إلى الفنادق والمطارات وحجز إلكتروني سلس يمنحك راحة بال كاملة.' }}</p><div class="reveal reveal-d4 flex flex-wrap justify-center lg:justify-start gap-x-5 gap-y-2 text-[13px] sm:text-sm text-[#E8E9EC] font-semibold"><span class="inline-flex gap-2"><span class="w-2 h-2 rounded-full bg-[#E8C87A] shadow-[0_0_10px_#E8C87A]"></span>توصيل مباشر للمطار</span><span class="inline-flex gap-2"><span class="w-2 h-2 rounded-full bg-[#E8C87A] shadow-[0_0_10px_#E8C87A]"></span>صيانة دورية وحالة وكالة</span><span class="inline-flex gap-2"><span class="w-2 h-2 rounded-full bg-[#E8C87A] shadow-[0_0_10px_#E8C87A]"></span>حجز فوري ومباشر</span></div><div class="reveal reveal-d5 flex flex-col sm:flex-row flex-wrap justify-center lg:justify-start gap-1 sm:gap-6 pt-1"><a href="{{ route('cars.index') }}" class="btn-pro inline-flex gap-3 px-4 py-3.5 text-base sm:text-[19px] font-black"><span>اكتشف الأسطول الآن</span><span class="icon">←</span></a><a href="{{ route('cars.index') }}" class="btn-pro btn-pro-secondary inline-flex gap-2.5 px-4 py-3.5 text-base sm:text-[19px] font-bold"><span class="icon w-2 h-2 rounded-full bg-[#E8C87A]"></span><span>استعرض عروض 2027</span></a></div><div class="flex justify-center lg:justify-start gap-2.5 pt-2"><button type="button" data-slide="0" class="hero-dot h-2.5 w-8 rounded-full bg-[#E8C87A] transition-all duration-500"></button><button type="button" data-slide="1" class="hero-dot h-2.5 w-2.5 rounded-full bg-white/30"></button><button type="button" data-slide="2" class="hero-dot h-2.5 w-2.5 rounded-full bg-white/30"></button></div></div></div>
</section>

<!-- ================= STATS ================= -->
<section id="stats" class="relative py-12 sm:py-16 overflow-hidden bg-[#0A0A0C]"><div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div><div class="relative max-w-7xl mx-auto px-4 sm:px-6"><div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">@foreach($stats as $stat)<div class="stat-item text-center opacity-0"><h2 class="stats-number text-[42px] sm:text-6xl lg:text-[64px] font-black leading-none"><span class="counter" data-target="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">0</span></h2><div class="stat-line"></div><p class="mt-3 text-[14px] sm:text-base text-white font-bold">{{ $stat['label'] }}</p><p class="text-[11px] sm:text-xs text-zinc-400 mt-1">{{ $stat['sub'] }}</p></div>@endforeach</div></div></section>

<!-- ================= BRANDS ================= -->
<section class="relative py-14 sm:py-20 bg-[#0A0A0C] overflow-hidden" dir="rtl"><div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div><div class="relative max-w-7xl mx-auto px-4 sm:px-6"><div class="text-center mb-10"><span class="badge-small">أسطولنا من أفضل الماركات العالمية</span><h2 class="text-[34px] sm:text-5xl font-black text-white mt-4">أشهر العلامات <span class="gold-text">التجارية</span></h2><div class="section-line mt-5"></div><p class="text-zinc-400 text-[13px] sm:text-base mt-4">{{ count($brands) }} علامات فاخرة • شريط لا يتوقف أبدا</p></div></div><div class="marquee-wrap relative" dir="ltr"><div class="marquee-track">@foreach(array_merge($brands, $brands) as $brand)<div class="brand-item"><div class="brand-logo-wrap"><img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}" loading="lazy"></div><div class="brand-name">{{ $brand['name'] }}</div><div class="brand-sub">{{ $brand['sub'] }}</div></div>@endforeach</div></div><div class="marquee-wrap relative mt-4" dir="ltr"><div class="marquee-track reverse">@foreach(array_merge($brands, $brands) as $brand)<div class="brand-item brand-item-small"><div class="brand-name">{{ $brand['tagline'] }}</div><div class="brand-sub">{{ $brand['desc'] }}</div></div>@endforeach</div></div></section>

<!-- ================= FEATURED CARS ================= -->
<section id="featured-cars" class="relative py-16 sm:py-24 bg-[#0A0A0C] overflow-hidden"><div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div><div class="relative max-w-7xl mx-auto px-4 sm:px-6"><div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 sm:mb-12 gap-5"><div><span class="text-[#E8C87A] uppercase tracking-[4px] text-[11px] sm:text-xs font-bold">السيارات المميزة</span><h2 class="text-[32px] sm:text-5xl font-black mt-3">أحدث السيارات <span class="gold-text">المتوفرة</span></h2><p class="text-zinc-400 text-[13px] sm:text-base mt-3">تشكيلة مختارة بعناية - جاهزة للحجز الفوري</p><div class="w-20 h-[3px] bg-gradient-to-l from-transparent via-[#E8C87A] to-transparent mt-5 rounded-full"></div></div><a href="{{ route('cars.index') }}" class="shrink-0 px-6 py-3 rounded-xl border border-[#E8C87A]/40 hover:bg-[#E8C87A] hover:text-black transition font-bold text-sm">عرض جميع السيارات</a></div><div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8">@forelse($featuredCars as $car)<div class="car-card reveal-car group"><div class="relative overflow-hidden"><img src="{{ $car->main_image ? asset('storage/' . $car->main_image) : ($car->image ?? 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=80') }}" alt="{{ $car->name }}" loading="lazy" class="w-full h-[240px] sm:h-72 object-cover group-hover:scale-110 duration-700"><div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div><div class="absolute top-4 right-4"><span class="car-badge">{{ $car->category->name ?? 'فاخرة' }}</span></div><div class="absolute bottom-4 left-4"><span class="px-3 py-1.5 rounded-full bg-black/60 backdrop-blur text-[11px] font-bold text-white border border-white/20">متوفرة الآن</span></div></div><div class="p-5 sm:p-7"><h3 class="text-[22px] sm:text-[28px] font-black">{{ $car->name }}</h3><div class="grid grid-cols-3 gap-2 sm:gap-3 mt-5"><div class="spec-box"><p class="text-[11px] text-zinc-400">ناقل الحركة</p><p class="font-bold text-[13px] sm:text-sm mt-1">{{ $car->transmission ?? 'أوتوماتيك' }}</p></div><div class="spec-box"><p class="text-[11px] text-zinc-400">الوقود</p><p class="font-bold text-[13px] sm:text-sm mt-1">{{ $car->fuel_type ?? 'ديزل' }}</p></div><div class="spec-box"><p class="text-[11px] text-zinc-400">المقاعد</p><p class="font-bold text-[13px] sm:text-sm mt-1">{{ $car->seats ?? 5 }}</p></div></div><div class="flex justify-between items-end mt-6"><div><p class="text-zinc-500 text-xs">ابتداءً من</p><div class="flex items-baseline gap-1"><h3 class="text-[32px] sm:text-4xl font-black gold-text">{{ number_format($car->daily_price) }}</h3><span class="text-zinc-400 text-xs">درهم / اليوم</span></div></div><span class="text-[11px] text-[#F9E8B8] bg-[#E8C87A]/10 border border-[#E8C87A]/30 px-2.5 py-1 rounded-full">4.9 / 5</span></div><a href="{{ route('cars.show',$car->slug) }}" class="btn-gold-pro block text-center py-3.5 sm:py-4 rounded-xl mt-6 text-[15px]">احجز الآن</a></div></div>@empty<div class="col-span-3 text-center text-zinc-400 py-10">لا توجد سيارات متاحة حالياً</div>@endforelse</div><div class="text-center mt-10"><a href="{{ route('cars.index') }}" class="inline-block px-8 py-3.5 rounded-xl border border-[#E8C87A]/40 hover:bg-[#E8C87A] hover:text-black transition font-bold text-sm">اكتشف الأسطول الكامل - 180 سيارة</a></div></div></section>

<!-- ================= SERVICES ZIGZAG ================= -->
<section id="services" class="relative py-16 sm:py-24 bg-[#0A0A0C] overflow-hidden" dir="rtl"><div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div><div class="pointer-events-none absolute inset-0 opacity-[0.03]" style="background-image:radial-gradient(circle at 1px 1px, #E8C87A 1px, transparent 0); background-size:30px 30px;"></div><div class="relative max-w-7xl mx-auto px-4 sm:px-6"><div class="text-center mb-14 sm:mb-16"><span class="badge-small">لماذا نحن الأفضل ؟</span><h2 class="text-[36px] sm:text-5xl lg:text-6xl font-black mt-5 leading-[1.15]">لماذا تختار <br class="sm:hidden"><span class="gold-text">{{ $companyName }} ؟</span></h2><p class="text-zinc-400 text-[13px] sm:text-base mt-4 max-w-2xl mx-auto">{{ count($services) }} أسباب تخلي أكثر من 500 عميل يثق فينا كل مرة</p><div class="section-line mx-auto mt-6"></div></div><div class="relative max-w-5xl mx-auto" id="zigzagWrap"><div class="timeline-zigzag" id="zigzagList"><div class="timeline-zigzag-progress" id="zigzagProgress"></div>@foreach($services as $srv)<div class="zigzag-item"><div class="zigzag-dot"></div><div class="zigzag-card"><div class="zigzag-num">{{ $srv['num'] }}</div><h3 class="zigzag-title">{{ $srv['title'] }}</h3><p class="zigzag-desc">{{ $srv['desc'] }}</p><span class="zigzag-tag">{{ $srv['tag'] }}</span></div></div>@endforeach</div></div></div></section>

<!-- ================= EXPERIENCE ================= -->
<section class="relative py-16 sm:py-24 bg-[#0A0A0C] overflow-hidden" dir="rtl"><div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div><div class="relative max-w-7xl mx-auto px-4 sm:px-6"><div class="grid lg:grid-cols-2 gap-10 lg:gap-20 items-center"><div><span class="badge-small">تجربة استثنائية</span><h2 class="text-[32px] sm:text-5xl lg:text-6xl font-black mt-5 leading-[1.2]">استمتع برحلة مليئة <span class="gold-text">بالفخامة والراحة</span></h2><p class="text-zinc-400 mt-6 text-[15px] sm:text-lg leading-[1.9]">{{ $settings->about_text ?? 'نقدم لعملائنا أفضل السيارات الفاخرة مع خدمة احترافية، وأسعار تنافسية، وتجربة تأجير سهلة وسريعة تناسب الأفراد ورجال الأعمال والسياح.' }}</p><div class="mt-8 space-y-5"><div class="exp-point"><span class="exp-dot"></span><p>خدمة VIP عالية الجودة</p></div><div class="exp-point"><span class="exp-dot"></span><p>التوصيل للمطار والفندق</p></div><div class="exp-point"><span class="exp-dot"></span><p>دعم ومساعدة على مدار الساعة</p></div></div><div class="mt-9 flex flex-wrap gap-3"><a href="{{ route('cars.index') }}" class="btn-gold px-7 py-3.5 rounded-xl text-sm">احجز سيارتك الآن</a><a href="#services" class="px-7 py-3.5 rounded-xl border border-[#E8C87A]/40 hover:bg-[#E8C87A] hover:text-black transition font-bold text-sm">اكتشف خدماتنا</a></div></div><div><div class="exp-img-wrap"><img src="https://images.unsplash.com/photo-1507136566006-cfc505b114fc?auto=format&fit=crop&w=1600&q=80" alt="تجربة فاخرة" loading="lazy"><div class="absolute bottom-5 right-5 left-5 z-10 flex justify-between items-end"><div><p class="text-white font-black text-lg">تجربة MED ROYALE</p><p class="text-[#F9E8B8] text-xs mt-1">فخامة • راحة • ثقة</p></div><span class="px-3 py-1.5 rounded-full bg-black/60 backdrop-blur border border-white/20 text-[11px] font-bold">منذ 2017</span></div></div></div></div></div></section>

<!-- ================= AVIS 3D ================= -->
<section class="relative py-16 sm:py-24 bg-[#0A0A0C] overflow-hidden" dir="rtl">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div>
  <div class="pointer-events-none absolute inset-0 opacity-[0.03]" style="background-image:radial-gradient(circle at 1px 1px, #E8C87A 1px, transparent 0); background-size:30px 30px;"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-8 sm:mb-6"><span class="badge-small">آراء عملائنا</span><h2 class="text-[32px] sm:text-5xl font-black mt-4">ثقة العملاء هي <span class="gold-text">سر نجاحنا</span></h2><p class="text-zinc-400 text-[13px] sm:text-base mt-3">أكثر من 500 عميل - هادو {{ count($reviews) }} منهم</p><div class="section-line mx-auto mt-5"></div></div>
    <div class="avis-3d-stage max-w-5xl mx-auto"><div class="avis-3d-wrap" id="avisWrap">
      @foreach($reviews as $idx => $rev)
        <div class="avis-card-3d" data-avis="{{ $idx }}"><div class="avis-avatar">{{ $rev['initial'] }}</div><div class="avis-stars">★★★★★</div><p class="avis-text">{{ $rev['text'] }}</p><div class="avis-name">{{ $rev['name'] }}</div><div class="avis-city">{{ $rev['city'] }}</div></div>
      @endforeach
    </div></div>
    <div class="flex items-center justify-center gap-4 mt-2"><button type="button" class="avis-arrow-btn" id="avisPrev">→</button><div class="flex gap-2" id="avisDots">@foreach($reviews as $idx => $rev)<button type="button" class="avis-dot-btn {{ $idx === 0 ? 'active' : '' }}" data-dot="{{ $idx }}"></button>@endforeach</div><button type="button" class="avis-arrow-btn" id="avisNext">←</button></div>
    <p class="text-center text-zinc-500 text-xs mt-4">اضغط على أي بطاقة في الجانب لتدويرها إلى المنتصف</p>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="relative py-16 sm:py-24 bg-[#0A0A0C] overflow-hidden" dir="rtl">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.10),transparent_55%)]"></div>
  <div class="relative max-w-4xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-10"><span class="badge-small">الأسئلة الشائعة</span><h2 class="text-[32px] sm:text-5xl font-black mt-4">عندك سؤال ؟ <span class="gold-text">عندنا الجواب</span></h2></div>
    <div class="space-y-3 sm:space-y-4">
      @foreach($faqs as $idx => $faq)
        <div class="faq-item {{ $idx === 0 ? 'open' : '' }}"><button type="button" class="faq-btn"><h3>{{ $faq['q'] }}</h3><span class="faq-icon">+</span></button><div class="faq-body"><p>@if(!empty($faq['highlight']))<span class="faq-highlight">{{ $faq['highlight'] }}</span><br>@endif{{ $faq['a'] }}</p></div></div>
      @endforeach
    </div>
    <p class="text-center text-zinc-400 text-[13px] mt-8">مازال عندك سؤال ؟ <a href="{{ $whatsappUrl }}" target="_blank" class="text-[#F9E8B8] font-bold border-b border-[#E8C87A]">سولنا ف واتساب</a></p>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer id="contact" class="relative bg-[#0A0A0C] border-t border-[#E8C87A]/15 overflow-hidden" dir="rtl">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.08),transparent_55%)]"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-14 sm:pt-16 pb-6">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
      <div>
        <div class="flex items-center gap-3"><div class="footer-brand-box">{{ $brandInitial }}</div><div><p class="text-[20px] font-black gold-text leading-none">{{ $companyName }}</p><p class="text-[10px] tracking-[3px] text-zinc-400 mt-1">LUXURY CAR RENTAL • MOROCCO</p></div></div>
        <p class="text-zinc-400 text-[14px] leading-[1.9] mt-5">{{ $settings->about_text ?? 'منذ 2017 و حنا كنقدمو تجربة قيادة فاخرة في المغرب. أكثر من 180 سيارة، 500+ عميل سعيد، و توصيل لأي مدينة.' }}</p>
        <div class="flex gap-2 mt-5"><span class="px-3 py-1.5 rounded-full bg-white/[.06] border border-[#E8C87A]/25 text-[#F9E8B8] text-[11px] font-bold">500+ عميل</span><span class="px-3 py-1.5 rounded-full bg-white/[.06] border border-[#E8C87A]/25 text-[#F9E8B8] text-[11px] font-bold">180+ سيارة</span><span class="px-3 py-1.5 rounded-full bg-white/[.06] border border-[#E8C87A]/25 text-[#F9E8B8] text-[11px] font-bold">منذ 2017</span></div>
      </div>
      <div>
        <h4 class="font-black text-[16px]">روابط سريعة</h4><div class="w-10 h-[2px] bg-[#E8C87A] mt-3 mb-4 rounded-full"></div>
        <a href="{{ route('home') }}" class="footer-link">الرئيسية</a><a href="{{ route('cars.index') }}" class="footer-link">السيارات</a><a href="#services" class="footer-link">الخدمات</a><a href="#featured-cars" class="footer-link">السيارات المميزة</a><a href="{{ route('cars.index') }}" class="footer-link">احجز الآن</a>
      </div>
      <div>
        <h4 class="font-black text-[16px]">أشهر الماركات</h4><div class="w-10 h-[2px] bg-[#E8C87A] mt-3 mb-4 rounded-full"></div>
        @forelse($categories as $category)
          <a href="{{ route('cars.index', ['category' => $category->slug]) }}" class="footer-link">{{ $category->name }}</a>
        @empty
          <a href="{{ route('cars.index') }}" class="footer-link">Mercedes - AMG</a><a href="{{ route('cars.index') }}" class="footer-link">BMW - M Power</a><a href="{{ route('cars.index') }}" class="footer-link">Audi Sport</a><a href="{{ route('cars.index') }}" class="footer-link">Porsche 911</a><a href="{{ route('cars.index') }}" class="footer-link">Range Rover</a>
        @endforelse
      </div>
      <div>
        <h4 class="font-black text-[16px]">تواصل معنا</h4><div class="w-10 h-[2px] bg-[#E8C87A] mt-3 mb-4 rounded-full"></div>
        <div class="space-y-4">
          <div class="footer-contact-row"><span class="footer-contact-dot"></span><span>{{ $addressDisplay }} - توصيل لجميع المدن</span></div>
          <div class="footer-contact-row"><span class="footer-contact-dot"></span><a href="tel:+212649491043" dir="ltr" class="hover:text-[#F9E8B8] transition font-bold">{{ $phoneDisplay }}</a></div>
          <div class="footer-contact-row"><span class="footer-contact-dot"></span><a href="{{ $whatsappUrl }}" target="_blank" class="hover:text-[#F9E8B8] transition">واتساب: {{ $whatsappDisplay }}</a></div>
          <div class="footer-contact-row"><span class="footer-contact-dot"></span><span>متوفرون 24 ساعة / 7 أيام</span></div>
          <div class="footer-contact-row"><span class="footer-contact-dot"></span><span>التسبيق ضروري لتأكيد الحجز</span></div>
        </div>
        <a href="{{ $whatsappUrl }}" target="_blank" class="btn-gold inline-block mt-6 px-6 py-3 rounded-xl text-sm">احجز عبر واتساب - {{ $whatsappDisplay }}</a>
      </div>
    </div>
    <div class="border-t border-white/[.07] mt-12 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-center sm:text-right">
      <p class="text-zinc-500 text-[12px]">© {{ date('Y') }} {{ $companyName }} - جميع الحقوق محفوظة</p>
      <p class="text-zinc-500 text-[12px]">صُنع بفخامة في المغرب • <span class="text-[#F9E8B8]">فخامة بلا حدود</span></p>
    </div>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('#hero .reveal').forEach(el=>setTimeout(()=>el.classList.add('visible'),80));
  const stage=document.getElementById('hero-3d-stage');
  if(stage){ const slides=Array.from(stage.querySelectorAll('.hero-3d-slide')); const dots=Array.from(document.querySelectorAll('.hero-dot')); const total=slides.length; let current=0,timer=null; const AUTOPLAY_MS=2500; const reduceMotion=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function render(){ slides.forEach((s,i)=>{ const diff=(i-current+total)%total; s.classList.toggle('active',diff===0); if(diff===0){ s.style.transform='translate3d(0%,0,0px) rotateY(0deg) scale(1)'; s.style.opacity='1'; s.style.zIndex='3'; } else{ const dir=diff===1?1:-1; s.style.transform=`translate3d(${dir*32}%,0,-260px) rotateY(${-dir*26}deg) scale(0.90)`; s.style.opacity='0.35'; s.style.zIndex=diff===1?'2':'1'; } }); dots.forEach((d,i)=>{ const a=i===current; d.classList.toggle('w-8',a); d.classList.toggle('bg-[#E8C87A]',a); d.classList.toggle('w-2.5',!a); d.classList.toggle('bg-white/30',!a); }); }
    function goTo(i){ current=(i+total)%total; render(); } function stop(){ if(timer) clearInterval(timer); timer=null; } function start(){ stop(); if(reduceMotion) return; timer=setInterval(()=>goTo(current+1),AUTOPLAY_MS); }
    render(); start(); dots.forEach(d=>d.addEventListener('click',()=>{ goTo(parseInt(d.dataset.slide)||0); start(); }));
    const hero=document.getElementById('hero'); if(hero){ hero.addEventListener('mouseenter',stop); hero.addEventListener('mouseleave',start); } document.addEventListener('visibilitychange',()=>{ document.hidden?stop():start(); });
  }
  function animateCounter(el){ const target=parseInt(el.dataset.target,10)||0; const suffix=el.dataset.suffix||''; const duration=2200; const start=performance.now(); function update(now){ const p=Math.min((now-start)/duration,1); const ease=1-Math.pow(1-p,3); el.textContent=Math.floor(ease*target)+suffix; if(p<1) requestAnimationFrame(update); else el.textContent=target+suffix; } requestAnimationFrame(update); }
  const statObs=new IntersectionObserver((entries)=>{ entries.forEach((e,idx)=>{ if(e.isIntersecting){ setTimeout(()=>{ e.target.classList.add('visible'); const c=e.target.querySelector('.counter'); if(c) animateCounter(c); }, idx*180); statObs.unobserve(e.target); } }); }, {threshold:0.35});
  document.querySelectorAll('.stat-item').forEach(el=>statObs.observe(el));
  const carObs=new IntersectionObserver((entries)=>{ entries.forEach((e,i)=>{ if(e.isIntersecting){ setTimeout(()=> e.target.classList.add('visible'), i*120); carObs.unobserve(e.target); } }); }, {threshold:0.15});
  document.querySelectorAll('.reveal-car').forEach(el=> carObs.observe(el));
  const zigWrap=document.getElementById('zigzagWrap'); const zigProgress=document.getElementById('zigzagProgress'); const zigItems=document.querySelectorAll('.zigzag-item');
  const zigObs=new IntersectionObserver((entries)=>{ entries.forEach((entry)=>{ if(entry.isIntersecting){ entry.target.classList.add('visible'); zigObs.unobserve(entry.target); } }); }, {threshold:0.20});
  zigItems.forEach(el=> zigObs.observe(el));
  function onScrollZig(){ if(!zigWrap||!zigProgress) return; const rect=zigWrap.getBoundingClientRect(); const winH=window.innerHeight; const total=rect.height - winH*0.35; const scrolled=Math.min(Math.max((winH*0.75 - rect.top)/total,0),1); zigProgress.style.height=(Math.max(0,Math.min(100,scrolled*100)))+'%'; }
  window.addEventListener('scroll',onScrollZig,{passive:true}); window.addEventListener('resize',onScrollZig); onScrollZig();
  const cards=Array.from(document.querySelectorAll('.avis-card-3d')); const dots2=Array.from(document.querySelectorAll('.avis-dot-btn')); const prevBtn=document.getElementById('avisPrev'); const nextBtn=document.getElementById('avisNext'); let currentAvis=0, timerAvis=null; const totalAvis=cards.length;
  function renderAvis(){ cards.forEach((card,i)=>{ const diff=(i-currentAvis+totalAvis)%totalAvis; if(diff===0){ card.style.transform='translate(-50%,-50%) translateZ(200px) rotateY(0deg) scale(1)'; card.style.zIndex='3'; card.classList.add('active'); } else if(diff===1){ card.style.transform='translate(-50%,-50%) translateX(-58%) translateZ(-110px) rotateY(32deg) scale(.88)'; card.style.zIndex='2'; card.classList.remove('active'); } else { card.style.transform='translate(-50%,-50%) translateX(58%) translateZ(-110px) rotateY(-32deg) scale(.88)'; card.style.zIndex='2'; card.classList.remove('active'); } }); dots2.forEach((d,i)=> d.classList.toggle('active', i===currentAvis)); }
  function goToAvis(i){ currentAvis=(i+totalAvis)%totalAvis; renderAvis(); }
  function startAvis(){ stopAvis(); timerAvis=setInterval(()=>goToAvis(currentAvis+1),4200); } function stopAvis(){ if(timerAvis) clearInterval(timerAvis); timerAvis=null; }
  if(cards.length){ renderAvis(); startAvis(); cards.forEach(c=>c.addEventListener('click',()=>{ goToAvis(parseInt(c.dataset.avis)); startAvis(); })); dots2.forEach(d=>d.addEventListener('click',()=>{ goToAvis(parseInt(d.dataset.dot)); startAvis(); })); if(prevBtn) prevBtn.addEventListener('click',()=>{ goToAvis(currentAvis-1); startAvis(); }); if(nextBtn) nextBtn.addEventListener('click',()=>{ goToAvis(currentAvis+1); startAvis(); }); const avisStage=document.querySelector('.avis-3d-stage'); if(avisStage){ avisStage.addEventListener('mouseenter',stopAvis); avisStage.addEventListener('mouseleave',startAvis); } }
  const faqItems=document.querySelectorAll('.faq-item');
  faqItems.forEach(item=>{ const btn=item.querySelector('.faq-btn'); const body=item.querySelector('.faq-body'); if(item.classList.contains('open')) body.style.maxHeight=body.scrollHeight+'px'; btn.addEventListener('click',()=>{ const isOpen=item.classList.contains('open'); faqItems.forEach(other=>{ other.classList.remove('open'); other.querySelector('.faq-body').style.maxHeight=null; }); if(!isOpen){ item.classList.add('open'); body.style.maxHeight=body.scrollHeight+'px'; } }); });
});
</script>
@endsection