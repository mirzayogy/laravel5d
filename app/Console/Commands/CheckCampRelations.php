<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Console\Command;

class CheckCampRelations extends Command
{
    protected $signature = 'camp:check';

    protected $description = 'Menampilkan contoh hasil relasi Eloquent PenyewaanCamp';

    public function handle(): int
    {
        $customer = User::where('email', 'siti@camp.test')->first();
        $rental = Rental::where('rental_code', 'RNT-0001')->first();
        $tent = Equipment::where('name', 'Tenda Dome 2 Orang')->first();
        $package = Package::where('name', 'Paket Hemat 2 Orang')->first();

        if (! $customer || ! $rental || ! $tent || ! $package) {
            $this->error('Data contoh belum ada. Jalankan: php artisan db:seed --class=CampSeeder');

            return self::FAILURE;
        }

        $this->info('1. One-to-One      : User -> Profile');
        $this->line('   ' . $customer->name . ' | HP ' . $customer->profile?->phone);

        $this->info('2. One-to-One      : Rental -> RentalReturn');
        $this->line('   ' . $rental->rental_code . ' | denda Rp ' . number_format((float) $rental->rentalReturn?->late_fee, 0, ',', '.'));

        $this->info('3. One-to-Many     : Category -> Equipment');
        $category = Category::where('slug', 'tenda')->first();
        $this->line('   ' . $category->name . ' | ' . $category->equipment->pluck('name')->implode(', '));

        $this->info('4. One-to-Many     : Rental -> Payment');
        $this->line('   ' . $rental->rental_code . ' | ' . $rental->payments->count() . ' pembayaran');

        $this->info('5. Many-to-Many    : Package <-> Equipment (pivot quantity)');
        foreach ($package->equipment as $item) {
            $this->line('   ' . $item->name . ' x' . $item->pivot->quantity);
        }

        $this->info('6. Many-to-Many + pivot : Rental <-> Equipment');
        foreach ($rental->equipment as $item) {
            $this->line('   ' . $item->name . ' x' . $item->pivot->quantity . ' | subtotal Rp ' . number_format((float) $item->pivot->subtotal, 0, ',', '.'));
        }

        $this->info('7. Many-to-Many + pivot : User <-> Equipment (reviews)');
        foreach ($customer->reviewedEquipment as $item) {
            $this->line('   ' . $item->name . ' | rating ' . $item->pivot->rating);
        }

        $this->info('8. Has-Many-Through : User -> Rental -> Payment');
        $this->line('   ' . $customer->name . ' | ' . $customer->payments->count() . ' pembayaran lewat rental');

        return self::SUCCESS;
    }
}
