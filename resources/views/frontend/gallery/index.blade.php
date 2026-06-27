@extends('layouts.app')
@section('title','Gallery - Karunadu Hotel')
@push('styles')
@php
  $headerBg = file_exists(public_path('assets/images/gallery-header.png'))
              ? asset('assets/images/gallery-header.png')
              : (file_exists(public_path('assets/images/gallery-header.jpg'))
                  ? asset('assets/images/gallery-header.jpg')
                  : asset('assets/images/restaurant/header-bg.png'));
@endphp
<style>
/* ── Custom Gallery Page Header ── */
.page-header-section {
  position: relative;
  background: linear-gradient(135deg, rgba(26, 10, 0, 0.85) 0%, rgba(107, 15, 15, 0.75) 100%), url('{{ $headerBg }}') no-repeat center center;
  background-size: cover;
  padding: 140px 0 80px;
}
.page-header-section h1 {
  font-family: var(--font-display);
  font-size: 3.5rem;
  font-weight: 700;
  letter-spacing: 1px;
}
.page-header-section h1 em {
  font-style: italic;
  color: var(--gold-light) !important;
}
.page-header-section p {
  font-family: var(--font-serif);
  font-size: 1.2rem;
  opacity: 0.9;
  letter-spacing: 0.5px;
}
.breadcrumb-custom .breadcrumb-item a {
  color: rgba(255, 255, 255, 0.8);
  font-weight: 500;
  letter-spacing: 1px;
  text-transform: uppercase;
  font-size: 0.75rem;
}
.breadcrumb-custom .breadcrumb-item.active {
  color: var(--gold-light);
  font-weight: 600;
  letter-spacing: 1px;
  text-transform: uppercase;
  font-size: 0.75rem;
}
.breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
  color: rgba(255, 255, 255, 0.5);
}
</style>
@endpush
@section('content')

<section class="page-header-section">
  <div class="container-xl">
    <nav aria-label="breadcrumb"><ol class="breadcrumb breadcrumb-custom"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item active">Gallery</li></ol></nav>
    <h1 data-aos="fade-up">Our <em>Gallery</em></h1>
    <p data-aos="fade-up" data-aos-delay="100">A visual journey through Karunadu's luxury and beauty</p>
  </div>
</section>


<section class="section-padding" style="background:var(--cream-bg);">
  <div class="container-xl">
    <div class="gallery-tabs" data-aos="fade-up">
      <button class="gallery-tab active" data-category="all">All</button>
      @foreach(['hotel','rooms','restaurant','pool','events'] as $cat)
      <button class="gallery-tab" data-category="{{ $cat }}">{{ ucfirst($cat) }}</button>
      @endforeach
    </div>

    <div class="gallery-masonry" data-aos="fade-up" data-aos-delay="100">
      @php $allImages = $gallery->flatten(); @endphp
      @forelse($allImages as $item)
      <div class="gallery-masonry-item" data-category="{{ $item->category }}">
        <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
             onerror="this.src='https://picsum.photos/seed/{{ $item->id }}/600/{{ 300+($loop->index%3)*100 }}'">
        <div class="gallery-hover">
          <i class="fas fa-expand-alt"></i>
          <span>{{ $item->title }}</span>
        </div>
      </div>
      @empty
      @foreach(range(1,12) as $i)
      <div class="gallery-masonry-item" data-category="{{ ['hotel','rooms','restaurant','pool'][$i%4] }}">
        <img src="https://picsum.photos/seed/karunadu{{ $i }}/600/{{ 300+($i%3)*120 }}" alt="Gallery Image {{ $i }}">
        <div class="gallery-hover"><i class="fas fa-expand-alt"></i><span>Karunadu Hotel</span></div>
      </div>
      @endforeach
      @endforelse
    </div>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightboxOverlay">
  <button class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></button>
  <button class="lightbox-prev"><i class="fas fa-chevron-left"></i></button>
  <img src="" alt="Gallery" class="lightbox-img" id="lightboxImg">
  <button class="lightbox-next"><i class="fas fa-chevron-right"></i></button>
</div>
@endsection
@push('scripts')
<script>
// Gallery tabs filter
document.querySelectorAll('.gallery-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.gallery-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    const cat = tab.dataset.category;
    document.querySelectorAll('.gallery-masonry-item').forEach(item => {
      item.style.display = (cat === 'all' || item.dataset.category === cat) ? 'block' : 'none';
    });
  });
});
// Lightbox
const overlay = document.getElementById('lightboxOverlay');
const img = document.getElementById('lightboxImg');
const items = [...document.querySelectorAll('.gallery-masonry-item img')];
let cur = 0;
document.querySelectorAll('.gallery-masonry-item').forEach((el, i) => {
  el.addEventListener('click', () => { cur = i; img.src = items[i].src; overlay.classList.add('active'); document.body.style.overflow='hidden'; });
});
document.getElementById('lightboxClose').onclick = () => { overlay.classList.remove('active'); document.body.style.overflow=''; };
overlay.addEventListener('click', e => { if(e.target===overlay){overlay.classList.remove('active');document.body.style.overflow='';} });
document.querySelector('.lightbox-prev').onclick = () => { cur=(cur-1+items.length)%items.length; img.src=items[cur].src; };
document.querySelector('.lightbox-next').onclick = () => { cur=(cur+1)%items.length; img.src=items[cur].src; };
document.addEventListener('keydown', e => {
  if(!overlay.classList.contains('active'))return;
  if(e.key==='Escape'){overlay.classList.remove('active');document.body.style.overflow='';}
  if(e.key==='ArrowLeft'){cur=(cur-1+items.length)%items.length;img.src=items[cur].src;}
  if(e.key==='ArrowRight'){cur=(cur+1)%items.length;img.src=items[cur].src;}
});
</script>
@endpush
