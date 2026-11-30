<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\UserRole;
use App\Enums\WeekDays;
use App\Helpers\FileStorageHelper;
use App\Models\Address;
use App\Models\Client;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Part;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Vehicle\VehicleMake;
use App\Models\World\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LocalEnv extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. seed role-permissions
        $this->call(PermissionsSeeder::class);

        // 2. check if world database has been seeded
        if (Country::query()->exists()) {
            dump('World database has been seeded. Continuing.');
        } else {
            dump('World database has not been seeded. Please seed using command: composer migrate:world');
            return;
        }

        // 2. check if vehicles database has been seeded
        if (VehicleMake::query()->exists()) {
            dump('Vehicle database has been seeded. Continuing.');
        } else {
            dump('Vehicle database has not been seeded. Please seed using command: composer migrate:vehicle');
            return;
        }

        // $address = Address::create([
        //     'number' => 296,
        //     'name' => 'Flowers Street',
        //     'postcode' => 'B6574JN',
        //     'building' => '1st Building',
        //     'floor' => 3,
        //     'unit' => '4B',
        //     'country_id' => 1,
        //     'state_id' => 1,
        //     'city_id' => 1,
        // ]);

        // dump($address->country->toArray(), $address->state->toArray(), $address->city->toArray());
        // dump($address->country->record->toArray());
        // dump($address->country->timezone->toArray());
        // return;

        Storage::disk('local')->deleteDirectory('users');

        // 3. seed super admin & rest of test users
        $users = User::factory()->createMany([
            [
                'name' => 'Super Admin',
                'email' => 'super@garage.com',
                'password' => 'password',
                'active' => true,
                'image_path' => FileStorageHelper::localReplace('database/assets/PeopleImages/ayoni.jpg', 'users'),
            ],
            [
                'name' => 'Administrator User',
                'email' => 'administrator@garage.com',
                'password' => 'password',
                'active' => true,
                'image_path' => FileStorageHelper::localReplace('database/assets/PeopleImages/george.jpg', 'users'),
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@garage.com',
                'password' => 'password',
                'active' => true,
                'image_path' => FileStorageHelper::localReplace('database/assets/PeopleImages/paula.jpg', 'users'),
            ],
            [
                'name' => 'User',
                'email' => 'user@garage.com',
                'password' => 'password',
                'image_path' => FileStorageHelper::localReplace('database/assets/PeopleImages/joseph.jpg', 'users'),
            ],
        ]);

        // 4. assign roles & create team
        $users[0]->assignRole(UserRole::SUPER);
        $users[1]->assignRole(UserRole::ADMINISTRATOR);
        $users[2]->assignRole(UserRole::MANAGER);
        $users[3]->assignRole(UserRole::USER);
        $users[1]->memberAttach($users[2]);
        $users[2]->memberAttach($users[3]);

        // 5. creating & attaching addresses & contacts
        $users[0]->address()->associate(Address::factory()->create())->save();
        $users[0]->contact()->associate(Contact::factory()->create())->save();
        $users[1]->address()->associate(Address::factory()->create())->save();
        $users[1]->contact()->associate(Contact::factory()->create())->save();
        $users[2]->address()->associate(Address::factory()->create())->save();
        $users[2]->contact()->associate(Contact::factory()->create())->save();
        $users[3]->address()->associate(Address::factory()->create())->save();
        $users[3]->contact()->associate(Contact::factory()->create())->save();

        // 6. creating & attach company to users
        $company = Company::factory()->create([
            'name' => 'Koepp PLC',
            'labour_rate_hourly' => 40.00,
            'tax_value' => 20.00,
            'invoice_prefix' => 'KOEPP',
        ]);
        $company->paymentMethods()->create([
            'type' => PaymentMethod::BANK_TRANSFER,
            'description' => 'Use the invoice number as the payment reference.',
            'data' => [
                'IBAN' => 'GB12ACME12345678123456',
                'SWIFT/BIC' => 'ACMEGB2L',
            ],
        ]);
        $company->address()->associate(Address::factory()->create())->save();
        $company->contact()->associate(Contact::factory()->create())->save();
        $company->users()->attach([$users[1], $users[2], $users[3]]);

        // 7. create first company default schedule
        $company->schedules()->createMany([
            [
                'name' => WeekDays::MONDAY,
                'start' => '08:00',
                'end' => '17:00',
            ],
            [
                'name' => WeekDays::TUESDAY,
                'start' => '08:00',
                'end' => '17:00',
            ],
            [
                'name' => WeekDays::WEDNESDAY,
                'start' => '08:00',
                'end' => '17:00',
            ],
            [
                'name' => WeekDays::THURSDAY,
                'start' => '08:00',
                'end' => '17:00',
            ],
            [
                'name' => WeekDays::FRIDAY,
                'start' => '08:00',
                'end' => '17:00',
            ],
            [
                'name' => WeekDays::SATURDAY,
                'start' => '10:00',
                'end' => '14:00',
            ],
            [
                'name' => WeekDays::SUNDAY,
                'start' => null,
                'end' => null,
            ],
        ]);

        // 8. create & set default_company for created users
        $users[1]->settings()->create([
            'default_company' => $company->id,
        ]);
        $users[2]->settings()->create([
            'default_company' => $company->id,
        ]);
        $users[3]->settings()->create([
            'default_company' => $company->id,
        ]);

        // 9. create supplier & attach to company
        $supplier = Supplier::factory()->create();
        $supplier->address()->associate(Address::factory()->create())->save();
        $supplier->contact()->associate(Contact::factory()->create())->save();
        $company->suppliers()->attach($supplier);


        // 7. create client with address & contact & attach to company
        $client = Client::factory()->create();
        $client->address()->associate(Address::factory()->create())->save();
        $client->contact()->associate(Contact::factory()->create())->save();
        $company->clients()->attach($client);

        // 8. create vehicle & attach to company
        $vehicle = Vehicle::factory()->create([
            'make_id' => 1,
            'model_id' => 1,
            'data_id' => 1,
        ]);
        $company->vehicles()->attach($vehicle);

        // 9. create parts & attach to suupplier
        Part::factory(10)->create(['supplier_id' => $supplier->id, 'brand' => 1]);
    }
}
