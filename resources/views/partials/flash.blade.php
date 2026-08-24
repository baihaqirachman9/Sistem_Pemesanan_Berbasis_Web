<script>
document.addEventListener('DOMContentLoaded', () => {
    @foreach (['success' => 'success', 'error' => 'error', 'warning' => 'warning', 'info' => 'info'] as $key => $icon)
        @if (session($key))
            Swal.fire({
                icon: '{{ $icon }}',
                title: @json(session($key)),
                timer: 2600,
                showConfirmButton: false
            });
        @endif
    @endforeach

    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi belum sesuai',
            html: `{!! implode('<br>', $errors->all()) !!}`
        });
    @endif
});
</script>
