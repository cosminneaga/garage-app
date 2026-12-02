<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $number
 * @property string $name
 * @property string $postcode
 * @property string|null $building
 * @property string|null $floor
 * @property string|null $unit
 * @property \App\Dto\Coordinates|null $coordinates
 * @property int|null $country_id
 * @property int|null $state_id
 * @property int|null $city_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\World\City|null $city
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\World\Country|null $country
 * @property-read \App\Models\World\State|null $state
 * @property-read \App\Models\Supplier|null $supplier
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\AddressFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereBuilding($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereCityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereCoordinates($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereFloor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address wherePostcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereStateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address withCoordinates()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Address withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperAddress {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $number
 * @property \App\Enums\Status\BookingStatus $status
 * @property \App\Enums\Type\ServiceType $service_type
 * @property \App\Enums\Priority $priority
 * @property string|null $current_status_info
 * @property string|null $complaint
 * @property string|null $notes
 * @property float|null $estimated_cost
 * @property int|null $estimated_duration_hours
 * @property $confirmed_at
 * @property $reminder_sent_at
 * @property $checked_in_at
 * @property $cancelled_at
 * @property $completed_at
 * @property $in_review_at
 * @property $in_progress_at
 * @property string|null $client_notes
 * @property int $company_id
 * @property int $client_id
 * @property int $vehicle_id
 * @property int $advisor_id
 * @property int|null $invoice_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\User|null $advisor
 * @property-read \App\Models\Client|null $client
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\File> $clientFiles
 * @property-read int|null $client_files_count
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkorderOperation> $operations
 * @property-read int|null $operations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BookingStatusHistory> $statuses
 * @property-read int|null $statuses_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkRequest> $workRequests
 * @property-read int|null $work_requests_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Workorder> $workorders
 * @property-read int|null $workorders_count
 * @method static \Database\Factories\BookingFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereAdvisorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCheckedInAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereClientNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereComplaint($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCurrentStatusInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereEstimatedCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereEstimatedDurationHours($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereInProgressAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereInReviewAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereReminderSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereServiceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereVehicleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBooking {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\Status\BookingStatus $status
 * @property string|null $description
 * @property int $booking_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Booking|null $booking
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingStatusHistory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBookingStatusHistory {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $image_path
 * @property string|null $password
 * @property string|null $remember_token
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $address_id
 * @property int|null $contact_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Address|null $address
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company> $companies
 * @property-read int|null $companies_count
 * @property-read \App\Models\Contact|null $contact
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkRequest> $workRequests
 * @property-read int|null $work_requests_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Workorder> $workorders
 * @property-read int|null $workorders_count
 * @method static \Database\Factories\ClientFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereContactId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Client withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperClient {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $registration_number
 * @property string $tax_id
 * @property float $tax_value
 * @property numeric $labour_rate_hourly
 * @property string $invoice_prefix
 * @property string|null $image_path
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $address_id
 * @property int|null $contact_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Address|null $address
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $availableTechnicians
 * @property-read int|null $available_technicians_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Client> $clients
 * @property-read int|null $clients_count
 * @property-read \App\Models\Contact|null $contact
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Invoice> $invoices
 * @property-read int|null $invoices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $managers
 * @property-read int|null $managers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CompanyPaymentMethod> $paymentMethods
 * @property-read int|null $payment_methods_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CompanySchedule> $schedules
 * @property-read int|null $schedules_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Supplier> $suppliers
 * @property-read int|null $suppliers_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Vehicle> $vehicles
 * @property-read int|null $vehicles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkRequest> $workRequests
 * @property-read int|null $work_requests_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Workorder> $workorders
 * @property-read int|null $workorders_count
 * @method static \Database\Factories\CompanyFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereContactId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereInvoicePrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereLabourRateHourly($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereRegistrationNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereTaxId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereTaxValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCompany {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\PaymentMethod $type
 * @property string $description
 * @property \Illuminate\Database\Eloquent\Casts\ArrayObject<array-key, mixed>|null $data
 * @property string|null $url
 * @property string|null $token
 * @property int $company_id
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanyPaymentMethod whereUrl($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCompanyPaymentMethod {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\WeekDays $name
 * @property string|null $start
 * @property string|null $end
 * @property int $company_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySchedule whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCompanySchedule {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $mobile
 * @property string|null $landline
 * @property string|null $email
 * @property string|null $url
 * @property string|null $info
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\User|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\Supplier|null $supplier
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\ContactFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereLandline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Contact withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperContact {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\Type\FileType $type
 * @property string|null $description
 * @property string $name
 * @property string $mime
 * @property string $path
 * @property int|null $created_by
 * @property string|null $created_by_type
 * @property int|null $updated_by
 * @property string|null $updated_by_type
 * @property int|null $deleted_by
 * @property string|null $deleted_by_type
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\FileFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereCreatedByType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereDeletedByType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereMime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File whereUpdatedByType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|File withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperFile {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $number
 * @property \App\Enums\Status\InvoiceStatus $status
 * @property numeric $subtotal
 * @property numeric $discount
 * @property numeric $tax_amount
 * @property numeric $total
 * @property int $worked_minutes
 * @property numeric $amount_due
 * @property numeric $amount_paid
 * @property $due_date
 * @property $paid_at
 * @property $issued_at
 * @property string|null $cancelled_at
 * @property string|null $notes
 * @property int $company_id
 * @property int|null $booking_id
 * @property int|null $workorder_id
 * @property int $vehicle_id
 * @property int $client_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InvoiceItem> $items
 * @property-read int|null $items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InvoiceStatusHistory> $statuses
 * @property-read int|null $statuses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InvoiceTransaction> $transactions
 * @property-read int|null $transactions_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @method static \Database\Factories\InvoiceFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereAmountDue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereIssuedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereTaxAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereVehicleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereWorkedMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereWorkorderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoice {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\JobName $job_name
 * @property string $workorder_number
 * @property int|null $odometer_on_start
 * @property int|null $odometer_on_finish
 * @property int $worked_minutes
 * @property numeric $labour_rate
 * @property numeric $total_cost
 * @property int $invoice_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \App\Models\Invoice|null $invoice
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InvoiceLineItem> $lineItems
 * @property-read int|null $line_items_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\InvoiceItemFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereJobName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereLabourRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereOdometerOnFinish($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereOdometerOnStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereTotalCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereWorkedMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem whereWorkorderNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItem withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoiceItem {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\Type\WorkorderOperationType $type
 * @property int $worked_minutes
 * @property int|null $part_id
 * @property numeric $total_cost
 * @property int $invoice_item_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \App\Models\InvoiceItem|null $item
 * @property-read \App\Models\Part|null $part
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereInvoiceItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem wherePartId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereTotalCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem whereWorkedMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceLineItem withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoiceLineItem {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\Status\InvoiceStatus $status
 * @property string|null $description
 * @property int $invoice_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Invoice|null $invoice
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceStatusHistory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoiceStatusHistory {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\PaymentMethod $method
 * @property \App\Enums\Type\TransactionType $type
 * @property numeric $value
 * @property int $invoice_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \App\Models\Invoice|null $invoice
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction whereValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceTransaction withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoiceTransaction {}
}

namespace App\Models\Invoice{
/**
 * @property int $id
 * @property string $serial_number
 * @property string|null $description
 * @property string|null $tax_type
 * @property string|null $tax_exempt
 * @property string|null $logo
 * @property \App\Enums\InvoiceElegantly\InvoiceElegantlyState $state
 * @property \Illuminate\Support\Carbon|null $state_set_at
 * @property \Illuminate\Support\Carbon|null $due_at
 * @property \Elegantly\Invoices\Support\Party|null $buyer_information
 * @property \Elegantly\Invoices\Support\Party|null $seller_information
 * @property string|null $invoiceable_type
 * @property int|null $invoiceable_id
 * @property string|null $buyer_type
 * @property int|null $buyer_id
 * @property string|null $seller_type
 * @property int|null $seller_id
 * @property array<array-key, mixed>|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Elegantly\Invoices\Enums\InvoiceType $type
 * @property int|null $parent_id
 * @property \Brick\Money\Money|null $subtotal_amount
 * @property \Brick\Money\Money|null $discount_amount
 * @property \Brick\Money\Money|null $tax_amount
 * @property \Brick\Money\Money|null $total_amount
 * @property string|null $currency
 * @property string $serial_number_format
 * @property string|null $serial_number_prefix
 * @property int|null $serial_number_serie
 * @property int|null $serial_number_year
 * @property int|null $serial_number_month
 * @property int $serial_number_count
 * @property \Illuminate\Support\Collection<int, \Elegantly\Invoices\Support\PaymentInstruction>|null $payment_instructions
 * @property array<array-key, mixed>|null $fields
 * @property-read \Illuminate\Database\Eloquent\Model|null $buyer
 * @property-read \Elegantly\Invoices\Collections\Eloquent\InvoiceCollection<int, InvoiceElegantly> $children
 * @property-read int|null $children_count
 * @property-read \Elegantly\Invoices\Collections\Eloquent\InvoiceCollection<int, InvoiceElegantly> $credits
 * @property-read int|null $credits_count
 * @property-read \Illuminate\Database\Eloquent\Model|null $invoiceable
 * @property-read \Elegantly\Invoices\Collections\Eloquent\InvoiceItemCollection<int, \App\Models\Invoice\InvoiceItemElegantly> $items
 * @property-read int|null $items_count
 * @property-read InvoiceElegantly|null $parent
 * @property-read InvoiceElegantly|null $quote
 * @property-read \Illuminate\Database\Eloquent\Model|null $seller
 * @method static \Elegantly\Invoices\Collections\Eloquent\InvoiceCollection<int, static> all($columns = ['*'])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly credit()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly draft()
 * @method static \Elegantly\Invoices\Collections\Eloquent\InvoiceCollection<int, static> get($columns = ['*'])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly invoice()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly paid()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly pending()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly quote()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly refunded()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereBuyerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereBuyerInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereBuyerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereDiscountAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereDueAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereFields($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereInvoiceableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereInvoiceableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly wherePaymentInstructions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSellerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSellerInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSellerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumberCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumberFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumberMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumberPrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumberSerie($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSerialNumberYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereStateSetAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereSubtotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereTaxAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereTaxExempt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereTaxType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceElegantly whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoiceElegantly {}
}

namespace App\Models\Invoice{
/**
 * @property int $id
 * @property int $quantity
 * @property string|null $quantity_unit
 * @property \Brick\Money\Money|null $unit_price
 * @property string|null $currency
 * @property string|null $label
 * @property string|null $description
 * @property int $invoice_id
 * @property array<array-key, mixed>|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Brick\Money\Money|null $price_subtotal
 * @property \Brick\Money\Money|null $price_discount
 * @property \Brick\Money\Money|null $price_tax
 * @property \Brick\Money\Money|null $price
 * @property \Elegantly\Invoices\Collections\InvoiceDiscountCollection<int, \Elegantly\Invoices\InvoiceDiscount>|null $discounts
 * @property \Elegantly\Invoices\Collections\InvoiceTaxCollection<int, \Elegantly\Invoices\InvoiceTax>|null $taxes
 * @property-read \App\Models\Invoice\InvoiceElegantly|null $invoice
 * @method static \Elegantly\Invoices\Collections\Eloquent\InvoiceItemCollection<int, static> all($columns = ['*'])
 * @method static \Elegantly\Invoices\Collections\Eloquent\InvoiceItemCollection<int, static> get($columns = ['*'])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereDiscounts($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly wherePriceDiscount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly wherePriceSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly wherePriceTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereQuantityUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereTaxes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereUnitPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InvoiceItemElegantly whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperInvoiceItemElegantly {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $manufacturer
 * @property string|null $part_number
 * @property string|null $serial_number
 * @property string|null $code
 * @property string|null $notes
 * @property float $item_price
 * @property float $commercial_markup
 * @property \App\Models\Vehicle\VehicleMake|null $brand
 * @property int $supplier_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkorderOperation> $operations
 * @property-read int|null $operations_count
 * @property-read mixed $selling_price
 * @property-read \App\Models\Supplier|null $supplier
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\PartFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereBrand($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereCommercialMarkup($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereItemPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereManufacturer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part wherePartNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereSerialNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereSupplierId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Part withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPart {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property \App\Enums\Type\SupplierType $type
 * @property string $tax_id
 * @property string $registration_number
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $address_id
 * @property int|null $contact_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Address|null $address
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company> $companies
 * @property-read int|null $companies_count
 * @property-read \App\Models\Contact|null $contact
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Part> $parts
 * @property-read int|null $parts_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\SupplierFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereContactId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereRegistrationNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereTaxId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Supplier withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSupplier {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $image_path
 * @property string $password
 * @property string|null $remember_token
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $address_id
 * @property int|null $contact_id
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Address|null $address
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $bookingsAdvised
 * @property-read int|null $bookings_advised_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company> $companies
 * @property-read int|null $companies_count
 * @property-read \App\Models\Contact|null $contact
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read User|null $deletor
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\UserSetting|null $settings
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $teams
 * @property-read int|null $teams_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read User|null $updater
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $users
 * @property-read int|null $users_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Workorder> $woAssigned
 * @property-read int|null $wo_assigned_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkorderOperation> $woOperationAssigned
 * @property-read int|null $wo_operation_assigned_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkRequest> $workRequestsAsAdvisor
 * @property-read int|null $work_requests_as_advisor_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User team($teams, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereContactId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTeam($teams)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUser {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $default_company
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Company|null $defaultCompany
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting whereDefaultCompany($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserSetting whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUserSetting {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $vin
 * @property string|null $registration
 * @property \App\Enums\Type\FuelType $fuel
 * @property \App\Enums\Status\VehicleStatus $status
 * @property int|null $first_visit_odometer
 * @property string|null $first_registration
 * @property \Illuminate\Support\Carbon|null $first_visit
 * @property string|null $technical_notes
 * @property string|null $notes
 * @property string|null $diagnostic_information
 * @property int|null $make_id
 * @property int|null $model_id
 * @property int|null $data_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Company> $companies
 * @property-read int|null $companies_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Vehicle\VehicleData|null $data
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \App\Models\Vehicle\VehicleMake|null $make
 * @property-read \App\Models\Vehicle\VehicleModel|null $model
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkRequest> $workRequests
 * @property-read int|null $work_requests_count
 * @property-read \App\Models\Workorder|null $workorder
 * @method static \Database\Factories\VehicleFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereDataId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereDiagnosticInformation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereFirstRegistration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereFirstVisit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereFirstVisitOdometer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereFuel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereMakeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereRegistration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereTechnicalNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle whereVin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Vehicle withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperVehicle {}
}

namespace App\Models\Vehicle{
/**
 * @property int $id
 * @property string $name
 * @property int $cylinders
 * @property float $displacement
 * @property string $drive
 * @property string $transmission
 * @property int $make_id
 * @property int $model_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\Vehicle\VehicleDataFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereCylinders($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereDisplacement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereDrive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereMakeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereTransmission($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperVehicleData {}
}

namespace App\Models\Vehicle{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Vehicle\VehicleModel> $models
 * @property-read int|null $models_count
 * @method static \Database\Factories\Vehicle\VehicleMakeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleMake whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperVehicleMake {}
}

namespace App\Models\Vehicle{
/**
 * @property int $id
 * @property string $name
 * @property string $class
 * @property int $make_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Vehicle\VehicleMake $make
 * @method static \Database\Factories\Vehicle\VehicleModelFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel whereClass($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel whereMakeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VehicleModel whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperVehicleModel {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $number
 * @property \App\Enums\Status\BookingStatus $status
 * @property \App\Enums\WorkRequestSource $source
 * @property \App\Enums\Type\ServiceType $service_type
 * @property \App\Enums\Priority $priority
 * @property int $company_id
 * @property int $client_id
 * @property int $vehicle_id
 * @property int $advisor_id
 * @property int|null $booking_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\User|null $advisor
 * @property-read \App\Models\Booking|null $booking
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereAdvisorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereServiceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest whereVehicleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkRequest withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperWorkRequest {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string|null $number
 * @property \App\Enums\JobName $title
 * @property \App\Enums\Status\WorkorderStatus $status
 * @property int|null $odometer_on_start
 * @property int|null $odometer_on_finish
 * @property string|null $complaint
 * @property string|null $initial_inspection_notes
 * @property string|null $notes
 * @property string|null $part_notes
 * @property numeric $labour_rate
 * @property $completed_at
 * @property $cancelled_at
 * @property $in_progress_at
 * @property $in_pause_at
 * @property int|null $booking_id
 * @property int|null $company_id
 * @property int $technician_id
 * @property int|null $client_id
 * @property int|null $vehicle_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Booking|null $booking
 * @property-read \App\Models\Client|null $client
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\File> $files
 * @property-read int|null $files_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkorderOperation> $operations
 * @property-read int|null $operations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkorderStatusHistory> $statuses
 * @property-read int|null $statuses_count
 * @property-read \App\Models\User|null $technician
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Vehicle|null $vehicle
 * @method static \Database\Factories\WorkorderFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereComplaint($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereInPauseAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereInProgressAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereInitialInspectionNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereLabourRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereOdometerOnFinish($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereOdometerOnStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder wherePartNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereTechnicianId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder whereVehicleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workorder withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperWorkorder {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\Type\WorkorderOperationType $type
 * @property int|null $part_installed_odometer
 * @property int|null $expected_life_km
 * @property int|null $expected_life_months
 * @property string|null $notes
 * @property numeric $labour_cost
 * @property int $workorder_id
 * @property int|null $part_id
 * @property int $performed_by
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\File> $files
 * @property-read int|null $files_count
 * @property-read \App\Models\Part|null $part
 * @property-read \App\Models\User|null $performedBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkorderOperationLabourTime> $times
 * @property-read int|null $times_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @property-read \App\Models\Workorder|null $workorder
 * @method static \Database\Factories\WorkorderOperationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereExpectedLifeKm($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereExpectedLifeMonths($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereLabourCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation wherePartId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation wherePartInstalledOdometer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation wherePerformedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation whereWorkorderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperation withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperWorkorderOperation {}
}

namespace App\Models{
/**
 * @property int $id
 * @property $start
 * @property $end
 * @property int $minutes
 * @property int $workorder_operation_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $createdByActor
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $deletedByActor
 * @property-read \App\Models\User|null $deletor
 * @property-read \App\Models\WorkorderOperation|null $operation
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent|null $updatedByActor
 * @property-read \App\Models\User|null $updater
 * @method static \Database\Factories\WorkorderOperationLabourTimeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereDeletedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime whereWorkorderOperationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderOperationLabourTime withoutTrashed()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperWorkorderOperationLabourTime {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \App\Enums\Status\WorkorderStatus $status
 * @property string|null $description
 * @property int $workorder_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Workorder|null $workorder
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkorderStatusHistory whereWorkorderId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperWorkorderStatusHistory {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property int $country_id
 * @property int $state_id
 * @property string $name
 * @property string $country_code
 * @property-read \App\Models\World\Country|null $country
 * @property-read \App\Models\World\State|null $state
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|City whereStateId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCity {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property string $iso2
 * @property string $name
 * @property int $status
 * @property string $phone_code
 * @property string $iso3
 * @property string $region
 * @property string $subregion
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\World\City> $cities
 * @property-read int|null $cities_count
 * @property-read \App\Models\World\Currency|null $currency
 * @property-read \App\Models\World\Record|null $record
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\World\State> $states
 * @property-read int|null $states_count
 * @property-read \App\Models\World\Timezone|null $timezone
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereIso2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereIso3($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country wherePhoneCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereRegion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereSubregion($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCountry {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property int $country_id
 * @property string $name
 * @property string $code
 * @property int $precision
 * @property string $symbol
 * @property string $symbol_native
 * @property int $symbol_first
 * @property string $decimal_mark
 * @property string $thousands_separator
 * @property-read \App\Models\World\Country|null $country
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereDecimalMark($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency wherePrecision($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereSymbol($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereSymbolFirst($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereSymbolNative($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Currency whereThousandsSeparator($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCurrency {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $name_native
 * @property string $dir
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language whereDir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Language whereNameNative($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLanguage {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property string $module
 * @property string $source_key
 * @property string $scope
 * @property int $record_id
 * @property string $attributes
 * @property-read \App\Models\World\Country|null $country
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record whereAttributes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record whereModule($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record whereRecordId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record whereScope($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Record whereSourceKey($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperRecord {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property int $country_id
 * @property string $name
 * @property string|null $country_code
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\World\City> $cities
 * @property-read int|null $cities_count
 * @property-read \App\Models\World\Country|null $country
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|State whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperState {}
}

namespace App\Models\World{
/**
 * @property int $id
 * @property int $country_id
 * @property string $name
 * @property-read \App\Models\World\Country|null $country
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timezone newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timezone newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timezone query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timezone whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timezone whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timezone whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperTimezone {}
}

