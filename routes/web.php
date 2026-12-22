<?php

declare(strict_types=1);

use App\Enums\Related\RelatedModel;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyScheduleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SuperController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserSettingsController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleInfoController;
use App\Http\Controllers\WorkorderController;
use App\Http\Controllers\WorkorderOperationController;
use App\Http\Controllers\WorkorderOperationLabourTimeController;
use App\Http\Controllers\WorkRequestController;
use App\Http\Controllers\WorldController;
use Illuminate\Support\Facades\Route;

// Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::inertia('/', 'Home', ['name' => Auth::user()?->name ?? 'Guest']);
Route::inertia('/', 'Home')->name('home');
Route::inertia('/login', 'Auth/Login')->name('login');
Route::inertia('/client/login', 'Client/Auth/Login')->name('client.login');

Route::controller(AuthController::class)
    ->middleware('auth')
    ->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    });

Route::controller(AuthController::class)
    ->middleware('guest')
    ->group(function () {
        Route::post('/login', 'authenticate')->name('login.authenticate');
    });

Route::middleware('auth:client')
    ->group(function () {
        Route::post('/client/logout', [AuthController::class, 'clientLogout'])->name('clients.logout');
    });


Route::controller(ProfileController::class)
    ->middleware(['auth.user-or-client'])
    ->group(function () {
        Route::get('/profile/users', 'edit')->name('profile.users.edit');
        Route::put('/profile/users', 'update')->name('profile.users.update');
    });

Route::controller(UserSettingsController::class)
->middleware(['auth'])
->group(function () {
    Route::put('/users/{user}/settings', 'update')->name('users.settings.update');
});

// Route::controller(AuthController::class)
//     ->middleware('guest')
//     ->group(function () {
//         Route::get('/login', 'show')->name('login');
//         Route::post('/login', 'authenticate')->name('login.authenticate');

//         Route::get('/client/login', 'clientShow')->name('clients.login');
//         Route::post('/client/login', 'clientAuthenticate')->name('clients.login.authenticate');
//     });

Route::controller(ManagerController::class)
    ->middleware(['auth', 'role:super|administrator'])
    ->group(function () {
        Route::resource('managers', ManagerController::class)->except('show');
        Route::get('/managers/restore', 'removed')->name('managers.removed');
        Route::post('/managers/{id}/restore', 'restore')->name('managers.restore');
    });

Route::controller(UserController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::get('/users/restore', 'removed')->name('users.removed');
        Route::get('/users/chart', 'chart')->name('users.chart');
        Route::get('/users/notifications', 'notifications')->name('users.notifications');
        Route::post('/users/notifications/{id}', 'notificationRead')->name('users.notifications.read');
        Route::post('/users/{id}/restore', 'restore')->name('users.restore');

        # permissions
        Route::put('/users/{user}/permission/{name}', 'assignPermission')->name('users.permission.assign');
        Route::delete('/users/{user}/permission/{name}', 'revokePermission')->name('users.permission.revoke');

        # companies
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::post('/users/companies/{company}', 'modelStore')->name('users.companies.store');
            Route::put('/users/{user}/companies/{company}', 'modelAttach')->name('users.companies.attach');
            Route::delete('/users/{user}/companies/{company}', 'modelDetach')->name('users.companies.destroy');
        });
    });

Route::controller(ClientController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {

        # companies
        Route::group(['model' => RelatedModel::COMPANY], function () {

            Route::get('/clients/companies/{company}', 'modelIndex')->name('clients.companies.index');
            Route::post('/clients/companies/{company}', 'modelStore')->name('clients.companies.store');
            Route::get('/clients/{client}/companies/{company}', 'modelEdit')->name('clients.companies.edit');
            Route::put('/clients/{client}/companies/{company}', 'modelUpdate')->name('clients.companies.update');
            Route::delete('/clients/{client}/companies/{company}', 'modelDestroy')->name('clients.companies.destroy');
        });
    });



Route::controller(ClientController::class)
    ->middleware('auth:client')
    ->group(function () {
        Route::get('/client', 'index')->name('clients.home');
    });

Route::controller(CompanyController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # QUERY EXAMPLE
        // Route::match(['QUERY'], '/companies/query', 'query')->name('companies.query');
        Route::resource('companies', CompanyController::class)->except('show');
        Route::get('/companies/restore', 'removed')->name('companies.removed');
        Route::post('/companies/{company}/restore', 'restore')->name('companies.restore');
        Route::get('/companies/{company}/load_relations', 'loadRelations')->name('companies.relations');
        Route::get('/companies/{company}/available-technicians', 'availableTechnicians')->name('companies.available.technicians');
    });

Route::controller(CompanyScheduleController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::get('/company-schedules/companies/{company}', 'modelIndex')->name('schedules.companies.index');
        });
    });

Route::controller(VehicleController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        #companies
        Route::group(['model' => RelatedModel::COMPANY], function () {

            Route::get('/vehicles/companies/{company}', 'modelIndex')->name('vehicles.companies.index');
            Route::post('/vehicles/companies/{company}', 'modelStore')->name('vehicles.companies.store');
        });
    });

Route::controller(PartController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # suppliers
        Route::group(['model' => RelatedModel::SUPPLIER], function () {
            Route::match(['QUERY'], '/parts', 'modelSearch')->name('parts.search');
            Route::post('/parts/suppliers/{supplier}', 'modelStore')->name('parts.suppliers.store');
            Route::get('/parts/{part}/suppliers/{supplier}', 'modelEdit')->name('parts.suppliers.edit');
            Route::put('/parts/{part}/suppliers/{supplier}', 'modelUpdate')->name('parts.suppliers.update');
            Route::delete('/parts/{part}/suppliers/{supplier}', 'modelDestroy')->name('parts.suppliers.destroy');
        });
    });

Route::controller(VehicleInfoController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {

        Route::get('/vehicle/info/makes', 'makes')->name('vehicle.info.makes');
        Route::get('/vehicle/info/makes/{make}/models', 'models')->name('vehicle.info.makes.models');
        Route::get('/vehicle/info/makes/{make}/models/{model}/data', 'data')->name('vehicle.info.makes.models.data');
    });

Route::controller(SupplierController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # companies
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::post('/suppliers/companies/{company}', 'modelStore')->name('suppliers.companies.store');
            Route::get('/suppliers/{supplier}/companies/{company}', 'modelEdit')->name('suppliers.companies.edit');
            Route::put('/suppliers/{supplier}/companies/{company}', 'modelUpdate')->name('suppliers.companies.update');
            Route::delete('/suppliers/{supplier}/companies/{company}', 'modelDestroy')->name('suppliers.companies.destroy');
        });
    });

Route::controller(InvoiceController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        Route::post('/invoices/{invoice}/payment', 'modelPaymentUpdate')->name('invoices.payment.update');
        Route::post('/invoices/{invoice}/refund', 'modelRefundUpdate')->name('invoices.refund.update');
        Route::post('/invoices/{invoice}/duedate', 'modelDueDateUpdate')->name('invoices.duedate.update');
        Route::post('/invoices/{invoice}/notes', 'modelNotesUpdate')->name('invoices.notes.update');
        Route::post('/invoices/{invoice}/discount', 'modelDiscountUpdate')->name('invoices.discount.update');
        Route::post('/invoices/{invoice}/remainder', 'modelSendARemainder')->name('invoices.remainder.action');
        Route::get('/invoices/{invoice}/pdf', 'modelConvertPdf')->name('invoices.pdf.action');

        Route::group(['model' => RelatedModel::WORK_REQUEST], function () {
            Route::get('/invoices/work_requests/{work_request}', 'create')->name('invoices.work_requests.create');
            Route::post('/invoices/work_requests/{work_request}', 'store')->name('invoices.work_requets.store');
        });
    });

Route::controller(BookingController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # companies
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::get('/bookings', 'index')->name('bookings.index');

            Route::post('/bookings/companies/{company}', 'modelStore')->name('bookings.companies.store');
            Route::get('/bookings/companies/{company}/create', 'modelCreate')->name('bookings.companies.create');
            Route::get('/bookings/{booking}/companies/{company}', 'modelEdit')->name('bookings.companies.edit');
            Route::put('/bookings/{booking}', 'modelUpdate')->name('bookings.companies.update');
            Route::post('/bookings/{booking}', 'cancel')->name('bookings.cancel');

            Route::post('/bookings/{booking}/companies/{company}', 'approve')->name('bookings.companies.approve');
            // Route::delete('/bookings/{booking}/companies/{company}', 'modelDestroy')->name('bookings.companies.destroy');
        });
    });

Route::controller(BookingController::class)
    ->middleware('auth:client')
    ->group(function () {
        Route::get('/client/booking/{booking}', 'editClientData')->name('clients.bookings.edit');
        Route::put('/client/booking/{booking}', 'storeClientData')->name('clients.bookings.update');
    });

Route::controller(WorkRequestController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        // Route::get('/workrequests/available-technicians', 'availableTechnicians')->name('workrequests.available.technicians');
    });

Route::controller(WorkorderController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # assigned to the auth user
        Route::get('/workorders', 'index')->name('workorders.index');

        Route::post('/workorders/workrequests/{workrequest}', 'store')->name('workorders.store');
        Route::put('/workorders/{workorder}', 'update')->name('workorders.update');
        Route::get('/workorders/{workorder}', 'edit')->name('workorder.edit');
    });

Route::controller(WorkorderOperationController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # workorders
        Route::group(['model' => RelatedModel::WORKORDER], function () {
            Route::get('/operations/workorders/{workorder}', 'modelCreate')->name('operations.workorders.create');
            Route::post('/operations/workorders/{workorder}', 'modelStore')->name('operations.workorders.store');
            Route::get('/operations/{operation}/workorders/{workorder}', 'modelEdit')->name('operations.workorders.edit');
            Route::put('/operations/{operation}/workorders/{workorder}', 'modelUpdate')->name('operations.workorders.update');
        });

        Route::post('operations/workorders/{workorder}', 'store')->name('operations.store');
        Route::put('/operations/{operation}', 'update')->name('operations.update');
    });

Route::controller(WorkorderOperationLabourTimeController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        Route::post('/times/operations/{operation}', 'store')->name('times.operations.start');
        Route::delete('/times/operations/{operation}', 'destroy')->name('times.operations.end');
    });

Route::controller(FileController::class)
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/files/user/{user}/avatar', 'userAvatar')->name('files.users.avatar');

        Route::group(['model' => RelatedModel::WORKORDER], function () {
            Route::get('/files/workorders/{workorders}', 'modelIndex')->name('files.workorders.index');
            Route::post('/files/workorders/{workorder}/store', 'modelStore')->name('files.workorders.store');
        });

        Route::group(['model' => RelatedModel::WORKORDER_OPERATION], function () {
            Route::get('/files/operations/{operation}', 'modelIndex')->name('files.operations.index');
            Route::post('/files/operations/{operation}/store', 'modelStore')->name('files.operations.store');
        });
    });

Route::controller(FileController::class)
    ->middleware(['auth.user-or-client'])
    ->group(function () {
        Route::get('/files/avatar/', 'avatar')->name('avatar.preview');
        Route::get('/files/{file}/preview', 'preview')->name('files.preview');
    });

Route::controller(SuperController::class)
    ->middleware(['auth', 'role:super'])
    ->group(function () {
        # users
        Route::group(['model' => RelatedModel::USER], function () {
            Route::get('/super/users', 'modelIndex')->name('super.users.all');
            Route::get('/super/users/removed', 'modelRemoved')->name('super.users.removed');
            Route::get('/super/users/{user}', 'modelEdit')->name('super.users.edit');
            Route::post('/super/users/{user}/restore', 'modelRestore')->name('super.users.restore');
            // Route::put('/super/users/{user}', 'modelUpdate')->name('super.users.update'); momentarily on hold
            Route::delete('/super/users/{user}', 'modelDestroy')->name('super.users.destroy');
        });

        # companies
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::get('/super/companies', 'modelIndex')->name('super.companies.all');
            Route::get('/super/companies/removed', 'modelRemoved')->name('super.companies.removed');
            Route::get('/super/companies/{company}', 'modelEdit')->name('super.companies.edit');
            Route::post('/super/companies/{company}/restore', 'modelRestore')->name('super.companies.restore');
            // Route::put('/super/companies/{company}', 'modelUpdate')->name('super.companies.update'); momentarily on hold
            Route::delete('/super/companies/{company}', 'modelDestroy')->name('super.companies.destroy');
        });

        # suppliers
        Route::group(['model' => RelatedModel::SUPPLIER], function () {
            Route::get('/super/suppliers', 'modelIndex')->name('super.suppliers.all');
            Route::get('/super/suppliers/removed', 'modelRemoved')->name('super.suppliers.removed');
            Route::get('/super/suppliers/{supplier}', 'modelEdit')->name('super.suppliers.edit');
            Route::post('/super/suppliers/{supplier}/restore', 'modelRestore')->name('super.suppliers.restore');
            // Route::put('/super/suppliers/{supplier}', 'modelUpdate')->name('super.suppliers.update'); momentarily on hold
            Route::delete('/super/suppliers/{supplier}', 'modelDestroy')->name('super.suppliers.destroy');
        });
    });

Route::controller(WorldController::class)
    // ->middleware(['auth'])
    ->group(function () {
        Route::get('/country/{country}', 'country')->name('world.country');
    });


Route::controller(ContactController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # user
        Route::group(['model' => RelatedModel::USER], function () {
            Route::get('/contact/{contact}/user/{user}', 'modelEdit')->name('contact.user.edit');
            Route::post('/contact/user/{user}', 'modelStore')->name('contact.user.store');
            Route::put('/contact/{contact}/user/{user}', 'modelUpdate')->name('contact.user.update');
            Route::delete('/contact/{contact}/user/{user}', 'modelDestroy')->name('contact.user.destroy');
        });

        # company
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::get('/contact/{contact}/company/{company}', 'modelEdit')->name('contact.company.edit');
            Route::post('/contact/company/{company}', 'modelStore')->name('contact.company.store');
            Route::put('/contact/{contact}/company/{company}', 'modelUpdate')->name('contact.company.update');
            Route::delete('/contact/{contact}/company/{company}', 'modelDestroy')->name('contact.company.destroy');
        });

        # supplier
        Route::group(['model' => RelatedModel::SUPPLIER], function () {
            Route::get('/contact/{contact}/supplier/{supplier}', 'modelEdit')->name('contact.supplier.edit');
            Route::post('/contact/supplier/{supplier}', 'modelStore')->name('contact.supplier.store');
            Route::put('/contact/{contact}/supplier/{supplier}', 'modelUpdate')->name('contact.supplier.update');
            Route::delete('/contact/{contact}/supplier/{supplier}', 'modelDestroy')->name('contact.supplier.destroy');
        });

        # client
        Route::group(['model' => RelatedModel::CLIENT], function () {
            Route::get('/contact/{contact}/client/{client}', 'modelEdit')->name('contact.client.edit');
            Route::post('/contact/client/{client}', 'modelStore')->name('contact.client.store');
            Route::put('/contact/{contact}/client/{client}', 'modelUpdate')->name('contact.client.update');
            Route::delete('/contact/{contact}/client/{client}', 'modelDestroy')->name('contact.client.destroy');
        });
    });

Route::controller(AddressController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        # user
        Route::group(['model' => RelatedModel::USER], function () {
            Route::get('/address/{address}/user/{user}', 'modelEdit')->name('address.user.edit');
            Route::post('/address/user/{user}', 'modelStore')->name('address.user.store');
            Route::put('/address/{address}/user/{user}', 'modelUpdate')->name('address.user.update');
            Route::delete('/address/{address}/user/{user}', 'modelDestroy')->name('address.user.destroy');
        });

        # company
        Route::group(['model' => RelatedModel::COMPANY], function () {
            Route::get('/address/{address}/company/{company}', 'modelEdit')->name('address.company.edit');
            Route::post('/address/company/{company}', 'modelStore')->name('address.company.store');
            Route::put('/address/{address}/company/{company}', 'modelUpdate')->name('address.company.update');
            Route::delete('/address/{address}/company/{company}', 'modelDestroy')->name('address.company.destroy');
        });

        # supplier
        Route::group(['model' => RelatedModel::SUPPLIER], function () {
            Route::get('/address/{address}/supplier/{supplier}', 'modelEdit')->name('address.supplier.edit');
            Route::post('/address/supplier/{supplier}', 'modelStore')->name('address.supplier.store');
            Route::put('/address/{address}/supplier/{supplier}', 'modelUpdate')->name('address.supplier.update');
            Route::delete('/address/{address}/supplier/{supplier}', 'modelDestroy')->name('address.supplier.destroy');
        });

        # client
        Route::group(['model' => RelatedModel::CLIENT], function () {
            Route::get('/address/{address}/client/{client}', 'modelEdit')->name('address.client.edit');
            Route::post('/address/client/{client}', 'modelStore')->name('address.client.store');
            Route::put('/address/{address}/client/{client}', 'modelUpdate')->name('address.client.update');
            Route::delete('/address/{address}/client/{client}', 'modelDestroy')->name('address.client.destroy');
        });
    });


Route::controller(SearchController::class)
    ->middleware(['auth', 'role:super|administrator|manager|user'])
    ->group(function () {
        Route::match(['QUERY'], '/companies/{company}/clients', 'companyClient')->name('companies.clients.search');
        Route::match(['QUERY'], '/companies/{company}/vehicles', 'companyVehicle')->name('companies.vehicles.search');

        Route::match(['QUERY'], '/vehicle/info/makes/search', 'vehicleInfo')->name('vehicle.info.makes.search');

        Route::match(['QUERY'], '/search/countries', 'countries')->name('search.countries');
				Route::match(['QUERY'], '/search/countries/{country}/states', 'states')->name('search.countries.states');
				Route::match(['QUERY'], '/search/states/{state}/cities', 'cities')->name('search.states.cities');
    });
