<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Menu;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Merchant 1 (Akun Demo Utama Merchant)
        $userMerchant1 = User::create([
            'name' => 'Raka Pratama',
            'email' => 'merchant@rasakantor.test',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'phone' => '0812-2345-6701',
        ]);

        $merchant1 = Merchant::create([
            'user_id' => $userMerchant1->id,
            'company_name' => 'Dapur Nusantara Mandiri',
            'slug' => 'dapur-nusantara-mandiri',
            'city' => 'Bandung',
            'address' => 'Jl. Cikutra Baru No. 45, Kec. Cibeunying Kaler, Kota Bandung',
            'contact_phone' => '0812-2345-6701',
            'contact_email' => 'order@dapurnusantara.id',
            'specialty' => 'Tradisional Nusantara',
            'description' => 'Spesialis katering makan siang karyawan dan rapat kantor dengan cita rasa masakan Nusantara higienis, tepat waktu, dan kemasan ramah lingkungan.',
            'min_order_portions' => 10,
            'is_active' => true,
        ]);

        $menu1 = Menu::create([
            'merchant_id' => $merchant1->id,
            'name' => 'Nasi Box Ayam Bakar Taliwang',
            'food_type' => 'Nasi Box',
            'description' => 'Nasi putih pulen, ayam bakar bumbu taliwang gurih pedas, tempe mendoan, lalapan segar, dan sambal terasi kemasan higienis.',
            'price' => 32000,
            'min_portion' => 10,
            'photo_path' => 'images/menu-ayam-bakar.jpg',
            'is_available' => true,
        ]);

        $menu2 = Menu::create([
            'merchant_id' => $merchant1->id,
            'name' => 'Paket Prasmanan Rendang & Nasi Liwet',
            'food_type' => 'Prasmanan',
            'description' => 'Paket prasmanan lengkap untuk acara kantor: nasi liwet teri medan, rendang sapi empuk, tumis buncis ebi, kerupuk, dan buah potong.',
            'price' => 48000,
            'min_portion' => 25,
            'photo_path' => 'images/menu-prasmanan.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'merchant_id' => $merchant1->id,
            'name' => 'Paket Nasi Liwet Sunda Komplit',
            'food_type' => 'Tradisional Nusantara',
            'description' => 'Nasi liwet daun salam, ayam goreng serundeng, tahu bacem, ikan asin jambal, sayur asem segar, dan sambal dadak.',
            'price' => 36000,
            'min_portion' => 15,
            'photo_path' => 'images/menu-ayam-bakar.jpg',
            'is_available' => true,
        ]);

        // Merchant 2
        $userMerchant2 = User::create([
            'name' => 'Nadia Kusuma',
            'email' => 'bento@rasakantor.test',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'phone' => '0813-8890-1122',
        ]);

        $merchant2 = Merchant::create([
            'user_id' => $userMerchant2->id,
            'company_name' => 'Bento Karya Eksekutif',
            'slug' => 'bento-karya-eksekutif',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. HR Rasuna Said Kav. 12, Setiabudi, Jakarta Selatan',
            'contact_phone' => '0813-8890-1122',
            'contact_email' => 'halo@bentokarya.id',
            'specialty' => 'Bento Kantor',
            'description' => 'Katering bento modern untuk makan siang tim dan tamu eksekutif dengan kontrol porsi terukur dan pengiriman berpendingin.',
            'min_order_portions' => 10,
            'is_active' => true,
        ]);

        $menu4 = Menu::create([
            'merchant_id' => $merchant2->id,
            'name' => 'Executive Bento Chicken Teriyaki',
            'food_type' => 'Bento Kantor',
            'description' => 'Nasi Jepang wijen, chicken teriyaki panggang saus madu, tamago lembut, salad kol saus wijen, dan edamame.',
            'price' => 42000,
            'min_portion' => 10,
            'photo_path' => 'images/menu-bento.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'merchant_id' => $merchant2->id,
            'name' => 'Executive Bento Beef Yakiniku',
            'food_type' => 'Bento Kantor',
            'description' => 'Irisan daging sapi US shortplate saus yakiniku, nasi pulen hangat, shrimp roll, dan tumis buncis bawang putih.',
            'price' => 52000,
            'min_portion' => 10,
            'photo_path' => 'images/menu-bento.jpg',
            'is_available' => true,
        ]);

        // Merchant 3 (Area Serang - Banten)
        $userMerchant3 = User::create([
            'name' => 'Dimas Wijaya',
            'email' => 'sehat@rasakantor.test',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'phone' => '0819-7744-5500',
        ]);

        $merchant3 = Merchant::create([
            'user_id' => $userMerchant3->id,
            'company_name' => 'Sehat Harmoni Catering',
            'slug' => 'sehat-harmoni-catering',
            'city' => 'Serang',
            'address' => 'Jl. Jenderal Sudirman No. 88, Sumurpecung, Kota Serang, Banten',
            'contact_phone' => '0819-7744-5500',
            'contact_email' => 'care@sehatharmoni.id',
            'specialty' => 'Makanan Sehat',
            'description' => 'Katering makan siang sehat rendah minyak dengan perhitungan kalori seimbang untuk produktivitas karyawan kantor di area Serang dan Tangerang.',
            'min_order_portions' => 10,
            'is_active' => true,
        ]);

        Menu::create([
            'merchant_id' => $merchant3->id,
            'name' => 'Office Power Bowl Herb Chicken',
            'food_type' => 'Makanan Sehat',
            'description' => 'Dada ayam panggang rempah, nasi merah organik, ubi panggang madu, brokoli kukus, edamame, dan roasted sesame dressing.',
            'price' => 39000,
            'min_portion' => 10,
            'photo_path' => 'images/menu-sehat.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'merchant_id' => $merchant3->id,
            'name' => 'Paket Rapat Sehat & Salad Buah',
            'food_type' => 'Snack & Coffee Break',
            'description' => 'Sandwich gandum smoked beef, salad buah segar saus yogurt, dan air mineral kemasan untuk sesi rapat pagi/siang.',
            'price' => 28000,
            'min_portion' => 15,
            'photo_path' => 'images/menu-sehat.jpg',
            'is_available' => true,
        ]);

        // Customer 1 (Akun Demo Utama Kantor)
        $userCustomer1 = User::create([
            'name' => 'Shafira Azzahra',
            'email' => 'kantor@rasakantor.test',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '022-7201122',
        ]);

        $customer1 = Customer::create([
            'user_id' => $userCustomer1->id,
            'office_name' => 'PT Transindo Data Perkasa',
            'pic_name' => 'Shafira Azzahra',
            'city' => 'Bandung',
            'address' => 'Jl. Cikutra Baru Raya No. 28, Kota Bandung, Jawa Barat',
            'contact_phone' => '022-7201122',
            'employee_count' => 85,
        ]);

        // Customer 2 (Area Serang)
        $userCustomer2 = User::create([
            'name' => 'Ferdiansyah',
            'email' => 'banten@rasakantor.test',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '0852-1122-3344',
        ]);

        $customer2 = Customer::create([
            'user_id' => $userCustomer2->id,
            'office_name' => 'PT Banten Digital Sejahtera',
            'pic_name' => 'Ferdiansyah',
            'city' => 'Serang',
            'address' => 'Jl. Veteran No. 14, Kota Serang, Provinsi Banten',
            'contact_phone' => '0852-1122-3344',
            'employee_count' => 45,
        ]);

        // Sample Order 1 + Invoice (Unpaid / Confirmed)
        $order1Subtotal = 30 * $menu1->price;
        $order1 = Order::create([
            'order_code' => 'ORD-20261214-0001',
            'customer_id' => $customer1->id,
            'merchant_id' => $merchant1->id,
            'delivery_date' => now()->addDays(2)->toDateString(),
            'delivery_time' => '11:30 WIB',
            'delivery_address' => $customer1->address,
            'notes' => 'Mohon pisahkan sambal untuk 5 porsi, kirim ke resepsionis lantai 1.',
            'total_portions' => 30,
            'total_amount' => $order1Subtotal,
            'status' => 'confirmed',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'menu_id' => $menu1->id,
            'menu_name' => $menu1->name,
            'unit_price' => $menu1->price,
            'quantity' => 30,
            'subtotal' => $order1Subtotal,
        ]);

        Invoice::create([
            'invoice_number' => 'INV-20261214-0001',
            'order_id' => $order1->id,
            'issued_at' => now(),
            'due_date' => now()->addDays(2)->toDateString(),
            'subtotal' => $order1Subtotal,
            'service_fee' => 0,
            'total_amount' => $order1Subtotal,
            'payment_status' => 'unpaid',
        ]);

        // Sample Order 2 + Invoice (Paid / Completed)
        $order2Subtotal = 25 * $menu4->price;
        $order2 = Order::create([
            'order_code' => 'ORD-20261210-0002',
            'customer_id' => $customer2->id,
            'merchant_id' => $merchant2->id,
            'delivery_date' => now()->subDays(2)->toDateString(),
            'delivery_time' => '12:00 WIB',
            'delivery_address' => $customer2->address,
            'notes' => 'Makan siang rapat bulanan divisi IT.',
            'total_portions' => 25,
            'total_amount' => $order2Subtotal,
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'menu_id' => $menu4->id,
            'menu_name' => $menu4->name,
            'unit_price' => $menu4->price,
            'quantity' => 25,
            'subtotal' => $order2Subtotal,
        ]);

        Invoice::create([
            'invoice_number' => 'INV-20261210-0002',
            'order_id' => $order2->id,
            'issued_at' => now()->subDays(4),
            'due_date' => now()->subDays(2)->toDateString(),
            'subtotal' => $order2Subtotal,
            'service_fee' => 0,
            'total_amount' => $order2Subtotal,
            'payment_status' => 'paid',
            'paid_at' => now()->subDays(2),
        ]);
    }
}
