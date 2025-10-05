<script>
import Swal from 'sweetalert2';
export default {
    props: ['alert'],
    mounted() {
        const a = JSON.parse(this.alert);
        const is_dark = localStorage.theme === "dark" || (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches);

        Swal.fire({
            title: a.title,
            text: a.text,
            icon: a.icon,
            timer: a.timer,
            showConfirmButton: false,
            theme: is_dark ? 'dark' : 'light',
        });
    }
}
</script>
