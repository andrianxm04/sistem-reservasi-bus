{{-- penanda langkah pemesanan. Pakai: @include('partials.langkah', ['langkah' => 1]) --}}
<ul class="steps w-full mb-6">
    <li class="step step-primary">Pesan</li>
    <li class="step {{ $langkah >= 2 ? 'step-primary' : '' }}">Bayar</li>
    <li class="step {{ $langkah >= 3 ? 'step-primary' : '' }}">Selesai</li>
</ul>