<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, RoomType, Room, RoomImage, Staff, Booking, Payment,
                Review, Service, Gallery, FoodCategory, FoodItem, Notification};
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. USERS
        // =============================================
        $admin = User::create([
            'name'     => 'Hotel Admin',
            'email'    => 'admin@karunadu.com',
            'phone'    => '+91 80 2222 3333',
            'role'     => 'admin',
            'status'   => 'active',
            'city'     => 'Bengaluru',
            'state'    => 'Karnataka',
            'password' => Hash::make('Admin@123'),
            'email_verified_at' => now(),
        ]);

        $manager = User::create([
            'name'     => 'Ravi Kumar',
            'email'    => 'manager@karunadu.com',
            'phone'    => '+91 98765 43210',
            'role'     => 'staff',
            'status'   => 'active',
            'city'     => 'Bengaluru',
            'state'    => 'Karnataka',
            'password' => Hash::make('Staff@123'),
            'email_verified_at' => now(),
        ]);

        $receptionist = User::create([
            'name'     => 'Priya Nair',
            'email'    => 'reception@karunadu.com',
            'phone'    => '+91 99887 76655',
            'role'     => 'staff',
            'status'   => 'active',
            'password' => Hash::make('Staff@123'),
            'email_verified_at' => now(),
        ]);

        $customers = [
            ['Arjun Sharma',   'arjun@example.com',   '+91 91234 56789', 'Bengaluru', 'Karnataka'],
            ['Meera Reddy',    'meera@example.com',   '+91 92345 67890', 'Mysuru',    'Karnataka'],
            ['Vikram Naidu',   'vikram@example.com',  '+91 93456 78901', 'Mangaluru', 'Karnataka'],
            ['Anita Patel',    'anita@example.com',   '+91 94567 89012', 'Hubli',     'Karnataka'],
            ['Rahul Joshi',    'rahul@example.com',   '+91 95678 90123', 'Belagavi',  'Karnataka'],
            ['Demo Guest',     'guest@karunadu.com',  '+91 96789 01234', 'Bengaluru', 'Karnataka'],
        ];

        $customerUsers = [];
        foreach ($customers as $c) {
            $customerUsers[] = User::create([
                'name'     => $c[0],
                'email'    => $c[1],
                'phone'    => $c[2],
                'city'     => $c[3],
                'state'    => $c[4],
                'role'     => 'customer',
                'status'   => 'active',
                'password' => Hash::make('Guest@123'),
                'email_verified_at' => now(),
            ]);
        }

        // =============================================
        // 2. STAFF PROFILES
        // =============================================
        Staff::create([
            'user_id'     => $manager->id,
            'employee_id' => 'EMP-0001',
            'role'        => 'manager',
            'department'  => 'Management',
            'salary'      => 65000,
            'joining_date'=> '2020-01-15',
            'shift'       => 'morning',
            'status'      => 'active',
        ]);

        Staff::create([
            'user_id'     => $receptionist->id,
            'employee_id' => 'EMP-0002',
            'role'        => 'receptionist',
            'department'  => 'Front Desk',
            'salary'      => 32000,
            'joining_date'=> '2021-06-01',
            'shift'       => 'morning',
            'status'      => 'active',
        ]);

        // =============================================
        // 3. ROOM TYPES
        // =============================================
        $types = [
            ['name'=>'Standard Single', 'slug'=>'standard-single', 'base_price'=>2500, 'max_occupancy'=>1, 'total_rooms'=>10,
             'amenities'=>['WiFi','AC','TV','Hot Water','Room Service']],
            ['name'=>'Standard Double', 'slug'=>'standard-double', 'base_price'=>3500, 'max_occupancy'=>2, 'total_rooms'=>15,
             'amenities'=>['WiFi','AC','TV','Hot Water','Room Service','Mini Fridge']],
            ['name'=>'Deluxe Room',     'slug'=>'deluxe',          'base_price'=>5500, 'max_occupancy'=>2, 'total_rooms'=>12,
             'amenities'=>['WiFi','AC','Smart TV','Bathtub','Room Service','Mini Bar','Balcony']],
            ['name'=>'Suite',           'slug'=>'suite',           'base_price'=>9500, 'max_occupancy'=>4, 'total_rooms'=>6,
             'amenities'=>['WiFi','AC','Smart TV','Jacuzzi','Butler Service','Mini Bar','Living Room','Balcony']],
            ['name'=>'Presidential Suite','slug'=>'presidential',  'base_price'=>18000,'max_occupancy'=>6, 'total_rooms'=>2,
             'amenities'=>['WiFi','AC','Smart TV','Private Pool','Butler Service','Mini Bar','Kitchen','Dining Room','Balcony']],
        ];

        $roomTypeModels = [];
        foreach ($types as $t) {
            $roomTypeModels[] = RoomType::create($t);
        }

        // =============================================
        // 4. ROOMS
        // =============================================
        $roomsData = [
            // Standard Single
            ['101','1','ac', 2500,  $roomTypeModels[0], false, ['City View','Work Desk']],
            ['102','1','non_ac',2200, $roomTypeModels[0], false, ['Garden View']],
            ['103','1','ac', 2500,  $roomTypeModels[0], false, ['City View']],
            // Standard Double
            ['201','2','ac', 3500,  $roomTypeModels[1], false, ['City View','Work Desk','Sofa']],
            ['202','2','ac', 3500,  $roomTypeModels[1], false, ['Garden View','Sofa']],
            ['203','2','non_ac',3000,$roomTypeModels[1], false, ['Pool View']],
            // Deluxe
            ['301','3','ac', 5500,  $roomTypeModels[2], true,  ['Balcony','City View','Bathtub','Work Desk']],
            ['302','3','ac', 5500,  $roomTypeModels[2], true,  ['Balcony','Garden View','Rain Shower']],
            ['303','3','ac', 6000,  $roomTypeModels[2], true,  ['Balcony','Palace View','Bathtub','Sofa']],
            // Suite
            ['401','4','ac', 9500,  $roomTypeModels[3], true,  ['Living Room','Balcony','Jacuzzi','Dining Area']],
            ['402','4','ac', 9500,  $roomTypeModels[3], true,  ['Living Room','Pool View','Jacuzzi']],
            // Presidential
            ['501','5','ac', 18000, $roomTypeModels[4], true,  ['Private Pool','Panoramic View','Kitchen','Dining Room','Study']],
            ['502','5','ac', 20000, $roomTypeModels[4], true,  ['Private Pool','Heritage View','Full Kitchen','Home Theater']],
        ];

        $roomModels = [];
        $sizeBySuffix = ['0'=>280,'1'=>320,'2'=>350,'3'=>480,'4'=>650];
        foreach ($roomsData as $r) {
            $suffix = substr($r[0],0,1);
            $rm = Room::create([
                'room_number'    => $r[0],
                'floor_number'   => (int)$r[1],
                'ac_type'        => $r[2],
                'price_per_night'=> $r[3],
                'price_per_week' => $r[3]*6,
                'price_per_month'=> $r[3]*25,
                'room_type_id'   => $r[4]->id,
                'is_featured'    => $r[5],
                'status'         => 'available',
                'features'       => $r[6],
                'size_sqft'      => ($sizeBySuffix[$suffix] ?? 300),
                'description'    => 'Experience the finest Karnataka hospitality in Room '.$r[0].'. Beautifully appointed with traditional décor and modern amenities.',
            ]);

            // Placeholder images using picsum
            $seeds = ['karunadu'.$r[0].'a','karunadu'.$r[0].'b','karunadu'.$r[0].'c'];
            foreach ($seeds as $si => $seed) {
                RoomImage::create([
                    'room_id'    => $rm->id,
                    'image_path' => 'rooms/placeholder-'.$rm->id.'-'.$si.'.jpg',
                    'is_primary' => $si === 0,
                    'sort_order' => $si,
                    'caption'    => 'Room '.$r[0].' View '.($si+1),
                ]);
            }

            $roomModels[] = $rm;
        }

        // =============================================
        // 5. BOOKINGS & PAYMENTS
        // =============================================
        $bookingData = [
            [$customerUsers[0], $roomModels[6],  '-30 days', '-23 days', 'checked_out', 'paid'],
            [$customerUsers[1], $roomModels[9],  '-15 days', '-10 days', 'checked_out', 'paid'],
            [$customerUsers[2], $roomModels[3],   '-5 days',  '-2 days', 'checked_out', 'paid'],
            [$customerUsers[3], $roomModels[7],   '+2 days',  '+5 days', 'confirmed',   'paid'],
            [$customerUsers[4], $roomModels[10],  '+3 days',  '+7 days', 'confirmed',   'partial'],
            [$customerUsers[5], $roomModels[1],   'today',    '+3 days', 'checked_in',  'paid'],
            [$customerUsers[0], $roomModels[11],  '+10 days', '+14 days','confirmed',   'unpaid'],
            [$customerUsers[1], $roomModels[4],   '+7 days',  '+9 days', 'pending',     'unpaid'],
        ];

        foreach ($bookingData as [$user, $room, $ci, $co, $status, $payStatus]) {
            $checkIn  = Carbon::parse($ci === 'today' ? 'today' : "now $ci");
            $checkOut = Carbon::parse($co === 'today' ? 'today' : "now $co");
            $nights   = max(1, $checkIn->diffInDays($checkOut));
            $roomPrice= $room->price_per_night * $nights;
            $tax      = $roomPrice * 0.18;
            $total    = $roomPrice + $tax;
            $paid     = $payStatus === 'paid' ? $total : ($payStatus === 'partial' ? $total * 0.5 : 0);
            $balance  = $total - $paid;

            $year = date('Y');
            static $bCount = 0; $bCount++;
            $bNum = 'KRN-'.$year.'-'.str_pad($bCount, 5, '0', STR_PAD_LEFT);

            $booking = Booking::create([
                'booking_number'  => $bNum,
                'user_id'         => $user->id,
                'room_id'         => $room->id,
                'check_in'        => $checkIn,
                'check_out'       => $checkOut,
                'total_nights'    => $nights,
                'adults'          => rand(1,2),
                'children'        => rand(0,1),
                'room_price'      => $roomPrice,
                'service_charges' => 0,
                'tax_amount'      => $tax,
                'discount_amount' => 0,
                'total_amount'    => $total,
                'paid_amount'     => $paid,
                'balance_amount'  => $balance,
                'status'          => $status,
                'payment_status'  => $payStatus,
                'source'          => 'website',
            ]);

            if ($paid > 0) {
                Payment::create([
                    'transaction_id' => 'TXN-'.strtoupper(uniqid()),
                    'booking_id'     => $booking->id,
                    'user_id'        => $user->id,
                    'amount'         => $paid,
                    'payment_method' => ['cash','upi','card'][rand(0,2)],
                    'payment_type'   => $payStatus === 'paid' ? 'full' : 'advance',
                    'status'         => 'success',
                    'paid_at'        => now(),
                ]);
            }

            // Reviews for past bookings
            if (in_array($status, ['checked_out'])) {
                Review::create([
                    'user_id'            => $user->id,
                    'booking_id'         => $booking->id,
                    'room_id'            => $room->id,
                    'overall_rating'     => rand(4,5),
                    'cleanliness_rating' => rand(4,5),
                    'service_rating'     => rand(4,5),
                    'food_rating'        => rand(3,5),
                    'value_rating'       => rand(4,5),
                    'title'              => ['Absolutely Magnificent!', 'Royal Experience', 'Best Hotel in Karnataka', 'Exceeded Expectations'][rand(0,3)],
                    'review_text'        => 'An absolutely wonderful stay at Karunadu Hotel. The Karnataka heritage ambiance combined with world-class service made this trip truly unforgettable. The staff was incredibly warm and the food was authentic and delicious. Will definitely return!',
                    'status'             => 'approved',
                    'approved_at'        => now(),
                ]);
            }
        }

        // =============================================
        // 6. SERVICES
        // =============================================
        $services = [
            ['Spa & Wellness',    'spa',          'spa',          'Ayurvedic and modern spa treatments', 1500, 'fas fa-spa'],
            ['Fitness Center',    'gym',          'gym',          '24/7 state-of-the-art fitness center', 0,    'fas fa-dumbbell'],
            ['Swimming Pool',     'pool',         'pool',         'Heated infinity pool with pool bar',   0,    'fas fa-swimmer'],
            ['Cab Booking',       'cab',          'cab',          'Airport transfers and city tours',     500,  'fas fa-car'],
            ['Laundry Service',   'laundry',      'laundry',      'Same-day laundry and dry cleaning',    50,   'fas fa-tshirt'],
            ['Room Service',      'room-service', 'room_service', '24/7 in-room dining service',          0,    'fas fa-concierge-bell'],
        ];

        foreach ($services as $s) {
            Service::create([
                'name'        => $s[0],
                'slug'        => $s[1],
                'type'        => $s[2],
                'description' => $s[3],
                'price'       => $s[4],
                'icon'        => $s[5],
                'is_active'   => true,
            ]);
        }

        // =============================================
        // 7. FOOD CATEGORIES & ITEMS
        // =============================================
        $foodCats = [
            ['Breakfast',    'fas fa-coffee'],
            ['Main Course',  'fas fa-utensils'],
            ['Biryani',      'fas fa-bowl-food'],
            ['Desserts',     'fas fa-ice-cream'],
            ['Beverages',    'fas fa-glass-water'],
            ['Starters',     'fas fa-drumstick-bite'],
        ];

        $foodItems = [
            0 => [
                ['Idli Vada Combo','Classic Karnataka breakfast - 2 idlis with 2 vadas, sambar & chutney',120,'veg',15,true,'idli-vada.jpg'],
                ['Masala Dosa','Crispy golden dosa with spiced potato filling and coconut chutney',150,'veg',20,true,'masala-dosa.jpg'],
                ['Rava Upma','Semolina upma with cashews, vegetables and lemon',90,'veg',10,false,'rava-upma.jpg'],
                ['Kesari Bath','Sweet saffron semolina pudding with cashews and raisins',80,'veg',10,false,'kesari-bath.jpg'],
                ['English Breakfast','Eggs, toast, sausage, baked beans and grilled tomatoes',280,'non_veg',20,false,'english-breakfast.jpg'],
            ],
            1 => [
                ['Bisi Bele Bath','Karnataka iconic dish - rice with lentils, vegetables in aromatic spices',200,'veg',25,true,'bisi-bele-bath.jpg'],
                ['Chicken Saagu','Tender chicken pieces in rich Karnataka spice gravy with coconut',320,'non_veg',30,true,'chicken-saagu.jpg'],
                ['Jolada Rotti Thali','Pearl millet flatbread served with curries and sides',280,'veg',20,false,'jolada-rotti.jpg'],
                ['Mutton Curry','Slow-cooked mutton in traditional Karnataka masala',380,'non_veg',40,false,'mutton-curry.jpg'],
                ['Paneer Butter Masala','Cottage cheese in rich buttery tomato gravy',260,'veg',20,false,'paneer-butter-masala.jpg'],
            ],
            2 => [
                ['Chicken Biryani','Aromatic basmati rice with tender chicken, dum cooked to perfection',350,'non_veg',35,true,'chicken-biryani.jpg'],
                ['Mutton Biryani','Succulent mutton pieces with fragrant long-grain rice',420,'non_veg',45,true,'mutton-biryani.jpg'],
                ['Vegetable Biryani','Mixed vegetables with basmati rice in aromatic spices',250,'veg',30,false,'vegetable-biryani.jpg'],
            ],
            3 => [
                ['Mysore Pak','Traditional ghee-laden sweet from Mysore palace kitchens',80,'veg',5,true,'mysore-pak.jpg'],
                ['Dharwad Peda','Iconic Karnataka milk sweet with cardamom',60,'veg',0,true,'dharwad-peda.jpg'],
                ['Gulab Jamun','Soft milk dumplings in rose-scented sugar syrup',70,'veg',5,false,'gulab-jamun.jpg'],
                ['Ice Cream Platter','Assorted artisan ice cream with waffle and fruit',150,'veg',5,false,'ice-cream-platter.jpg'],
            ],
            4 => [
                ['Fresh Lime Soda','Sweet or salted lime juice with soda',60,'veg',5,false,'fresh-lime-soda.jpg'],
                ['Filter Coffee','Traditional South Indian filter coffee with froth',50,'veg',5,true,'filter-coffee.jpg'],
                ['Masala Chai','Spiced ginger cardamom tea',40,'veg',5,false,'masala-chai.jpg'],
                ['Tender Coconut','Fresh tender coconut water served chilled',80,'veg',0,false,'tender-coconut.jpg'],
                ['Fresh Juice','Seasonal fruit juice made to order',90,'veg',10,false,'fresh-juice.jpg'],
            ],
            5 => [
                ['Chicken 65','Crispy deep-fried chicken in South Indian spices',220,'non_veg',20,true,'chicken-65.jpg'],
                ['Paneer Tikka','Marinated cottage cheese grilled in tandoor',200,'veg',20,false,'paneer-tikka.jpg'],
                ['Gobi Manchurian','Crispy cauliflower in Indo-Chinese sauce',160,'veg',15,false,'gobi-manchurian.jpg'],
                ['Fish Fry','Coastal style spiced fish fry with lemon',280,'non_veg',25,true,'fish-fry.jpg'],
            ],
        ];

        foreach ($foodCats as $ci => $cat) {
            $catModel = FoodCategory::create(['name'=>$cat[0],'icon'=>$cat[1],'is_active'=>true]);
            foreach ($foodItems[$ci] ?? [] as $item) {
                FoodItem::create([
                    'category_id'      => $catModel->id,
                    'name'             => $item[0],
                    'description'      => $item[1],
                    'price'            => $item[2],
                    'type'             => $item[3],
                    'prep_time_minutes'=> $item[4],
                    'is_featured'      => $item[5],
                    'is_available'     => true,
                    'image'            => isset($item[6]) ? 'assets/images/food/' . $item[6] : null,
                ]);
            }
        }

        // =============================================
        // 8. GALLERY
        // =============================================
        $galleryItems = [
            ['Grand Lobby',        'hotel',      1, 'gallery/placeholder-1.jpg'],
            ['Heritage Architecture','hotel',    2, 'gallery/placeholder-2.jpg'],
            ['Swimming Pool',      'pool',       3, 'gallery/placeholder-3.jpg'],
            ['Deluxe Room',        'rooms',      4, 'gallery/placeholder-4.jpg'],
            ['Suite Bedroom',      'rooms',      5, 'gallery/placeholder-5.jpg'],
            ['Restaurant Ruchi',   'restaurant', 6, 'gallery/placeholder-6.jpg'],
            ['Spa Treatment Room', 'hotel',      7, 'gallery/placeholder-7.jpg'],
            ['Rooftop View',       'hotel',      8, 'gallery/placeholder-8.jpg'],
            ['Presidential Suite', 'rooms',      9, 'gallery/placeholder-9.jpg'],
            ['Breakfast Spread',   'restaurant', 10, 'gallery/placeholder-10.jpg'],
            ['Garden Area',        'hotel',      11, 'gallery/placeholder-11.jpg'],
            ['Fitness Center',     'hotel',      12, 'gallery/placeholder-12.jpg'],
            ['Royal Entrance Gate','hotel',      13, 'gallery/gen-1.png'],
            ['Aura Courtyard',     'hotel',      14, 'gallery/gen-2.png'],
            ['Heritage Suite Bed', 'rooms',      15, 'gallery/gen-3.png'],
            ['Luxury Royal Bath',  'rooms',      16, 'gallery/gen-4.png'],
            ['Authentic Ruchi Dining','restaurant', 17, 'gallery/gen-5.png'],
            ['Traditional Spice Kitchen','restaurant', 18, 'gallery/gen-6.png'],
            ['Temple Pool Side',   'pool',       19, 'gallery/gen-7.png'],
            ['Sunset Kalyani Deck','pool',       20, 'gallery/gen-8.png'],
            ['Royal Banquet Hall', 'events',     21, 'gallery/gen-9.png'],
            ['Heritage Event Lawn','events',     22, 'gallery/gen-10.png'],
        ];

        foreach ($galleryItems as $g) {
            Gallery::create([
                'title'      => $g[0],
                'image_path' => $g[3],
                'category'   => $g[1],
                'is_active'  => true,
                'sort_order' => $g[2],
            ]);
        }

        // =============================================
        // 9. NOTIFICATIONS (demo)
        // =============================================
        Notification::create([
            'user_id'    => $admin->id,
            'title'      => 'Welcome to Karunadu Admin Panel',
            'message'    => 'Your hotel management system is set up and ready. Start by adding rooms and managing bookings.',
            'type'       => 'info',
            'is_read'    => false,
        ]);

        foreach ($customerUsers as $cu) {
            Notification::create([
                'user_id'  => $cu->id,
                'title'    => 'Welcome to Karunadu Hotel',
                'message'  => 'Welcome, '.$cu->name.'! We\'re delighted to have you. Explore our rooms and book your royal Karnataka experience.',
                'type'     => 'success',
                'is_read'  => false,
            ]);
        }

        $this->command->info('✅ Karunadu Hotel database seeded successfully!');
        $this->command->info('');
        $this->command->info('🔑 LOGIN CREDENTIALS:');
        $this->command->info('   Admin   → admin@karunadu.com   / Admin@123');
        $this->command->info('   Staff   → manager@karunadu.com / Staff@123');
        $this->command->info('   Guest   → guest@karunadu.com   / Guest@123');
    }
}
