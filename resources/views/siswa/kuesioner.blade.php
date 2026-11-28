@extends('layouts.app')

@section('content')
<style>
    .question-card.is-invalid-card {
        border-color: #dc3545 !important;
        border-width: 2px !important;
        background-color: #fff8f8 !important;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.15) !important;
        transition: all 0.2s ease-in-out;
    }
</style>

<div class="card shadow-sm">

    <div class="card-header bg-white py-3">
        <h4 class="fw-bold mb-1">
            <i class="bi bi-card-checklist text-primary me-2"></i>
            Kuesioner Minat & Faktor Lingkungan
        </h4>

        <p class="text-muted mb-0">
            Berilah tanda pada salah satu pilihan sesuai dengan kondisi Anda.
            <br>
            <strong>1 = Sangat Tidak Setuju</strong> sampai
            <strong>5 = Sangat Setuju</strong>
        </p>
    </div>

    <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('siswa.kuesioner.store') }}" method="POST" id="form-kuesioner" novalidate>

            @csrf

            @php

            $sections = [

                'A. Bidang Teknologi Informasi & Digital' => [

                    'Saya tertarik mempelajari pemrograman atau coding.',

                    'Saya suka memperbaiki atau memahami komputer dan jaringan internet.',

                    'Saya tertarik membuat desain grafis, video, atau animasi digital.',

                ],

                'B. Bidang Bisnis & Manajemen' => [

                    'Saya suka kegiatan menghitung dan mengelola keuangan.',

                    'Saya tertarik dengan dunia bisnis dan pemasaran.',

                ],

                'C. Bidang Pariwisata & Kuliner' => [

                    'Saya tertarik bekerja di hotel atau bidang pariwisata.',

                    'Saya suka memasak atau membuat makanan dan minuman.',

                ],

                'D. Bidang Otomotif' => [

                    'Saya tertarik mempelajari mesin kendaraan mobil.',

                    'Saya suka memperbaiki atau memodifikasi sepeda motor.',

                ],

                'E. Bidang Teknik & Industri' => [

                    'Saya tertarik mempelajari mesin industri atau peralatan elektronik.',

                    'Saya suka kegiatan praktik teknik dan perakitan alat.',

                ],

                'F. Bidang Kesehatan' => [

                    'Saya tertarik pada bidang kesehatan dan pengobatan.',

                    'Saya senang membantu dan merawat orang lain.',

                ],

            ];

            $no = 1;

            @endphp

            <div class="mb-5">

                <div class="alert alert-primary">

                    <h5 class="mb-1">
                        <i class="bi bi-heart-fill me-2"></i>
                        Kuesioner Minat Siswa (C1)
                    </h5>

                    <small>
                        Pilih jawaban yang paling sesuai dengan diri Anda.
                    </small>

                </div>

                @foreach($sections as $judul => $pertanyaan)

                <div class="card mb-4 border-0 shadow-sm">

                    <div class="card-header bg-primary text-white fw-bold">

                        {{ $judul }}

                    </div>

                    <div class="card-body">

                        @foreach($pertanyaan as $q)

                        <div class="border rounded-3 p-3 mb-3 question-card" data-question-name="minat_{{ $no }}">

                            <p class="fw-semibold mb-3">

                                {{ $no }}. {{ $q }}

                            </p>

                            <div class="row g-2">

                                @for($v=1;$v<=5;$v++)

                                <div class="col text-center">

                                    <input
                                        class="btn-check"
                                        type="radio"
                                        name="minat_{{ $no }}"
                                        id="minat_{{ $no }}_{{ $v }}"
                                        value="{{ $v }}">

                                    <label
                                        class="btn btn-outline-primary w-100"
                                        for="minat_{{ $no }}_{{ $v }}">

                                        {{ $v }}

                                    </label>

                                </div>

                                @endfor

                            </div>

                            <div class="d-flex justify-content-between mt-2">

                                <small class="text-muted">
                                    Sangat Tidak Setuju
                                </small>

                                <small class="text-muted">
                                    Sangat Setuju
                                </small>

                            </div>

                            <div class="invalid-feedback-msg text-danger small mt-2 d-none">
                                <i class="bi bi-exclamation-circle me-1"></i> Pertanyaan ini wajib dijawab.
                            </div>

                        </div>

                        @php $no++; @endphp

                        @endforeach

                    </div>

                </div>

                @endforeach

            </div>

            @php

            $lingkungan = [

                'Orang tua mendukung pilihan jurusan saya.',

                'Lingkungan sekitar mempengaruhi cita-cita saya.',

                'Saya memiliki keluarga atau kerabat dengan profesi tertentu yang saya minati.',

                'Teman atau lingkungan sekolah mempengaruhi pilihan jurusan saya.',

                'Saya memilih jurusan berdasarkan peluang kerja di lingkungan sekitar.',

            ];

            @endphp

            <div class="mb-4">

                <div class="alert alert-success">

                    <h5 class="mb-1">

                        <i class="bi bi-house-fill me-2"></i>

                        Faktor Lingkungan (C4)

                    </h5>

                    <small>

                        Jawablah sesuai kondisi lingkungan Anda.

                    </small>

                </div>

                @foreach($lingkungan as $index => $q)

                <div class="border rounded-3 p-3 mb-3 question-card" data-question-name="lingk_{{ $index+1 }}">

                    <p class="fw-semibold">

                        {{ $index + 14 }}. {{ $q }}

                    </p>

                    <div class="row g-2">

                        @for($v=1;$v<=5;$v++)

                        <div class="col text-center">

                            <input
                                class="btn-check"
                                type="radio"
                                name="lingk_{{ $index+1 }}"
                                id="lingk_{{ $index+1 }}_{{ $v }}"
                                value="{{ $v }}">

                            <label
                                class="btn btn-outline-success w-100"
                                for="lingk_{{ $index+1 }}_{{ $v }}">

                                {{ $v }}

                            </label>

                        </div>

                        @endfor

                    </div>

                    <div class="d-flex justify-content-between mt-2">

                        <small class="text-muted">

                            Sangat Tidak Setuju

                        </small>

                        <small class="text-muted">

                            Sangat Setuju

                        </small>

                    </div>

                    <div class="invalid-feedback-msg text-danger small mt-2 d-none">
                        <i class="bi bi-exclamation-circle me-1"></i> Pertanyaan ini wajib dijawab.
                    </div>

                </div>

                @endforeach

            </div>

            <div class="text-end">

                <a href="{{ route('siswa.dashboard') }}"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="bi bi-save"></i>

                    Simpan Kuesioner

                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-kuesioner');
    if (!form) return;

    // Remove validation warning dynamically when choice selected
    form.querySelectorAll('.question-card input[type="radio"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const card = this.closest('.question-card');
            if (card) {
                card.classList.remove('is-invalid-card');
                const errMsg = card.querySelector('.invalid-feedback-msg');
                if (errMsg) {
                    errMsg.classList.add('d-none');
                }
            }
        });
    });

    // Form submit intercept validation
    form.addEventListener('submit', function (e) {
        let isValid = true;
        let firstUnansweredCard = null;

        const questionCards = form.querySelectorAll('.question-card');
        questionCards.forEach(function (card) {
            const questionName = card.dataset.questionName;
            if (!questionName) return;

            const selectedOption = form.querySelector(`input[name="${questionName}"]:checked`);
            const errMsg = card.querySelector('.invalid-feedback-msg');

            if (!selectedOption) {
                isValid = false;
                card.classList.add('is-invalid-card');
                if (errMsg) {
                    errMsg.classList.remove('d-none');
                }
                if (!firstUnansweredCard) {
                    firstUnansweredCard = card;
                }
            } else {
                card.classList.remove('is-invalid-card');
                if (errMsg) {
                    errMsg.classList.add('d-none');
                }
            }
        });

        if (!isValid) {
            e.preventDefault();

            const alertMsg = 'Masih ada pertanyaan yang belum dijawab. Silakan lengkapi seluruh kuesioner terlebih dahulu.';

            // Show SweetAlert2 Toast Warning
            if (typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });

                Toast.fire({
                    icon: 'warning',
                    title: alertMsg
                });
            } else if (typeof window.showToast === 'function') {
                window.showToast(alertMsg, 'warning');
            }

            if (firstUnansweredCard) {
                firstUnansweredCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
});
</script>
@endsection