<x-guest-layout>
    <div class="d-flex align-items-center justify-content-center min-vh-100 bg-light p-4">
        <div class="card shadow-lg rounded-4 w-100" style="max-width: 420px;">
            <div class="card-body p-4 p-sm-5">
                <!-- Title -->
                <h2 class="fw-bold text-center mb-2">Welcome</h2>
                <p class="text-muted text-center mb-4">Sign in to your account or create a new one</p>

                <!-- Tabs -->
                <ul class="nav nav-pills nav-fill mb-4 bg-light rounded-pill p-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                           href="{{ route('login') }}">
                           Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                           href="{{ route('register') }}">
                           Register
                        </a>
                    </li>
                </ul>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Username</label>
                        <input id="name" type="text"
                               name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Choose a username" required autofocus>
                        <x-input-error :messages="$errors->get('name')" class="invalid-feedback d-block" />
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email"
                               name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Enter your email" required>
                        <x-input-error :messages="$errors->get('email')" class="invalid-feedback d-block" />
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Create a password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                👁
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="invalid-feedback d-block" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="form-control" placeholder="Confirm your password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                                👁
                            </button>
                        </div>
                    </div>

                    <!-- Register Button -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>

                    <!-- Divider -->
                    <div class="d-flex align-items-center my-3">
                        <hr class="flex-grow-1">
                        <span class="px-2 text-muted small">Or continue with</span>
                        <hr class="flex-grow-1">
                    </div>

                    <!-- Social Buttons -->
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ url('auth/google') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center">
                                <img src="https://www.svgrepo.com/show/355037/google.svg" class="me-2" style="height: 18px;"> Google
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('auth/facebook') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center">
                                <img src="https://www.svgrepo.com/show/349553/facebook.svg" class="me-2" style="height: 18px;"> Facebook
                            </a>
                        </div>
                    </div>
                </form>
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
