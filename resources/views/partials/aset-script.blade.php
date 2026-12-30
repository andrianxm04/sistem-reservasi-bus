{{-- library js, popup pesan, dan konfirmasi form: dipakai layout app dan admin --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

<script>
    // pesan sukses / gagal dari controller ditampilkan dengan SweetAlert2
    @if (session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')) });
    @endif
    @if (session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')) });
    @endif

    // semua form dengan class "form-konfirmasi" ditanya dulu sebelum dikirim
    $(document).on('submit', '.form-konfirmasi', function (event) {
        event.preventDefault();
        const form = this;

        Swal.fire({
            icon: 'warning',
            title: 'Yakin?',
            text: $(form).data('pesan'),
            showCancelButton: true,
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#C8102E',
        }).then((hasil) => {
            if (hasil.isConfirmed) form.submit();
        });
    });
</script>