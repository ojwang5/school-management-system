<x-guest-layout>
    <h5 class="fw-bold text-center mb-1">Create Account</h5>
    <p class="text-muted text-center mb-4" style="font-size:0.85rem;">Register a new user account</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="John Doe" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="john@school.ug" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="Min. 8 characters" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-person-plus me-2"></i>Register
        </button>
        <p class="text-center mt-3 mb-0 small">
            Already have an account? <a href="{{ route('login') }}" style="color:#1e3a5f;" class="text-decoration-none fw-semibold">Sign in</a>
        </p>
    </form>
</x-guest-layout>
