@extends('auth.layout')

@section('title', 'Verifikasi OTP WhatsApp — E-Sert')

@section('content')
    <div class="auth-header">
        <h1>Verifikasi OTP WhatsApp</h1>
        <p>Masukkan 6 digit kode OTP yang dikirim ke WhatsApp <strong>{{ $whatsapp }}</strong></p>
    </div>

    @if(session('status'))
        <div class="alert alert-success">
            <div>{{ session('status') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if($isLogMode ?? false)
        <div class="alert alert-info">
            <div>
                <strong>Mode Lokal (<code>WHATSAPP_DRIVER=log</code>):</strong> Pesan OTP dicatat ke
                <code>storage/logs/laravel.log</code>. Untuk mengirim ke WhatsApp asli, isi
                <code>WHATSAPP_DRIVER=fonnte</code> dan <code>WHATSAPP_API_TOKEN</code> di file <code>.env</code>.
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('register.otp.verify') }}">
        @csrf
        <div class="form-group">
            <label for="otp">Kode OTP (6 Digit)</label>
            <input
                id="otp"
                class="otp-input"
                type="text"
                name="otp"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                placeholder="000000"
                autocomplete="one-time-code"
                required
                autofocus
            >
            <div class="field-hint">Kode berlaku selama 10 menit</div>
        </div>

        <button type="submit" class="btn-primary">Verifikasi &amp; Buat Akun</button>
    </form>

    <form method="POST" action="{{ route('register.otp.resend') }}" style="margin-top: 12px;">
        @csrf
        <button id="resendBtn" type="submit" class="btn-secondary">Kirim Ulang Kode OTP</button>
    </form>

    <div class="auth-switch">
        Nomor salah? <a href="{{ route('register') }}">Ubah data pendaftaran</a>
    </div>

    <script>
        (function () {
            const otpInput = document.getElementById('otp');
            if (otpInput) {
                otpInput.addEventListener('input', () => {
                    otpInput.value = otpInput.value.replace(/\D+/g, '').slice(0, 6);
                });
            }

            const resendBtn = document.getElementById('resendBtn');
            let remaining = {{ (int) ($resendWaitSeconds ?? 0) }};
            if (resendBtn && remaining > 0) {
                const tick = () => {
                    if (remaining <= 0) {
                        resendBtn.disabled = false;
                        resendBtn.textContent = 'Kirim Ulang Kode OTP';
                        return;
                    }
                    resendBtn.disabled = true;
                    resendBtn.textContent = `Kirim Ulang Kode OTP (${remaining}d)`;
                    remaining -= 1;
                    setTimeout(tick, 1000);
                };
                tick();
            }
        })();
    </script>
@endsection
