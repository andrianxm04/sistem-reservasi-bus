    <script>
        // kalender tanggal: yang tampil teks "Rab, 30 Des 2026", yang dikirim ke server 2026-12-30
        const kalender = flatpickr('#inputTanggal', {
            locale: 'id',
            minDate: 'today',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'D, d M Y',
            altInputClass: 'input-tanggal',
        });
        kalender.altInput.placeholder = 'Semua tanggal';

        // tombol "Hari ini" dan "Besok"
        $('[data-hari]').on('click', function () {
            const tanggal = new Date();
            tanggal.setDate(tanggal.getDate() + Number($(this).data('hari')));
            kalender.setDate(tanggal);
        });

        const modalLokasi = document.getElementById('modalLokasi');
        let jenisLokasi = 'Asal'; // popup sedang dipakai untuk Asal atau Tujuan

        // buka popup
        $('.pilih-lokasi').on('click', function () {
            jenisLokasi = $(this).data('jenis');
            $('#judulModal').text('Pilih ' + jenisLokasi.toLowerCase());
            $('#cariLokasi').val('').trigger('input');
            modalLokasi.showModal();
        });

        // saring daftar sesuai yang diketik
        $('#cariLokasi').on('input', function () {
            const kata = this.value.toLowerCase();

            $('.grup-kota').each(function () {
                $(this).toggle($(this).attr('data-cari').includes(kata));
            });
        });

        // pilih kota atau terminal, simpan ke input tersembunyi, tutup popup
        $('.pilihan').on('click', function () {
            $('#input' + jenisLokasi).val($(this).attr('data-nilai'));
            $('#label' + jenisLokasi).text($(this).attr('data-label'));
            modalLokasi.close();
        });
    </script>