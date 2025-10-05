/*!
 * Emotality (c) 2025 AlertHelper.js
 */
import Swal from 'sweetalert2';

export default class {
    constructor() {
        //
    }

    success = (_msg, _timer = 1900) => {
        this.custom('Success', _msg, 'success', _timer);
    }

    warning = (_msg, _timer = 2500) => {
        this.custom('Warning', _msg, 'warning', _timer);
    }

    error = (_msg, _timer = 3100) => {
        this.custom('Failed', _msg, 'error', _timer);
    }

    custom = (_title, _body, _icon, _timer) => {
        const is_dark = localStorage.theme === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches);

        Swal.fire({
            title: _title,
            text: _body,
            icon: _icon,
            timer: _timer,
            showConfirmButton: false,
            theme: is_dark ? 'dark' : 'light',
        });
    }
}
