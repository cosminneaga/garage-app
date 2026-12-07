<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\Columns\ActionColumn;
use App\Enums\Columns\AddressColumns;
use App\Enums\Columns\BookingColumns;
use App\Enums\Columns\ClientColumns;
use App\Enums\Columns\CompanyColumns;
use App\Enums\Columns\ContactColumns;
use App\Enums\Columns\InvoiceColumns;
use App\Enums\Columns\PermissionColumns;
use App\Enums\Columns\SupplierColumns;
use App\Enums\Columns\TransactionColumns;
use App\Enums\Columns\UserColumns;
use App\Enums\Columns\VehicleColumns;
use App\Enums\Columns\WorkorderColumns;
use App\Enums\Columns\WorkorderOperationColumns;
use App\Enums\Columns\WorkorderOperationTimeColumns;
use App\Enums\InvoiceElegantly\InvoiceElegantlyState;
use App\Enums\JobName;
use App\Enums\PaymentMethod;
use App\Enums\Priority;
use App\Enums\Related\RelatedModel;
use App\Enums\Status\InvoiceStatus;
use App\Enums\Status\VehicleStatus;
use App\Enums\Status\WorkRequestStatus;
use App\Enums\Tabs\ClientTabs;
use App\Enums\Tabs\CompanyTabs;
use App\Enums\Tabs\NotificationTabs;
use App\Enums\Tabs\SupplierTabs;
use App\Enums\Tabs\UserProfileTabs;
use App\Enums\Tabs\UserTabs;
use App\Enums\Type\FileFormatType;
use App\Enums\Type\FileType;
use App\Enums\Type\FuelType;
use App\Enums\Type\ServiceType;
use App\Enums\Type\SupplierType;
use App\Enums\Type\TransactionType;
use App\Enums\Type\WorkorderOperationType;
use App\Enums\UserPermission;
use App\Enums\UserRole;
use App\Helpers\BladeFormHelper;
use App\Helpers\BladeModalHelper;
use App\Helpers\Permission;
use App\Helpers\ResourceStringHelper;
use App\Models\WorkorderOperation;
use Elegantly\Invoices\Enums\InvoiceType;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $loader = AliasLoader::getInstance();

        # columns
        $loader->alias('AddressColumns', AddressColumns::class);
        $loader->alias('ActionColumn', ActionColumn::class);
        $loader->alias('BookingColumns', BookingColumns::class);
        $loader->alias('ClientColumns', ClientColumns::class);
        $loader->alias('CompanyColumns', CompanyColumns::class);
        $loader->alias('ContactColumns', ContactColumns::class);
        $loader->alias('InvoiceColumns', InvoiceColumns::class);
        $loader->alias('SupplierColumns', SupplierColumns::class);
        $loader->alias('PermissionColumns', PermissionColumns::class);
        $loader->alias('TransactionColumns', TransactionColumns::class);
        $loader->alias('UserColumns', UserColumns::class);
        $loader->alias('VehicleColumns', VehicleColumns::class);
        $loader->alias('WorkorderColumns', WorkorderColumns::class);
        $loader->alias('WorkorderOperationColumns', WorkorderOperationColumns::class);
        $loader->alias('WorkorderOperationTimeColumns', WorkorderOperationTimeColumns::class);

        # tabs
        $loader->alias('CompanyTabs', CompanyTabs::class);
        $loader->alias('ClientTabs', ClientTabs::class);
        $loader->alias('NotificationTabs', NotificationTabs::class);
        $loader->alias('SupplierTabs', SupplierTabs::class);
        $loader->alias('UserProfileTabs', UserProfileTabs::class);
        $loader->alias('UserTabs', UserTabs::class);

        # permission & role
        $loader->alias('Permission', Permission::class);
        $loader->alias('UserPermission', UserPermission::class);
        $loader->alias('UserRole', UserRole::class);

        # status
        $loader->alias('WorkRequestStatus', WorkRequestStatus::class);
        $loader->alias('VehicleStatus', VehicleStatus::class);
        $loader->alias('InvoiceStatus', InvoiceStatus::class);

        # type
        $loader->alias('FileType', FileType::class);
        $loader->alias('FileFormatType', FileFormatType::class);
        $loader->alias('FuelType', FuelType::class);
        $loader->alias('InvoiceType', InvoiceType::class);
        $loader->alias('InvoiceState', InvoiceElegantlyState::class);
        $loader->alias('ServiceType', ServiceType::class);
        $loader->alias('SupplierType', SupplierType::class);
        $loader->alias('TransactionType', TransactionType::class);
        $loader->alias('WorkorderOperationType', WorkorderOperationType::class);

        # general selectors
        $loader->alias('Priority', Priority::class);
        $loader->alias('JobName', JobName::class);
        $loader->alias('PaymentMethod', PaymentMethod::class);

        # resources
        // $loader->alias('CarMake', CarMake::class);
        // $loader->alias('CarModel', CarModel::class);
        // $loader->alias('CarData', CarData::class);

        # relation
        $loader->alias('RelatedModel', RelatedModel::class);

        # libs & helpers
        $loader->alias('BladeFormHelper', BladeFormHelper::class);
        $loader->alias('BladeModalHelper', BladeModalHelper::class);
        $loader->alias('ResourceStringHelper', ResourceStringHelper::class);
        $loader->alias('Carbon', Carbon::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Blade::anonymousComponentPath(
            resource_path('views/layout'),
            'layout',
        );
        Blade::anonymousComponentPath(
            resource_path('views/navigation'),
            'navigation',
        );

        Blade::directive('datetime', fn (string $expression) => "<?php echo ($expression)->format('d/m/Y H:i'); ?>");
        Blade::directive('enctype', fn () => config('app.env') === 'testing' ? 'application/x-www-form-urlencoded' : 'multipart/form-data');

        Blade::if('testing', fn () => config('app.env') === 'testing');
        Blade::if('notTesting', fn () => config('app.env') !== 'testing');

        Blade::if('isCurrentUser', fn ($id) => Auth::user()->id === $id);
        Blade::if('isNotCurrentUser', fn ($id) => Auth::check() && Auth::user()->id !== $id);

        Blade::if('super', fn () => Auth::check() && Auth::user()->hasRole(UserRole::SUPER));
        Blade::if('administrator', fn () => Auth::check() && Auth::user()->hasRole(UserRole::ADMINISTRATOR));
        Blade::if('manager', fn () => Auth::check() && Auth::user()->hasRole(UserRole::MANAGER));
        Blade::if('management', fn () => Auth::check() && Auth::user()->hasAnyRole([UserRole::SUPER, UserRole::ADMINISTRATOR, UserRole::MANAGER]));
        Blade::if('user', fn () => Auth::check() && Auth::user()->hasRole(UserRole::USER));
        Blade::if('permitted', fn (UserPermission $permission, string $action) => Auth::check() && Auth::user()->can(UserPermission::name($permission, $action)));

        # model methods
        # Operation
        Blade::if('operationactive', fn (WorkorderOperation $operation) => $operation->hasActiveTime());
        Blade::if('operationinactive', fn (WorkorderOperation $operation) => !$operation->hasActiveTime());
    }
}
