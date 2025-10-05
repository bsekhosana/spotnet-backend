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
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|\App\Models\User query()
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}

