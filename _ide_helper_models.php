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
 * @property bool $super_admin
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $mobile
 * @property bool $tfa
 * @property string|null $tfa_otp
 * @property string $theme
 * @property string|null $avatar
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $api_token
 * @property string $password
 * @property string|null $remember_token
 * @property-read string $last_seen
 * @property-read string $name
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\AdminFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Admin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Admin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Admin onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Admin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Admin withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Admin withoutTrashed()
 */
	class Admin extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $client_mac_suffix
 * @property string|null $reason
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\BlacklistedClient active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\BlacklistedClient byMacSuffix(string $macSuffix)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\BlacklistedClient newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\BlacklistedClient newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\BlacklistedClient query()
 */
	class BlacklistedClient extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string $status_key
 * @property bool $premium_allowed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RevenueProfile> $activeRevenueProfile
 * @property-read int|null $active_revenue_profile_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CircleSetting> $circleSettings
 * @property-read int|null $circle_settings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Device> $devices
 * @property-read int|null $devices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Operator> $operators
 * @property-read int|null $operators_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RevenueProfile> $revenueProfiles
 * @property-read int|null $revenue_profiles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Voucher> $vouchers
 * @property-read int|null $vouchers_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Circle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Circle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Circle query()
 */
	class Circle extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $circle_id
 * @property string $key
 * @property array<array-key, mixed> $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Circle $circle
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\CircleSetting byCircle(string $circleId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\CircleSetting byKey(string $key)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\CircleSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\CircleSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\CircleSetting query()
 */
	class CircleSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $mobile
 * @property string|null $subject
 * @property string $message
 * @property string $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\ContactForm newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\ContactForm newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\ContactForm query()
 */
	class ContactForm extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $circle_id
 * @property int $device_type_id
 * @property string $imei
 * @property string $make
 * @property string $model
 * @property string $android_version
 * @property string $sim_carrier
 * @property string|null $iccid
 * @property string|null $msisdn
 * @property string $app_version
 * @property int $max_concurrent
 * @property string $status_key
 * @property \Illuminate\Support\Carbon|null $last_heartbeat_at
 * @property array<array-key, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Operator> $activeOperator
 * @property-read int|null $active_operator_count
 * @property-read \App\Models\Circle $circle
 * @property-read \App\Models\DeviceType $deviceType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Heartbeat> $heartbeats
 * @property-read int|null $heartbeats_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Heartbeat> $latestHeartbeat
 * @property-read int|null $latest_heartbeat_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Operator> $operators
 * @property-read int|null $operators_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Session> $sessions
 * @property-read int|null $sessions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Device newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Device newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Device query()
 */
	class Device extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $code
 * @property string $label
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Device> $devices
 * @property-read int|null $devices_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\DeviceType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\DeviceType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\DeviceType query()
 */
	class DeviceType extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $session_id
 * @property int $rating
 * @property int $category_id
 * @property string $message
 * @property string|null $contact_phone
 * @property bool $private_to_admin
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\FeedbackCategory $category
 * @property-read \App\Models\Session $session
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback byCategory(int $categoryId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback byRating(int $rating)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback private()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback public()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Feedback query()
 */
	class Feedback extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property bool $active
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Feedback> $feedback
 * @property-read int|null $feedback_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\FeedbackCategory active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\FeedbackCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\FeedbackCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\FeedbackCategory ordered()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\FeedbackCategory query()
 */
	class FeedbackCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $device_id
 * @property int $battery_percent
 * @property int|null $temperature_c
 * @property string $net_type
 * @property int|null $signal_dbm
 * @property int|null $storage_free_mb
 * @property string $app_version
 * @property numeric|null $lat
 * @property numeric|null $lng
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \App\Models\Device $device
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Heartbeat byDevice(string $deviceId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Heartbeat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Heartbeat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Heartbeat query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Heartbeat recent(int $hours = 24)
 */
	class Heartbeat extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $type
 * @property string $key
 * @property string $label
 * @property bool $active
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\LookupValue active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\LookupValue byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\LookupValue newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\LookupValue newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\LookupValue ordered()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\LookupValue query()
 */
	class LookupValue extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $operator_id
 * @property string $selfie_path
 * @property string $sim_proof_path
 * @property string $data_contract_path
 * @property string $status_key
 * @property string|null $review_notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Operator $operator
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission approved()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission byOperator(string $operatorId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission pending()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OnboardingSubmission rejected()
 */
	class OnboardingSubmission extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $circle_id
 * @property string $name
 * @property string $phone
 * @property string|null $email
 * @property string $pin_hash
 * @property string $status_key
 * @property bool $premium
 * @property string $verified_key
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Circle $circle
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Device> $devices
 * @property-read int|null $devices_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OnboardingSubmission> $onboardingSubmissions
 * @property-read int|null $onboarding_submissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OperatorPlanOverride> $operatorPlanOverrides
 * @property-read int|null $operator_plan_overrides_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OperatorReview> $operatorReviews
 * @property-read int|null $operator_reviews_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Voucher> $vouchers
 * @property-read int|null $vouchers_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator byCircle(string $circleId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator premium()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator verified()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Operator withoutRole($roles, $guard = null)
 */
	class Operator extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $operator_id
 * @property string $plan_id
 * @property int|null $markup_percent
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Operator $operator
 * @property-read \App\Models\Plan $plan
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorPlanOverride active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorPlanOverride byOperator(string $operatorId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorPlanOverride byPlan(string $planId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorPlanOverride newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorPlanOverride newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorPlanOverride query()
 */
	class OperatorPlanOverride extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $operator_id
 * @property int $rating
 * @property string $comment
 * @property string|null $session_id
 * @property bool $visible
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Operator $operator
 * @property-read \App\Models\Session|null $session
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview byOperator(string $operatorId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview byRating(int $rating)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview hidden()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\OperatorReview visible()
 */
	class OperatorReview extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $circle_id
 * @property string $operator_id
 * @property string|null $device_id
 * @property string|null $voucher_id
 * @property string $method_key
 * @property int $amount_cents
 * @property string $status_key
 * @property string $ref
 * @property string|null $receipt_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Circle $circle
 * @property-read \App\Models\Device|null $device
 * @property-read \App\Models\Operator $operator
 * @property-read \App\Models\Voucher|null $voucher
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment approved()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment byCircle(string $circleId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment byOperator(string $operatorId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment pending()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Payment query()
 */
	class Payment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $name
 * @property int $minutes
 * @property int $price_cents
 * @property string $scope
 * @property int|null $speed_limit_kbps
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OperatorPlanOverride> $operatorPlanOverrides
 * @property-read int|null $operator_plan_overrides_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Voucher> $vouchers
 * @property-read int|null $vouchers_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Plan active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Plan byScope(string $scope)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Plan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Plan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Plan query()
 */
	class Plan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $circle_id
 * @property string $model_key
 * @property int|null $split_percent
 * @property int|null $daily_fee_cents
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Circle $circle
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\RevenueProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\RevenueProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\RevenueProfile query()
 */
	class RevenueProfile extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $voucher_id
 * @property string $device_id
 * @property string $client_mac_suffix
 * @property string $client_name
 * @property \Illuminate\Support\Carbon $started_at
 * @property \Illuminate\Support\Carbon $ends_at
 * @property \Illuminate\Support\Carbon|null $ended_at
 * @property string|null $end_reason_key
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Device $device
 * @property-read \App\Models\Feedback|null $feedback
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OperatorReview> $operatorReviews
 * @property-read int|null $operator_reviews_count
 * @property-read \App\Models\Voucher $voucher
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Session active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Session byDevice(string $deviceId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Session ended()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Session newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Session newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Session query()
 */
	class Session extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property bool $editable
 * @property string $type
 * @property string $key
 * @property mixed|null $value
 * @property string|null $comment
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Setting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Setting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Setting query()
 */
	class Setting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $group
 * @property string $key
 * @property array<array-key, mixed> $value
 * @property bool $editable
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\SystemSetting byGroup(string $group)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\SystemSetting editable()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\SystemSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\SystemSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\SystemSetting query()
 */
	class SystemSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $first_name
 * @property string|null $last_name
 * @property string $email
 * @property string $theme
 * @property string|null $avatar
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $api_token
 * @property string $password
 * @property string|null $remember_token
 * @property-read string $name
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\User query()
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $code
 * @property string $plan_id
 * @property string $circle_id
 * @property string $issued_by_operator_id
 * @property string $status_key
 * @property \Illuminate\Support\Carbon $issued_at
 * @property \Illuminate\Support\Carbon|null $activated_at
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Circle $circle
 * @property-read \App\Models\Operator $issuedByOperator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \App\Models\Plan $plan
 * @property-read \App\Models\Session|null $session
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Voucher active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Voucher byCircle(string $circleId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Voucher expired()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Voucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Voucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\Voucher query()
 */
	class Voucher extends \Eloquent {}
}

