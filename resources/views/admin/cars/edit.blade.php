@extends('layouts.app')

@section('title', 'تعديل سيارة - ' . ($settings->company_name ?? 'MED ROYALE CAR'))

@php
    $existingFeatures = old('features_text');
    if ($existingFeatures === null) {
        if (is_array($car->features)) {
            $existingFeatures = implode(', ', $car->features);
        } elseif (is_string($car->features)) {
            $decoded = json_decode($car->features, true);
            $existingFeatures = is_array($decoded) ? implode(', ', $decoded) : $car->features;
        } else {
            $existingFeatures = '';
        }
    }

    $currentMainImageUrl = $car->main_image
        ? asset('storage/' . $car->main_image)
        : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80';
@endphp

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap');
  :root{ --gold-light:#F9E8B8; --gold:#E8C87A; --gold-dark:#C9A24B; --black:#0A0A0C; }
  *{ font-family:'Tajawal','Cairo',system-ui,sans-serif; }
  .font-ar{ font-family:'Cairo','Tajawal',system-ui,sans-serif; }
  body{ background:var(--black); color:#fff; }
  .gold-text{ background:linear-gradient(135deg,#FFF3D1,#E8C87A 55%,#C9A24B); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
  .gold-bg{ background:linear-gradient(135deg,#FFF3D1,#E8C87A,#C9A24B); }
  .badge-small{ display:inline-flex; padding:6px 16px; border-radius:99px; background:rgba(255,255,255,.07); border:1px solid rgba(232,200,122,.30); color:#F9E8B8; font-size:11px; font-weight:800; }
  .admin-panel{ background:linear-gradient(145deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); border:1px solid rgba(232,200,122,.22); border-radius:24px; backdrop-filter:blur(14px); box-shadow:0 22px 44px rgba(0,0,0,.45); }
  .field-input, .field-select, .field-textarea{ width:100%; background:rgba(10,10,12,.75); border:1px solid rgba(255,255,255,.12); border-radius:14px; padding:12px 16px; color:#fff; font-size:14px; font-weight:600; transition:all .25s ease; outline:none; }
  .field-input:focus, .field-select:focus, .field-textarea:focus{ border-color:#E8C87A; box-shadow:0 0 0 3px rgba(232,200,122,.16); }
  .field-label{ display:block; font-size:13px; font-weight:800; color:#F9E8B8; margin-bottom:8px; }
  .btn-gold-submit{ background:linear-gradient(135deg,#FFF3D1,#E8C87A); color:#0A0A0C; font-weight:900; transition:all .3s ease; box-shadow:0 8px 22px rgba(232,200,122,.30); cursor:pointer; }
  .btn-gold-submit:hover{ transform:translateY(-2px); box-shadow:0 14px 30px rgba(232,200,122,.45); }
</style>

<div dir="rtl" class="font-ar min-h-screen bg-[#0A0A0C] text-white py-10 sm:py-14 px-4 sm:px-6 relative overflow-hidden">
  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(232,200,122,0.12),transparent_55%)]"></div>

  <div class="relative max-w-5xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
      <div>
        <span class="badge-small">لوحة الإدارة • تعديل مركبة</span>
        <h1 class="text-3xl sm:text-5xl font-black mt-3">تعديل <span class="gold-text">السيارة</span></h1>
        <p class="text-zinc-400 text-sm mt-2">عدّل معلومات السيارة، المواصفات التقنية، أو قم بتحديث الصورة الرئيسية وصور المعرض.</p>
      </div>
      <a href="{{ route('admin.cars.index') }}" class="self-start sm:self-auto px-5 py-3 rounded-xl border border-[#E8C87A]/40 hover:bg-[#E8C87A] hover:text-black transition font-bold text-sm">
        ← العودة للسيارات
      </a>
    </div>

    @if (session('success'))
      <div class="mb-6 rounded-2xl border border-emerald-500/40 bg-emerald-950/40 p-4 text-sm text-emerald-200 font-bold">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mb-6 rounded-2xl border border-red-500/40 bg-red-950/40 p-4 text-sm text-red-200">
        <p class="font-extrabold mb-2">يرجى تصحيح الأخطاء التالية:</p>
        <ul class="list-disc list-inside space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form id="carEditForm" action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data" class="admin-panel p-6 sm:p-10 space-y-8">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="field-label">اسم السيارة *</label>
          <input type="text" id="name" name="name" value="{{ old('name', $car->name) }}" required placeholder="مثال: Porsche 911 Carrera GTS Hybride" class="field-input">
        </div>

        <div>
          <label for="category_id" class="field-label">الفئة *</label>
          <select id="category_id" name="category_id" required class="field-select">
            <option value="">اختر الفئة</option>
            @foreach($categories ?? [] as $category)
              <option value="{{ $category->id }}" {{ old('category_id', $car->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="brand" class="field-label">الماركة (Brand) *</label>
          <input type="text" id="brand" name="brand" value="{{ old('brand', $car->brand) }}" required placeholder="مثال: Porsche" class="field-input">
        </div>

        <div>
          <label for="model" class="field-label">الموديل (Model) *</label>
          <input type="text" id="model" name="model" value="{{ old('model', $car->model) }}" required placeholder="مثال: 911 Carrera GTS" class="field-input">
        </div>

        <div>
          <label for="year" class="field-label">سنة الصنع *</label>
          <input type="number" id="year" name="year" value="{{ old('year', $car->year ?? 2026) }}" min="1990" max="2030" required class="field-input">
        </div>

        <div>
          <label for="daily_price" class="field-label">السعر اليومي (درهم / اليوم) *</label>
          <input type="number" id="daily_price" name="daily_price" value="{{ old('daily_price', $car->daily_price) }}" min="1" step="0.01" required placeholder="مثال: 3800" class="field-input">
        </div>

        <div>
          <label for="horsepower" class="field-label">القوة الحصانية (HP) *</label>
          <input type="number" id="horsepower" name="horsepower" value="{{ old('horsepower', $car->horsepower) }}" min="30" max="2500" required placeholder="مثال: 541" class="field-input">
        </div>

        <div>
          <label for="seats" class="field-label">عدد المقاعد *</label>
          <input type="number" id="seats" name="seats" value="{{ old('seats', $car->seats ?? 5) }}" min="2" max="12" required class="field-input">
        </div>

        <div>
          <label for="doors" class="field-label">عدد الأبواب *</label>
          <input type="number" id="doors" name="doors" value="{{ old('doors', $car->doors ?? 4) }}" min="2" max="6" required class="field-input">
        </div>

        <div>
          <label for="status" class="field-label">الحالة (Status) *</label>
          <select id="status" name="status" required class="field-select">
            <option value="available" {{ old('status', $car->status ?? 'available') == 'available' ? 'selected' : '' }}>available</option>
            <option value="unavailable" {{ old('status', $car->status ?? 'available') == 'unavailable' ? 'selected' : '' }}>unavailable</option>
            <option value="archived" {{ old('status', $car->status ?? 'available') == 'archived' ? 'selected' : '' }}>archived</option>
          </select>
        </div>

        <div>
          <label for="transmission" class="field-label">ناقل الحركة *</label>
          <select id="transmission" name="transmission" required class="field-select">
            <option value="Automatique" {{ old('transmission', $car->transmission ?? 'Automatique') == 'Automatique' ? 'selected' : '' }}>Automatique</option>
            <option value="Manuel" {{ old('transmission', $car->transmission ?? 'Automatique') == 'Manuel' ? 'selected' : '' }}>Manuel</option>
          </select>
        </div>

        <div>
          <label for="fuel_type" class="field-label">نوع الوقود *</label>
          <select id="fuel_type" name="fuel_type" required class="field-select">
            <option value="Essence" {{ old('fuel_type', $car->fuel_type ?? 'Essence') == 'Essence' ? 'selected' : '' }}>Essence</option>
            <option value="Diesel" {{ old('fuel_type', $car->fuel_type ?? 'Essence') == 'Diesel' ? 'selected' : '' }}>Diesel</option>
            <option value="Hybride" {{ old('fuel_type', $car->fuel_type ?? 'Essence') == 'Hybride' ? 'selected' : '' }}>Hybride</option>
            <option value="Electrique" {{ old('fuel_type', $car->fuel_type ?? 'Essence') == 'Electrique' ? 'selected' : '' }}>Electrique</option>
          </select>
        </div>
      </div>

      <div>
        <label for="features_text" class="field-label">التجهيزات (افصل بينها بفاصلة)</label>
        <input type="text" id="features_text" name="features_text" value="{{ $existingFeatures }}" placeholder="مثال: GPS, CarPlay, Caméra 360, Toit ouvrant" class="field-input">
      </div>

      <div>
        <label for="description" class="field-label">وصف السيارة</label>
        <textarea id="description" name="description" rows="4" placeholder="أضف تفاصيل إضافية حول السيارة، التجهيزات، أو شروط الكراء..." class="field-textarea">{{ old('description', $car->description) }}</textarea>
      </div>

      <!-- الصورة الرئيسية -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start pt-2 border-t border-white/10">
        <div>
          <label for="main_image" class="field-label">الصورة الرئيسية للسيارة (اختياري عند التعديل)</label>
          <input type="file" id="main_image" name="main_image" accept="image/*" class="field-input file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-black file:bg-[#E8C87A] file:text-[#0A0A0C] hover:file:opacity-90">
          <p class="text-xs text-zinc-400 mt-2">اتركه فارغاً للإبقاء على الصورة الحالية، أو اختر صورة جديدة (JPG, PNG, WEBP - حد أقصى 4MB).</p>
        </div>

        <div class="rounded-2xl border border-dashed border-[#E8C87A]/35 bg-black/40 p-4 flex items-center justify-center min-h-[180px]">
          <img id="imagePreview"
               src="{{ $currentMainImageUrl }}"
               alt="معاينة الصورة الرئيسية"
               class="max-h-44 rounded-xl object-cover"
               onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80'">
        </div>
      </div>

      <!-- صور إضافية -->
      <div class="space-y-4 pt-4 border-t border-white/10">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <label for="gallery" class="field-label mb-1">تحديث صور إضافية للسيارة (اختياري)</label>
            <p class="text-xs text-zinc-400">اختر صوراً جديدة إذا أردت استبدال أو إضافة صور للمعرض بصيغة JPG, PNG, WEBP.</p>
          </div>
          <span id="galleryCountBadge" class="badge-small">تم اختيار: 0 صور جديدة</span>
        </div>

        <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple class="field-input file:ml-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-black file:bg-[#E8C87A] file:text-[#0A0A0C] hover:file:opacity-90">

        <div id="galleryPreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 pt-2"></div>
      </div>

      <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">
        <a href="{{ route('admin.cars.index') }}" class="px-6 py-3.5 rounded-xl border border-white/15 text-center font-bold text-sm text-zinc-300 hover:bg-white/5 transition">
          إلغاء
        </a>
        <button type="submit" class="btn-gold-submit px-8 py-3.5 rounded-xl text-sm">
          حفظ التعديلات
        </button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const mainInput = document.getElementById('main_image');
  const mainPreview = document.getElementById('imagePreview');

  if (mainInput && mainPreview) {
    mainInput.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => { mainPreview.src = ev.target.result; };
      reader.readAsDataURL(file);
    });
  }

  const galleryInput = document.getElementById('gallery');
  const galleryGrid = document.getElementById('galleryPreviewGrid');
  const galleryBadge = document.getElementById('galleryCountBadge');

  function renderGallery() {
    if (!galleryInput || !galleryGrid || !galleryBadge) return;
    const files = Array.from(galleryInput.files || []);
    galleryGrid.innerHTML = '';
    galleryBadge.textContent = `تم اختيار: ${files.length} صور جديدة`;

    files.forEach((file, idx) => {
      const card = document.createElement('div');
      card.className = 'relative rounded-2xl overflow-hidden border border-[#E8C87A]/30 bg-black/50 aspect-video';

      const img = document.createElement('img');
      img.className = 'w-full h-full object-cover';
      img.alt = `صورة إضافية ${idx + 1}`;

      const tag = document.createElement('span');
      tag.className = 'absolute bottom-2 right-2 px-2.5 py-0.5 rounded-full bg-black/75 text-[#F9E8B8] text-[11px] font-bold';
      tag.textContent = `#${idx + 1}`;

      card.appendChild(img);
      card.appendChild(tag);
      galleryGrid.appendChild(card);

      const reader = new FileReader();
      reader.onload = (ev) => { img.src = ev.target.result; };
      reader.readAsDataURL(file);
    });
  }

  if (galleryInput) {
    galleryInput.addEventListener('change', renderGallery);
  }
});
</script>
@endsection