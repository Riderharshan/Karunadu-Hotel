@extends('layouts.app')
@section('title','Restaurant - Karunadu Hotel')
@push('styles')
@php
  $headerBg = file_exists(public_path('assets/images/restaurant/temple-header.jpg'))
              ? asset('assets/images/restaurant/temple-header.jpg')
              : (file_exists(public_path('assets/images/restaurant/temple-header.png'))
                  ? asset('assets/images/restaurant/temple-header.png')
                  : asset('assets/images/restaurant/header-bg.png'));
@endphp
<style>
/* ── Restaurant Page ── */
.food-card-new {
  background: var(--white);
  border-radius: 18px;
  overflow: hidden;
  border: 1px solid rgba(212,160,23,.18);
  transition: transform .3s ease, box-shadow .3s ease;
  height: 100%;
  display: flex;
  flex-direction: column;
}
.food-card-new:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 50px rgba(139,26,26,.13);
}
.food-card-img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
}
.food-card-body {
  padding: 16px 18px 18px;
  flex: 1;
  display: flex;
  flex-direction: column;
}
.food-card-title-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 8px;
  margin-bottom: 6px;
}
.food-card-name {
  font-size: 1rem;
  font-weight: 600;
  color: var(--text-dark);
  margin: 0;
  line-height: 1.3;
}
.veg-dot {
  width: 16px;
  height: 16px;
  border-radius: 3px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  margin-top: 3px;
}
.veg-dot-inner {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  display: block;
}
.food-card-desc {
  font-size: .8rem;
  color: var(--text-muted);
  margin: 0 0 10px;
  line-height: 1.5;
  flex: 1;
}
.food-card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-top: 1px solid rgba(212,160,23,.15);
  padding-top: 10px;
  margin-top: auto;
}
.food-card-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--red-primary);
  font-family: var(--font-display);
}
.food-card-time {
  font-size: .75rem;
  color: var(--text-muted);
}
.cat-header {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 28px;
  padding-bottom: 14px;
  border-bottom: 2px solid rgba(212,160,23,.3);
}
.cat-icon-box {
  width: 46px;
  height: 46px;
  background: linear-gradient(135deg,var(--red-primary),var(--red-dark));
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.cat-title {
  margin: 0;
  font-size: 1.4rem;
  color: var(--red-dark);
  font-family: var(--font-display);
}
.restaurant-hero-img {
  width: 100%;
  height: 450px;
  object-fit: cover;
  border-radius: 22px;
  box-shadow: 0 20px 60px rgba(139,26,26,.2);
}
.menu-tab-bar {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  justify-content: center;
  margin-top: 1.5rem;
}
.menu-tab-btn {
  padding: 8px 22px;
  border: 2px solid rgba(139,26,26,.3);
  border-radius: 50px;
  background: transparent;
  color: var(--text-muted);
  font-size: .85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all .25s ease;
  font-family: var(--font-body);
  letter-spacing: .03em;
}
.menu-tab-btn:hover,
.menu-tab-btn.active {
  background: var(--red-primary);
  border-color: var(--red-primary);
  color: #fff;
  box-shadow: 0 4px 18px rgba(139,26,26,.3);
}

/* ── Custom Restaurant Page Header ── */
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
    <nav aria-label="breadcrumb"><ol class="breadcrumb breadcrumb-custom"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item active">Restaurant</li></ol></nav>
    <h1 data-aos="fade-up">Our <em>Restaurant</em></h1>
    <p data-aos="fade-up" data-aos-delay="100">Authentic Karnataka cuisine crafted with love and tradition</p>
  </div>
</section>

<section class="section-padding" style="background:var(--cream-bg);">
  <div class="container-xl">

    {{-- ── Hero Banner ── --}}
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6" data-aos="fade-right">
        <img src="{{ url('assets/images/restaurant/hero.jpg') }}"
             alt="Karunadu Restaurant - Fine Karnataka Dining"
             class="restaurant-hero-img"
             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=700&q=80'">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="section-label">Fine Dining</div>
        <h2 class="section-title">A Culinary Journey Through <em>Karnataka</em></h2>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:20px;">
          Experience the rich flavours of South India at <strong>Ruchi</strong> — our signature restaurant.
          From traditional Sapta Saagara meals on banana leaves to contemporary Karnataka fusion,
          every dish tells a story of our heritage. Our chefs source the finest local ingredients
          to bring you the most authentic tastes of the Deccan Plateau.
        </p>
        <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:28px;">
          @foreach([
            ['fas fa-utensils','Authentic','Karnataka Cuisine'],
            ['fas fa-leaf','Fresh','Local Ingredients'],
            ['fas fa-clock','Open','7 AM – 11 PM'],
            ['fas fa-star','5-Star','Rated Dining'],
          ] as $f)
          <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:44px;height:44px;background:rgba(139,26,26,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;">
              <i class="{{ $f[0] }}" style="color:var(--red-primary);font-size:1rem;"></i>
            </div>
            <div>
              <strong style="display:block;font-size:.9rem;color:var(--text-dark);">{{ $f[1] }}</strong>
              <span style="font-size:.78rem;color:var(--text-muted);">{{ $f[2] }}</span>
            </div>
          </div>
          @endforeach
        </div>
        <a href="{{ route('contact') }}" class="btn-primary-custom">
          Reserve a Table <i class="fas fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>

    {{-- ── Menu Section ── --}}
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label">Our Menu</div>
      <h2 class="section-title text-center">Explore Our <em>Flavours</em></h2>
      <p style="color:var(--text-muted);max-width:600px;margin:0 auto;">
        From sunrise breakfasts to moonlit dinners — discover the full breadth of Karnataka's culinary heritage.
      </p>
    </div>

    {{-- ── Category Tabs (DB-driven) ── --}}
    @forelse($categories as $cat)
      @if($loop->first)
      <div class="menu-tab-bar mb-5" id="menuTabs" data-aos="fade-up" data-aos-delay="100">
        <button class="menu-tab-btn active" data-cat="all">All</button>
        @foreach($categories as $tabCat)
        <button class="menu-tab-btn" data-cat="cat-{{ $tabCat->id }}">{{ $tabCat->name }}</button>
        @endforeach
      </div>
      @endif

      <div class="menu-category mb-5 cat-section cat-{{ $cat->id }}" data-aos="fade-up">
        <div class="cat-header">
          <div class="cat-icon-box">
            <i class="{{ $cat->icon ?? 'fas fa-utensils' }}" style="color:#fff;font-size:1.1rem;"></i>
          </div>
          <h4 class="cat-title">{{ $cat->name }}</h4>
        </div>
        <div class="row g-4">
          @forelse($cat->items->where('is_available',true) as $item)
          <div class="col-xl-3 col-lg-4 col-md-6 menu-item cat-{{ $cat->id }}">
            <div class="food-card-new">
              <img src="{{ $item->image_url }}"
                   alt="{{ $item->name }}"
                   class="food-card-img"
                   onerror="this.onerror=null;this.src='{{ url('assets/images/food/masala-dosa.jpg') }}'">
              <div class="food-card-body">
                <div class="food-card-title-row">
                  <h6 class="food-card-name">{{ $item->name }}</h6>
                  <div class="veg-dot" style="border:2px solid {{ $item->type==='veg'?'#2ecc71':'#e74c3c' }};">
                    <span class="veg-dot-inner" style="background:{{ $item->type==='veg'?'#2ecc71':'#e74c3c' }};"></span>
                  </div>
                </div>
                @if($item->description)
                <p class="food-card-desc">{{ Str::limit($item->description, 80) }}</p>
                @endif
                <div class="food-card-footer">
                  <span class="food-card-price">₹{{ number_format($item->price) }}</span>
                  <span class="food-card-time"><i class="fas fa-clock me-1"></i>{{ $item->prep_time_minutes }} min</span>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12"><p class="text-muted">No items available in this category.</p></div>
          @endforelse
        </div>
      </div>
    @empty

    {{-- ── DEMO MENU (when no DB data) ── --}}
    @php
    $demoMenu = [
      [
        'name'  => 'Breakfast',
        'icon'  => 'fas fa-coffee',
        'id'    => 'breakfast',
        'items' => [
          ['Idli Vada Combo',       'Fluffy rice cakes with crispy lentil donuts, coconut chutney & hot sambar',  '₹120', 'veg',     15, 'idli-vada'],
          ['Masala Dosa',           'Crispy golden crepe stuffed with spiced potato masala, served with chutneys','₹150', 'veg',     20, 'masala-dosa'],
          ['Rava Upma',             'Semolina porridge with cashews, mustard, curry leaves & fresh coconut',      '₹90',  'veg',     10, 'rava-upma'],
          ['Akki Rotti',            'Rice-flour flatbread with green chilies, dill & fresh coconut, pan-crisped', '₹110', 'veg',     15, 'akki-rotti'],
          ['Neer Dosa',             'Delicate lace-thin rice crepes from coastal Karnataka, with coconut curry',  '₹130', 'veg',     18, 'neer-dosa'],
          ['Set Dosa',              'Soft spongy trio of small dosas with coconut & tomato chutneys',             '₹140', 'veg',     20, 'neer-dosa'],
          ['Poori Sagoo',           'Puffed golden wheat bread with spiced chickpea & potato gravy',             '₹130', 'veg',     20, 'akki-rotti'],
          ['Saagu Avalakki',        'Flattened rice cooked in aromatic vegetable saagu sauce',                    '₹100', 'veg',     12, 'rava-upma'],
        ],
      ],
      [
        'name'  => 'Main Course',
        'icon'  => 'fas fa-bowl-food',
        'id'    => 'maincourse',
        'items' => [
          ['Bisi Bele Bath',        "Karnataka's iconic rice-lentil-vegetable medley with ghee & cashews",        '₹200', 'veg',     25, 'bisi-bele-bath'],
          ['Jolada Rotti Thali',    'Pearl-millet flatbread with enne gulla, green chutney & groundnut chutney', '₹280', 'veg',     25, 'jolada-rotti'],
          ['Ragi Mudde & Saaru',    'Finger-millet balls with steaming rasam — a Mysuru classic',                '₹180', 'veg',     20, 'ragi-mudde'],
          ['Vangi Bath',            'Spiced brinjal rice cooked in Karnataka masala paste with cashews',          '₹190', 'veg',     22, 'bisi-bele-bath'],
          ['Chicken Saagu',         'Tender chicken in aromatic Karnataka whole-spice gravy',                    '₹320', 'non_veg', 30, 'chicken-saagu'],
          ['Mutton Curma',          'Slow-cooked Deccan mutton in rich onion-tomato gravy with roti',            '₹420', 'non_veg', 45, 'mutton-curry'],
          ['Kori Rotti',            'Coastal Mangalore-style chicken curry with crispy puffed rice sheets',      '₹380', 'non_veg', 35, 'chicken-saagu'],
          ['Fish Curry & Rice',     'Udupi-style coastal fish in tangy red coconut curry, served with rice',     '₹360', 'non_veg', 30, 'fish-curry'],
          ['Dum Biryani Karunadu',  'Slow-dum aromatic rice with saffron, whole spices & choice of veg/chicken','₹350', 'non_veg', 40, 'mutton-curry'],
          ['Paneer Butter Masala',  'Cottage cheese cubes in velvety tomato-cream-cashew gravy',                '₹280', 'veg',     25, 'jolada-rotti'],
        ],
      ],
      [
        'name'  => 'Coastal Specials',
        'icon'  => 'fas fa-fish',
        'id'    => 'coastal',
        'items' => [
          ['Karavali Prawn Gassi',  'Coastal prawn in tangy coconut-chilli gassi curry, Tulu Nadu style',        '₹450', 'non_veg', 30, 'fish-curry'],
          ['Kane Fish Fry',         'Ladyfish marinated in red Mangalore masala & shallow-fried to perfection',  '₹380', 'non_veg', 20, 'fish-curry'],
          ['Neer Dosa + Fish Curry','Lace rice crepes with Mangalorean fish curry — a coastal classic combo',    '₹420', 'non_veg', 25, 'neer-dosa'],
          ['Crab Sukka',            'Mud crab dry-roasted with Byadgi chillies, coconut & coastal spices',      '₹550', 'non_veg', 40, 'mutton-curry'],
          ['Clam Chutney',          'Tender clams tossed with fresh grated coconut, ginger & green chillies',   '₹280', 'non_veg', 20, 'chicken-saagu'],
        ],
      ],
      [
        'name'  => 'Snacks & Starters',
        'icon'  => 'fas fa-drumstick-bite',
        'id'    => 'starters',
        'items' => [
          ['Medu Vada',             'Crispy lentil doughnuts with coconut chutney & sambar',                     '₹80',  'veg',     10, 'idli-vada'],
          ['Gobi 65',               'Spicy cauliflower florets deep-fried with curry leaves & yogurt marinade',  '₹160', 'veg',     15, 'rava-upma'],
          ['Chicken 65 Karunadu',   'Classic Karnataka-style fiery chicken 65 with coriander & lime',            '₹220', 'non_veg', 20, 'chicken-saagu'],
          ['Sabudana Vada',         'Tapioca & peanut patties, crispy outside, soft inside, with green chutney', '₹110', 'veg',     12, 'akki-rotti'],
          ['Paneer Tikka',          'Cottage cheese marinated in tandoor spices, grilled over charcoal',         '₹240', 'veg',     18, 'jolada-rotti'],
          ['Chicken Sukka',         'Dry-spiced chicken tossed with freshly scraped coconut & Byadgi chillies',  '₹280', 'non_veg', 25, 'mutton-curry'],
        ],
      ],
      [
        'name'  => 'Desserts',
        'icon'  => 'fas fa-ice-cream',
        'id'    => 'desserts',
        'items' => [
          ['Mysore Pak',            'Traditional ghee-based sweet from the royal kitchens of Mysore',            '₹80',  'veg', 5,  'mysore-pak'],
          ['Kesari Bath',           'Saffron-soaked semolina sweet with cashews, raisins & cardamom',            '₹70',  'veg', 5,  'kesari-bath'],
          ['Dharwad Peda',          'Caramelised milk sweet — the pride of North Karnataka',                     '₹60',  'veg', 0,  'dharwad-peda'],
          ['Obbattu',               'Sweet lentil-stuffed flatbread drizzled with ghee & coconut milk',         '₹90',  'veg', 10, 'kesari-bath'],
          ['Shavige Payasa',        'Vermicelli cooked in reduced milk, jaggery & cardamom, with saffron',      '₹100', 'veg', 8,  'mysore-pak'],
          ['Karigadabu',            'Deep-fried sweet dumplings filled with coconut-jaggery mixture',           '₹80',  'veg', 10, 'dharwad-peda'],
        ],
      ],
      [
        'name'  => 'Beverages',
        'icon'  => 'fas fa-mug-hot',
        'id'    => 'beverages',
        'items' => [
          ['Filter Coffee',         'Strong South Indian drip coffee served in the traditional dabarah-tumbler', '₹60',  'veg', 5,  'kesari-bath'],
          ['Rasam Shot',            'Pepper-tamarind digestive rasam — the Karnataka after-meal essential',      '₹40',  'veg', 5,  'ragi-mudde'],
          ['Buttermilk Masala',     'Chilled spiced buttermilk with green chilli, ginger & fresh coriander',   '₹55',  'veg', 3,  'rava-upma'],
          ['Sugarcane Juice',       'Fresh-pressed sugarcane juice with ginger & lime — harvested daily',       '₹70',  'veg', 2,  'neer-dosa'],
          ['Tender Coconut Water',  'Fresh Malnad tender coconut served chilled at the table',                  '₹80',  'veg', 1,  'neer-dosa'],
          ['Kokum Sherbet',         'Coastal Karnataka kokum cooler with rock salt & cumin',                    '₹65',  'veg', 2,  'fish-curry'],
        ],
      ],
    ];
    @endphp

    {{-- Demo Tab Bar --}}
    <div class="menu-tab-bar mb-5" id="menuTabs" data-aos="fade-up" data-aos-delay="100">
      <button class="menu-tab-btn active" data-cat="all">All</button>
      @foreach($demoMenu as $dc)
      <button class="menu-tab-btn" data-cat="demo-{{ $dc['id'] }}">{{ $dc['name'] }}</button>
      @endforeach
    </div>

    @foreach($demoMenu as $dc)
    <div class="menu-category mb-5 cat-section demo-{{ $dc['id'] }}" data-aos="fade-up">
      <div class="cat-header">
        <div class="cat-icon-box">
          <i class="{{ $dc['icon'] }}" style="color:#fff;font-size:1.1rem;"></i>
        </div>
        <h4 class="cat-title">{{ $dc['name'] }}</h4>
      </div>
      <div class="row g-4">
        @foreach($dc['items'] as $di)
        @php
          $diName  = $di[0];
          $diDesc  = $di[1];
          $diPrice = $di[2];
          $diType  = $di[3];
          $diTime  = $di[4];
          $diImg   = $di[5];
          $vegColor = $diType === 'veg' ? '#2ecc71' : '#e74c3c';
        @endphp
        <div class="col-xl-3 col-lg-4 col-md-6">
          <div class="food-card-new">
            <img src="{{ url('assets/images/food/' . $diImg . '.jpg') }}"
                 alt="{{ $diName }}"
                 class="food-card-img"
                 onerror="this.onerror=null;this.src='{{ url('assets/images/food/masala-dosa.jpg') }}'">
            <div class="food-card-body">
              <div class="food-card-title-row">
                <h6 class="food-card-name">{{ $diName }}</h6>
                <div class="veg-dot" style="border:2px solid {{ $vegColor }};">
                  <span class="veg-dot-inner" style="background:{{ $vegColor }};"></span>
                </div>
              </div>
              <p class="food-card-desc">{{ $diDesc }}</p>
              <div class="food-card-footer">
                <span class="food-card-price">{{ $diPrice }}</span>
                @if($diTime > 0)
                <span class="food-card-time"><i class="fas fa-clock me-1"></i>{{ $diTime }} min</span>
                @else
                <span class="food-card-time"><i class="fas fa-bolt me-1"></i>Ready</span>
                @endif
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endforeach

    @endforelse

    {{-- ── Dining Info Strip ── --}}
    <div class="row g-4 mt-4" data-aos="fade-up">
      @foreach([
        ['fas fa-clock','Timings','Breakfast 7–10 AM · Lunch 12–3 PM · Dinner 7–11 PM'],
        ['fas fa-phone-alt','Reservations','+91 80 2222 3333 · info@karunadu.com'],
        ['fas fa-map-marker-alt','Location','Ground Floor, Karunadu Hotel · Palace Road, Bengaluru'],
        ['fas fa-concierge-bell','Room Service','Available 7 AM – 11 PM · Dial 0 from your room'],
      ] as $info)
      <div class="col-lg-3 col-md-6">
        <div style="background:var(--white);border-radius:16px;padding:24px;border:1px solid rgba(212,160,23,.18);text-align:center;height:100%;">
          <div style="width:52px;height:52px;background:linear-gradient(135deg,var(--red-primary),var(--red-dark));border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
            <i class="{{ $info[0] }}" style="color:#fff;font-size:1.2rem;"></i>
          </div>
          <h6 style="font-weight:700;color:var(--text-dark);margin-bottom:6px;">{{ $info[1] }}</h6>
          <p style="font-size:.82rem;color:var(--text-muted);margin:0;line-height:1.6;">{{ $info[2] }}</p>
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabs = document.querySelectorAll('#menuTabs .menu-tab-btn');
  const sections = document.querySelectorAll('.cat-section');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const cat = tab.dataset.cat;
      sections.forEach(s => {
        if (cat === 'all') {
          s.style.display = 'block';
        } else {
          s.style.display = s.classList.contains(cat) ? 'block' : 'none';
        }
      });
      // Smooth scroll to menu
      document.getElementById('menuTabs').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  });
});
</script>
@endpush
