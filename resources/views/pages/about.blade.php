@extends('layouts.app')

@section('title', 'من نحن وآراء الزبناء | ' . ($settings?->company_name ?? 'MED ROYALE CAR'))
@section('meta_description', 'تعرف على MED ROYALE CAR في طنجة واقرأ آراء وتقييمات الزبناء حول تجربة كراء السيارات.')

@php
    $agencyName = $settings?->company_name ?? 'MED ROYALE CAR';
    $locationLabel = 'طنجة، المغرب';
    $alternatingRows = [
        [
            'badge' => '01 • رؤيتنا في طنجة',
            'title' => 'تجربة قيادة فاخرة تجمع بين الثقة والراحة',
            'desc' => "تقدم وكالة {$agencyName} في {$locationLabel} تجربة كراء سيارات حديثة بعناية فائقة لتلبية احتياجات السفر والعمل والمناسبات الخاصة بكل راحة وأمان.",
            'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80',
            'tag' => 'LUXURY',
        ],
        [
            'badge' => '02 • أسطول مختار',
            'title' => 'سيارات حديثة وفحص تقني قبل التسليم',
            'desc' => 'نحرص على تجهيز كل سيارة وفحصها ونظافتها بدقة عالية قبل تسليمها للزبون لضمان أداء موثوق وراحة كاملة في الطريق.',
            'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
            'tag' => 'PREMIUM',
        ],
        [
            'badge' => '03 • سرعة ومرونة',
            'title' => 'تسليم سلس في المطار أو داخل المدينة',
            'desc' => 'نوفر خيارات استلام وتسليم مرنة في مطار طنجة ابن بطوطة أو وسط المدينة مع احترام تام للمواعيد والوقت.',
            'image' => 'https://images.unsplash.com/photo-1542362567-891b3e55d632?auto=format&fit=crop&w=1200&q=80',
            'tag' => 'FAST DELIVERY',
        ],
        [
            'badge' => '04 • وضوح ومرافقة',
            'title' => 'شفافية في الحجز ودعم متواصل',
            'desc' => 'توضيح كامل لتفاصيل الحجز والتسبيق (30%) مع مرافقة مستمرة للزبناء عبر الهاتف والواتساب في أي وقت.',
            'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
            'tag' => '24/7 SUPPORT',
        ],
    ];
    $initialReviews = [
        ['name'=>'ياسين المنصوري','city'=>'طنجة','car'=>'Range Rover Sport','rating'=>5,'comment'=>'خدمة في المستوى العالي، استلمت السيارة في المطار نظيفة وفي حالة ممتازة. التعامل كان سريع وواضح من الأول حتى للتسليم.','date'=>'أكتوبر 2026'],
        ['name'=>'سلمى بنعلي','city'=>'الدار البيضاء','car'=>'Porsche 911 Carrera GTS','rating'=>5,'comment'=>'تجربة استثنائية بكل معنى الكلمة. الأسعار واضحة، الإجراءات سهلة، وفريق MED ROYALE CAR متجاوب في أي وقت.','date'=>'نونبر 2026'],
        ['name'=>'كريم الإدريسي','city'=>'تطوان','car'=>'Mercedes-Benz Classe C','rating'=>5,'comment'=>'أفضل وكالة كراء سيارات تعاملت معاها في الشمال. مصداقية واحترافية عالية بدون أي تعقيدات.','date'=>'نونبر 2026'],
        ['name'=>'مراد الزهراوي','city'=>'فاس','car'=>'Audi Q8','rating'=>4,'comment'=>'السيارة مريحة جداً وتأكيد الحجز كان سلساً. تجربة أنصح بها لكل من يبحث عن سيارة فاخرة.','date'=>'نونبر 2026'],
        ['name'=>'نادية العمراني','city'=>'الرباط','car'=>'BMW X5','rating'=>5,'comment'=>'استقبال راقٍ واحترام تام للمواعيد، تسليم سريع وواضح.','date'=>'نونبر 2026'],
    ];
@endphp

@section('content')
<style>
  /* --- 3D & ANIMATION --- */
  .reveal { opacity:0; transform: translateY(40px); transition: all .9s cubic-bezier(.22,1,.36,1); }
  .reveal.active { opacity:1; transform: translateY(0); }
  .tilt-wrap { perspective: 1000px; }
  .tilt-img { transition: transform .6s cubic-bezier(.22,1,.36,1), filter .6s; transform-style: preserve-3d; will-change: transform; }
  .tilt-wrap:hover .tilt-img { filter: brightness(1.08) contrast(1.05); }
  .gold-line { width: 60px; height: 2px; background: linear-gradient(90deg, #E8C87A, transparent); }
  .gold-line-center { width: 80px; height: 3px; background: linear-gradient(90deg, transparent, #E8C87A, transparent); border-radius: 99px; }
  .lux-input { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.10); transition:.2s; }
  .lux-input:focus { outline:none; border-color:#E8C87A; box-shadow:0 0 0 3px rgba(232,200,122,.15); background: rgba(255,255,255,.06); }
  .review-row { border-bottom: 1px solid rgba(255,255,255,.07); transition:.3s; }
  .review-row:hover { background: linear-gradient(90deg, rgba(232,200,122,.06), transparent); padding-right: 8px; }
  .avatar-circle { width:48px; height:48px; border-radius:99px; background: linear-gradient(135deg, #E8C87A, #9A7B2E); color:#111; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:18px; flex-shrink:0; }
  @keyframes floatBadge { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
  .float-badge { animation: floatBadge 3.5s ease-in-out infinite; }
  @keyframes shimmer { 0%{background-position:-200% 0} 100%{background-position:200% 0} }
</style>

<div class="w-full max-w-[1280px] mx-auto pt-28 sm:pt-36 pb-20 px-5 sm:px-8 space-y-24 overflow-hidden">

    {{-- HEADER --}}
    <div class="text-center max-w-3xl mx-auto space-y-4 reveal">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/[0.05] border border-[#E8C87A]/30 text-[#F9E8B8] text-[11px] font-bold tracking-wider">
            <i class="fa-solid fa-crown text-[#E8C87A]"></i> من نحن • {{ $agencyName }} • {{ $locationLabel }}
        </span>
        <h1 class="text-4xl sm:text-6xl font-black text-white leading-[1.1]">تعرف على <span class="gold italic">{{ $agencyName }}</span></h1>
        <p class="text-zinc-400 text-sm sm:text-base leading-relaxed">حيث تلتقي الفخامة بالثقة. ليست مجرد وكالة كراء، بل تجربة قيادة مصممة لك.</p>
        <div class="gold-line-center mx-auto"></div>
    </div>

    {{-- 4 ROWS - NO CARDS - FULL WIDTH 3D --}}
    <section class="space-y-20 sm:space-y-28">
        @foreach ($alternatingRows as $index => $row)
        @php $isLeft = $index % 2 == 1; @endphp
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center reveal">
            {{-- TEXT --}}
            <div class="space-y-4 {{ $isLeft ? 'lg:order-2' : 'lg:order-1' }}">
                <span class="text-[#E8C87A] text-xs font-black tracking-[0.2em]">{{ $row['badge'] }}</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white leading-tight">{{ $row['title'] }}</h2>
                <div class="gold-line"></div>
                <p class="text-zinc-400 text-sm sm:text-[15px] leading-[1.9]">{{ $row['desc'] }}</p>
                <div class="flex items-center gap-3 pt-2">
                    <span class="text-[11px] font-bold px-3 py-1.5 rounded-full border border-[#E8C87A]/30 text-[#F9E8B8] bg-[#E8C87A]/10">{{ $row['tag'] }}</span>
                    <span class="text-[11px] text-zinc-500">✓ ضمان الجودة • ✓ بدون مفاجآت</span>
                </div>
            </div>
            {{-- IMAGE 3D --}}
            <div class="tilt-wrap {{ $isLeft ? 'lg:order-1' : 'lg:order-2' }}">
                <div class="relative rounded-[28px] overflow-hidden aspect-[16/11] shadow-[0_30px_80px_rgba(0,0,0,.6)] border border-white/10 group">
                    <img src="{{ $row['image'] }}" alt="{{ $row['title'] }}" loading="lazy"
                         class="tilt-img w-full h-full object-cover scale-[1.02]"
                         onerror="this.src='https://placehold.co/900x560/121216/E8C87A?text=MED+ROYALE+CAR'">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 right-4 left-4 flex justify-between items-end">
                        <div>
                            <p class="text-white font-black text-sm">{{ $agencyName }}</p>
                            <p class="text-[11px] text-zinc-300">{{ $locationLabel }}</p>
                        </div>
                        <span class="float-badge px-3 py-1.5 rounded-full bg-[#E8C87A] text-black text-[11px] font-black">★ 4.9 / 5</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </section>

    {{-- AVIS CLIENTS - REDESIGNED --}}
    <section id="avis-clients" class="space-y-10 reveal">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-black text-[#E8C87A] tracking-widest">AVIS CLIENTS • آراء الزبناء</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white mt-2">شنو قالو <span class="gold">علينا؟</span></h2>
                <div class="gold-line mt-4"></div>
            </div>
            <span id="reviewsCounter" class="text-xs text-zinc-400 bg-white/5 px-3 py-2 rounded-full border border-white/10"></span>
        </div>

        {{-- SUMMARY BAR --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-8 border-y border-white/10">
            <div class="text-center md:text-right space-y-1">
                <p class="text-6xl font-black text-white">4.9<span class="text-2xl text-zinc-500">/5</span></p>
                <div class="flex gap-1 text-[#E8C87A] justify-center md:justify-start text-sm">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-xs text-zinc-400">بناءً على آراء زبناء حقيقيين</p>
            </div>
            <div class="space-y-2 text-xs">
                @foreach([5=>92,4=>6,3=>2] as $star=>$pct)
                <div class="flex items-center gap-3"><span class="w-6 text-zinc-300 font-bold">{{ $star }} ★</span><div class="flex-1 h-2 bg-white/10 rounded-full overflow-hidden"><div class="h-full bg-gradient-to-l from-[#E8C87A] to-[#F9E8B8] rounded-full" style="width:{{ $pct }}%"></div></div><span class="w-8 text-zinc-400">{{ $pct }}%</span></div>
                @endforeach
            </div>
            <div class="flex flex-col justify-center items-center md:items-end gap-2">
                <p class="text-sm font-bold text-white">جربتي الخدمة ديالنا؟</p>
                <p class="text-xs text-zinc-400 text-center md:text-left">رأيك كيهمنا وكيعاون زبناء آخرين يتيقو فينا.</p>
                <a href="#addReviewBox" class="mt-1 px-5 py-2.5 rounded-full bg-[#E8C87A] text-black text-xs font-black hover:bg-[#F9E8B8] transition">✍️ كتب رأيك دابا</a>
            </div>
        </div>

        {{-- ADD REVIEW - GLASS NO CARD --}}
        <div id="addReviewBox" class="py-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div><h3 class="text-xl font-black text-white">أضف تقييمك</h3><p id="chosenStarsText" class="text-xs text-zinc-400 mt-1">اختر عدد النجوم أولاً لإظهار نموذج كتابة الرأي</p></div>
                <div id="topStarPicker" class="flex items-center gap-2 px-5 py-3 rounded-full bg-zinc-900/80 border border-[#E8C87A]/30 w-fit backdrop-blur">
                    @for($s=1;$s<=5;$s++)
                    <button type="button" data-star="{{ $s }}" class="top-star-btn text-[26px] text-zinc-600 cursor-pointer transition hover:scale-125"><i class="fa-regular fa-star"></i></button>
                    @endfor
                </div>
            </div>
            <div id="reviewSuccessAlert" class="hidden p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-sm text-emerald-200 font-bold">✓ تم نشر رأيك وتقييمك بنجاح. شكراً لك!</div>
            <form id="addReviewForm" class="hidden space-y-4 pt-6 border-t border-white/10">
                <input type="hidden" id="reviewer_rating" name="rating" value="">
                <div class="flex justify-between text-xs"><span class="font-bold text-[#F9E8B8]">التقييم: <strong id="selectedRatingBadge" class="text-[#E8C87A]">0 / 5</strong></span><button type="button" id="hideFormBtn" class="text-zinc-400 hover:text-white cursor-pointer">إخفاء ✕</button></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <input type="text" id="reviewer_name" required placeholder="الاسم الكامل *" class="lux-input w-full px-4 py-3 rounded-xl text-sm text-white placeholder:text-zinc-500">
                    <input type="text" id="reviewer_city" required placeholder="المدينة * مثال: طنجة" class="lux-input w-full px-4 py-3 rounded-xl text-sm text-white placeholder:text-zinc-500">
                    <input type="text" id="reviewer_car" placeholder="السيارة (اختياري)" class="lux-input w-full px-4 py-3 rounded-xl text-sm text-white placeholder:text-zinc-500">
                </div>
                <textarea id="reviewer_comment" rows="3" required placeholder="اكتب تعليقك هنا... كيف كانت التجربة؟" class="lux-input w-full px-4 py-3 rounded-xl text-sm text-white placeholder:text-zinc-500"></textarea>
                <div class="flex justify-end"><button type="submit" class="px-7 py-3 rounded-full bg-[#E8C87A] text-black text-sm font-black hover:bg-[#F9E8B8] transition cursor-pointer">نشر الرأي →</button></div>
            </form>
        </div>

        {{-- LIST - NO CARDS --}}
        <div id="reviewsStack" class="flex flex-col"></div>
        <div id="showMoreWrapper" class="hidden pt-4 text-center">
            <button id="showMoreBtn" class="px-8 py-3.5 rounded-full bg-white/[0.06] hover:bg-white/[0.1] border border-[#E8C87A]/40 text-sm font-bold text-[#F9E8B8] cursor-pointer transition">عرض المزيد ↓</button>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Reveal on scroll
    const observer = new IntersectionObserver((entries)=>{ entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('active'); }); },{threshold:0.12});
    document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));

    // 3D Tilt
    document.querySelectorAll('.tilt-wrap').forEach(wrap=>{
        const img = wrap.querySelector('.tilt-img');
        wrap.addEventListener('mousemove', e=>{
            const r = wrap.getBoundingClientRect();
            const x = (e.clientX - r.left)/r.width - .5;
            const y = (e.clientY - r.top)/r.height - .5;
            img.style.transform = `rotateY(${x*10}deg) rotateX(${-y*10}deg) scale(1.05)`;
        });
        wrap.addEventListener('mouseleave', ()=>{ img.style.transform='rotateY(0) rotateX(0) scale(1.02)'; });
    });

    // Reviews Logic (same as before)
    const STORAGE_KEY='med_royale_reviews_2sec_v1';
    const defaultReviews=@json($initialReviews);
    const starBtns=document.querySelectorAll('.top-star-btn');
    const chosenStarsText=document.getElementById('chosenStarsText');
    const selectedRatingBadge=document.getElementById('selectedRatingBadge');
    const ratingInput=document.getElementById('reviewer_rating');
    const form=document.getElementById('addReviewForm');
    const hideFormBtn=document.getElementById('hideFormBtn');
    const successAlert=document.getElementById('reviewSuccessAlert');
    const stackEl=document.getElementById('reviewsStack');
    const showMoreWrapper=document.getElementById('showMoreWrapper');
    const showMoreBtn=document.getElementById('showMoreBtn');
    const counterEl=document.getElementById('reviewsCounter');
    let allReviews=[], visibleLimit=3, selectedStar=0;

    function loadReviews(){ try{ const raw=localStorage.getItem(STORAGE_KEY); if(raw){ const p=JSON.parse(raw); if(Array.isArray(p)&&p.length) return p; } }catch(e){} return [...defaultReviews]; }
    function saveReviews(){ try{ localStorage.setItem(STORAGE_KEY, JSON.stringify(allReviews)); }catch(e){} }
    function escapeHtml(s){ const d=document.createElement('div'); d.textContent=s||''; return d.innerHTML; }
    function setRating(val){
        selectedStar=val; if(ratingInput) ratingInput.value=val;
        if(chosenStarsText) chosenStarsText.textContent=`اخترت ${val} من 5 نجوم - ممتاز!`;
        if(selectedRatingBadge) selectedRatingBadge.textContent=`${val} / 5`;
        starBtns.forEach(btn=>{ const s=parseInt(btn.dataset.star,10); const icon=btn.querySelector('i'); if(!icon) return;
            if(s<=val){ icon.className='fa-solid fa-star'; btn.classList.remove('text-zinc-600'); btn.classList.add('text-[#E8C87A]'); }
            else { icon.className='fa-regular fa-star'; btn.classList.remove('text-[#E8C87A]'); btn.classList.add('text-zinc-600'); }
        });
        if(form) form.classList.remove('hidden');
    }
    starBtns.forEach(btn=>btn.addEventListener('click',()=>setRating(parseInt(btn.dataset.star,10))));
    if(hideFormBtn&&form) hideFormBtn.addEventListener('click',()=>form.classList.add('hidden'));

    function renderReviews(){
        if(!stackEl) return; stackEl.innerHTML='';
        allReviews.slice(0,visibleLimit).forEach(rev=>{
            const stars=Math.min(5,Math.max(1,parseInt(rev.rating||5,10)));
            let starsHtml=''; for(let i=1;i<=5;i++) starsHtml+=`<i class="${i<=stars?'fa-solid':'fa-regular'} fa-star"></i>`;
            const initial = (rev.name||'M').trim().charAt(0).toUpperCase();
            const card=document.createElement('article');
            card.className='review-row py-6 flex gap-4 items-start';
            card.innerHTML=`
                <div class="avatar-circle">${escapeHtml(initial)}</div>
                <div class="flex-1 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap"><span class="font-black text-white text-[15px]">${escapeHtml(rev.name)}</span><span class="text-xs text-zinc-500">• ${escapeHtml(rev.city||'')}</span>${rev.car?`<span class="text-[11px] px-2.5 py-1 rounded-full bg-[#E8C87A]/10 border border-[#E8C87A]/25 text-[#F9E8B8] font-bold">${escapeHtml(rev.car)}</span>`:''}</div>
                        <span class="text-[11px] text-zinc-500">${escapeHtml(rev.date||'')}</span>
                    </div>
                    <div class="flex items-center gap-1 text-[#E8C87A] text-xs">${starsHtml} <span class="text-zinc-400 mr-1 font-bold">${stars}.0</span></div>
                    <p class="text-sm text-zinc-300 leading-[1.8]">“${escapeHtml(rev.comment)}”</p>
                </div>`;
            stackEl.appendChild(card);
        });
        if(counterEl) counterEl.textContent=`عرض ${Math.min(visibleLimit, allReviews.length)} من أصل ${allReviews.length} رأي`;
        if(showMoreWrapper) showMoreWrapper.classList.toggle('hidden', !(allReviews.length>visibleLimit));
    }
    if(showMoreBtn) showMoreBtn.addEventListener('click',()=>{ visibleLimit=allReviews.length; renderReviews(); });
    if(form) form.addEventListener('submit', e=>{
        e.preventDefault(); if(!selectedStar) return;
        const nameVal=document.getElementById('reviewer_name')?.value.trim()||'';
        const cityVal=document.getElementById('reviewer_city')?.value.trim()||'';
        const carVal=document.getElementById('reviewer_car')?.value.trim()||'';
        const commentVal=document.getElementById('reviewer_comment')?.value.trim()||'';
        if(!nameVal||!cityVal||!commentVal) return;
        allReviews.unshift({name:nameVal,city:cityVal,car:carVal,rating:selectedStar,comment:commentVal,date:'اليوم'});
        saveReviews(); if(visibleLimit<3) visibleLimit=3; renderReviews();
        form.reset(); form.classList.add('hidden'); selectedStar=0;
        if(chosenStarsText) chosenStarsText.textContent='اختر عدد النجوم أولاً لإظهار نموذج كتابة الرأي';
        starBtns.forEach(btn=>{ const icon=btn.querySelector('i'); if(icon) icon.className='fa-regular fa-star'; btn.classList.remove('text-[#E8C87A]'); btn.classList.add('text-zinc-600'); });
        if(successAlert) successAlert.classList.remove('hidden');
    });
    allReviews=loadReviews(); renderReviews();
});
</script>
@endsection