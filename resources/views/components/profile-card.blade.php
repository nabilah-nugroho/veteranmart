@props([
    'user',
])

@php
    $academicLine = collect([$user->study_program, $user->faculty])
        ->filter()
        ->implode(' · ');
@endphp

<section class="flex flex-col justify-between rounded-2xl border border-[#DEE2E6] bg-white p-5 sm:p-6 shadow-xs">
    <div>
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#212529]">Profil kamu</h2>
                <p class="mt-3 text-base font-bold text-[#212529]" data-profile-name>
                    {{ $user->name }}
                </p>
                <p class="mt-1 text-sm text-[#6C757D] break-all" data-profile-email>
                    {{ $user->email }}
                </p>
                @if($user->nim)
                    <p class="mt-1 text-xs font-medium text-[#6C757D]" data-profile-nim>
                        NIM: {{ $user->nim }}
                    </p>
                @endif
                <p class="mt-1.5 text-sm text-[#6C757D]" data-profile-academic>
                    {{ $academicLine !== '' ? $academicLine : 'Mahasiswa UPN Veteran Jakarta' }}
                </p>
                @if($user->phone)
                    <p class="mt-1 text-xs text-[#6C757D]" data-profile-phone>
                        {{ $user->phone }}
                    </p>
                @endif
            </div>

            <span class="inline-flex shrink-0 items-center rounded-full bg-[#EAF7EF] px-2.5 py-1 text-xs font-semibold text-[#146C43]">
                Terverifikasi
            </span>
        </div>
    </div>

    <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <a
            href="{{ route('profile.edit') }}"
            class="inline-flex min-h-[44px] w-full sm:w-auto items-center justify-center rounded-xl border border-[#DEE2E6] bg-white px-4 py-2.5 text-sm font-semibold text-[#212529] transition hover:bg-[#F8FAF9] hover:border-[#198754]"
        >
            Edit profil
        </a>

        <a
            href="{{ url('/my-products') }}"
            class="inline-flex min-h-[44px] w-full sm:w-auto items-center justify-center rounded-xl bg-[#198754] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#146C43]"
        >
            Lihat produk saya
        </a>
    </div>
</section>