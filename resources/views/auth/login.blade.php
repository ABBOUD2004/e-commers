{{-- resources/views/auth/login-register.blade.php --}}
<x-guest-layout>
    <div class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
        <div class="card shadow-lg rounded-4" style="max-width: 450px; width: 100%;">
            <div class="card-body p-4 p-sm-5">
                <!-- Title -->
                <h2 class="fw-bold text-center mb-2">Welcome</h2>
                <p class="text-muted text-center mb-4">Sign in to your account or create a new one</p>

                <!-- Tabs -->
                <ul class="nav nav-pills nav-justified mb-4" id="authTabs">
                    <li class="nav-item">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login">
                            Login
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register">
                            Register
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Login Form -->
                    <div class="tab-pane fade show active" id="login">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="login-email" class="form-label">Email</label>
                                <input type="email" id="login-email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter your email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="login-password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="login-password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter your password" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('login-password')">👁</button>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
                        </form>
                    </div>

                    <!-- Register Form -->
                    <div class="tab-pane fade" id="register">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="reg-name" class="form-label">Username</label>
                                <input type="text" id="reg-name" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Choose a username" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reg-email" class="form-label">Email</label>
                                <input type="email" id="reg-email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter your email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reg-password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="reg-password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Create a password" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('reg-password')">👁</button>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="reg-password-confirm" class="form-label">Confirm Password</label>
                                <input type="password" id="reg-password-confirm" name="password_confirmation"
                                    class="form-control" placeholder="Confirm password" required>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2">Register</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</x-guest-layout>
