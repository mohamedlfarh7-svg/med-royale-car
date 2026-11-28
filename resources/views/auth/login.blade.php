@extends('layouts.app')

@section('title', 'تسجيل الدخول - ' . ($settings->company_name ?? 'MED ROYALE CAR'))

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap');
  :root{ --gold-light:#F9E8B8; --gold:#E8C87A; --gold-dark:#C9A24B; --black:#0A0A0C; }
  *{ font-family:'Tajawal','Cairo',system-ui,sans-serif; }
  .font-ar{ font-family:'Cairo','Tajawal',system-ui,sans-serif; }
  body{ background:var(--black); color:#fff; }
  .gold-text{ background:linear-gradient(135deg,#FFF3D1,#E8C87A 55%,#C9A24B); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
  .badge-small{ display:inline-flex; padding:6px 16px; border-radius:99px; background:rgba(255,255,255,.07); border:1px solid rgba(232,200,122,.30); color:#F9E8B8; font-size:11px; font-weight:800; }
  .login-card{ background:linear-gradient(145deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); border:1px solid rgba(232,200,122,.24); border-radius:24px; backdrop-filter:blur(14px); box-shadow:0 24px 50px rgba(0,0,0,.5); }
  .field-input{ width:100%; background:rgba(10,10,12,.78); border:1px solid rgba(255,255,255,.12); border-radius:14px; padding:12px 16px; color:#fff; font-size:14px; font-weight:600; transition:all .25s ease; outline:none; }
  .field-input:focus{ border-color:#E8C87A; box-shadow:0 0 0 3px rgba(232,200,122,.16); }
  .field-label{ display:block; font-size:13px; font-weight:800; color:#F9E8B8; margin-bottom:8px; }
  .btn-gold-submit{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; font-weight:900; transition:all .3s ease; box-shadow:0 8px 22px rgba(232,200,122,.30); cursor:pointer; }
  .btn-gold-submit:hover{ transform:translateY(-2px); box-shadow:0 14px 30px rgba(232,200,122,.45); }
</style>

<div dir="rtl" class="font-ar min-h-screen bg-[#0A0A0C] text-white flex items-center justify-center px-4 py-14 relative overflow-hidden">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.14),transparent_55%)]"></div>

  <div class="relative w-full max-w-md">
    <div class="text-center mb-6">
      <span class="badge-small">منطقة الإدارة • {{ $settings->company_name ?? 'MED ROYALE CAR' }}</span>
      <h1 class="text-3xl sm:text-4xl font-black mt-3">تسجيل <span class="gold-text">الدخول</span></h1>
      <p class="text-zinc-400 text-sm mt-2">أدخل بيانات حسابك للوصول إلى لوحة التحكم.</p>
    </div>

    @if ($errors->any())
      <div class="mb-5 rounded-2xl border border-red-500/40 bg-red-950/40 p-4 text-sm text-red-200">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="login-card p-6 sm:p-8 space-y-5">
      @csrf

      <div>
        <label for="email" class="field-label">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@medroyalecar.ma" class="field-input">
      </div>

      <div>
        <label for="password" class="field-label">كلمة المرور</label>
        <input type="password" id="password" name="password" required placeholder="••••••••" class="field-input">
      </div>

      <div class="flex items-center justify-between text-xs text-zinc-400">
        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
          <input type="checkbox" name="remember" value="1" class="w-4 h-4 accent-[#E8C87A] rounded">
          <span>تذكرني</span>
        </label>
        <a href="{{ route('home') }}" class="text-[#F9E8B8] hover:underline font-bold">العودة للرئيسية</a>
      </div>

      <button type="submit" class="btn-gold-submit w-full py-3.5 rounded-xl text-sm">
        دخول إلى لوحة الإدارة
      </button>
    </form>
  </div>
</div>
@endsection