<?php

namespace App\Helpers;

use App\Enums\AlertAction;
use Illuminate\Http\RedirectResponse;

class Alert
{
    private static string $session_key = 'sweetAlert';

    /** @var \App\Enums\AlertAction */
    const Approved = AlertAction::Approve;

    /** @var \App\Enums\AlertAction */
    const Deleted = AlertAction::Delete;

    /** @var \App\Enums\AlertAction */
    const Denied = AlertAction::Deny;

    /** @var \App\Enums\AlertAction */
    const Destroyed = AlertAction::Destroy;

    /** @var \App\Enums\AlertAction */
    const Removed = AlertAction::Remove;

    /** @var \App\Enums\AlertAction */
    const Restored = AlertAction::Restore;

    /** @var \App\Enums\AlertAction */
    const Sent = AlertAction::Send;

    /** @var \App\Enums\AlertAction */
    const Stored = AlertAction::Store;

    /** @var \App\Enums\AlertAction */
    const Trashed = AlertAction::Trash;

    /** @var \App\Enums\AlertAction */
    const Updated = AlertAction::Update;

    /** @var \App\Enums\AlertAction */
    const Archived = AlertAction::Archive;

    /** @var \App\Enums\AlertAction */
    const Imported = AlertAction::Import;

    /** @var \App\Enums\AlertAction */
    const Exported = AlertAction::Export;

    /**
     * Display success message.
     *
     * @return \Illuminate\Http\RedirectResponse|void
     */
    public static function success(string $text, int $timer = 1900, int $priority = 1, string|RedirectResponse|null $redirect = null)
    {
        self::custom($text, 'success', 'Success', $timer, $priority);

        if ($redirect) {
            return $redirect instanceof RedirectResponse ? $redirect : redirect()->to($redirect);
        }
    }

    /**
     * Display warning message.
     *
     * @return \Illuminate\Http\RedirectResponse|void
     */
    public static function warning(string $text, int $timer = 2500, int $priority = 1, string|RedirectResponse|null $redirect = null)
    {
        self::custom($text, 'warning', 'Warning', $timer, $priority);

        if ($redirect) {
            return $redirect instanceof RedirectResponse ? $redirect : redirect()->to($redirect);
        }
    }

    /**
     * Display error message.
     *
     * @return \Illuminate\Http\RedirectResponse|void
     */
    public static function error(string $text, int $timer = 3500, int $priority = 1, string|RedirectResponse|null $redirect = null)
    {
        self::custom($text, 'error', 'Failed', $timer, $priority);

        if ($redirect) {
            return $redirect instanceof RedirectResponse ? $redirect : redirect()->to($redirect);
        }
    }

    /**
     * Alias for self::error().
     *
     * @return \Illuminate\Http\RedirectResponse|null
     */
    public static function danger(string $text, int $timer = 3500, int $priority = 1, string|RedirectResponse|null $redirect = null)
    {
        return self::error($text, $timer, $priority, $redirect);
    }

    /**
     * Show alert according to CRUD results.
     *
     * @return \Illuminate\Http\RedirectResponse|void
     */
    public static function crud(mixed $success, AlertAction $action, ?string $context = null, int $timer = 1900, int $priority = 1, string|RedirectResponse|null $redirect = null)
    {
        $success = (bool) $success;

        $icon = $success ? 'success' : 'error';
        $title = $success ? 'Success' : 'Failed';

        self::custom($action->message($success, $context), $icon, $title, $timer, $priority);

        if ($redirect) {
            return $redirect instanceof RedirectResponse ? $redirect : redirect()->to($redirect);
        }
    }

    /**
     * Display custom message.
     */
    public static function custom(string $text, string $icon = 'warning', string $title = 'Alert', int $timer = 3000, int $priority = 1): void
    {
        if (\Session::has(self::$session_key)) {
            $old_alert = json_decode(\Session::get(self::$session_key));

            // If the old alert's priority is higher, discard new alert.
            if ($old_alert->priority > $priority) {
                return;
            }
        }

        \Session::flash(self::$session_key, json_encode([
            'title'    => $title,
            'text'     => ucfirst($text),
            'icon'     => $icon,
            'timer'    => $timer,
            //'showConfirmButton' => false,
            'priority' => $priority,
        ]));
    }

    /**
     * Flash previous alert for next redirect.
     */
    public static function flashForRedirect(): void
    {
        if (\Session::has(self::$session_key)) {
            \Session::flash(self::$session_key, \Session::get(self::$session_key));
        }
    }
}
