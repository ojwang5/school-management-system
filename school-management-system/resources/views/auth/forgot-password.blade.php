<x-guest-layout>
    <h5 class="fw-bold text-center mb-1">Forgot Password</h5>
    <p class="text-muted text-center mb-4" style="font-size:0.85rem;">Enter your email to receive a reset link</p>

    @if(session('status'))
        <div class="alert alert-success py-2 small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        <p class="text-center mt-3 mb-0 small">
            <a href="{{ route('login') }}" style="color:#1e3a5f;" class="text-decoration-none">← Back to login</a>
        </p>
    </form>
</x-guest-layout>
