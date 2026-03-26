<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <x-auth-session-status class="text-center" :status="session('status')" />

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/60 dark:bg-red-950/30 dark:text-red-200" role="alert" aria-live="polite">
                <p class="font-medium">{{ __('No se pudo iniciar sesión.') }}</p>
                <ul class="mt-2 list-disc space-y-1 ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-zinc-200/70 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-950/40">
            <form id="login-form" method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5" novalidate>
                @csrf

                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-zinc-900 dark:text-zinc-100">
                        {{ __('Email address') }}
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        inputmode="email"
                        autocapitalize="none"
                        spellcheck="false"
                        placeholder="email@example.com"
                        class="block w-full rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-xs outline-hidden placeholder:text-zinc-400 focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 focus:ring-offset-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:ring-zinc-100 dark:focus:ring-offset-zinc-950"
                        aria-describedby="email-client-error email-server-error"
                    />
                    <p id="email-client-error" class="hidden text-sm text-red-600 dark:text-red-300"></p>
                    @error('email')
                        <p id="email-server-error" class="text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
                    @else
                        <p id="email-server-error" class="hidden"></p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-4">
                        <label for="password" class="block text-sm font-medium text-zinc-900 dark:text-zinc-100">
                            {{ __('Password') }}
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-sm font-medium text-zinc-700 underline underline-offset-4 hover:text-zinc-900 focus:outline-hidden focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 focus:ring-offset-white dark:text-zinc-300 dark:hover:text-zinc-100 dark:focus:ring-zinc-100 dark:focus:ring-offset-zinc-950" href="{{ route('password.request') }}" wire:navigate>
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="{{ __('Password') }}"
                        class="block w-full rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-xs outline-hidden placeholder:text-zinc-400 focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 focus:ring-offset-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:ring-zinc-100 dark:focus:ring-offset-zinc-950"
                        aria-describedby="password-client-error password-server-error"
                    />
                    <p id="password-client-error" class="hidden text-sm text-red-600 dark:text-red-300"></p>
                    @error('password')
                        <p id="password-server-error" class="text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
                    @else
                        <p id="password-server-error" class="hidden"></p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-3">
                    <input
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="size-4 rounded border-zinc-300 text-zinc-900 focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 focus:ring-offset-white dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:focus:ring-zinc-100 dark:focus:ring-offset-zinc-950"
                    />
                    <span class="text-sm text-zinc-700 dark:text-zinc-300">{{ __('Remember me') }}</span>
                </label>

                <button
                    id="login-submit"
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-zinc-900 px-4 py-3 text-sm font-semibold text-white shadow-sm outline-hidden hover:bg-zinc-800 focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-60 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-200 dark:focus:ring-zinc-100 dark:focus:ring-offset-zinc-950"
                    data-test="login-button"
                >
                    <svg id="login-spinner" class="hidden size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                    </svg>
                    <span id="login-submit-text">{{ __('Log in') }}</span>
                </button>
            </form>
        </div>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <a class="font-medium text-zinc-900 underline underline-offset-4 hover:text-zinc-700 focus:outline-hidden focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2 focus:ring-offset-white dark:text-zinc-100 dark:hover:text-zinc-300 dark:focus:ring-zinc-100 dark:focus:ring-offset-zinc-950" href="{{ route('register') }}" wire:navigate>
                    {{ __('Sign up') }}
                </a>
            </div>
        @endif
    </div>

    <script type="module">
        const form = document.getElementById('login-form')
        const submit = document.getElementById('login-submit')
        const spinner = document.getElementById('login-spinner')
        const submitText = document.getElementById('login-submit-text')

        const email = document.getElementById('email')
        const password = document.getElementById('password')

        const emailClientError = document.getElementById('email-client-error')
        const passwordClientError = document.getElementById('password-client-error')

        const emailServerError = document.getElementById('email-server-error')
        const passwordServerError = document.getElementById('password-server-error')

        const invalidInputClasses = [
            'border-red-400',
            'ring-1',
            'ring-red-400',
            'dark:border-red-600',
            'dark:ring-red-600',
        ]

        const setClientError = (input, errorEl, message) => {
            const hasError = Boolean(message)
            input.setAttribute('aria-invalid', hasError ? 'true' : 'false')
            errorEl.textContent = message || ''
            errorEl.classList.toggle('hidden', !hasError)
            invalidInputClasses.forEach((cls) => input.classList.toggle(cls, hasError))
        }

        const isValidEmail = (value) => {
            if (!value) return false
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
        }

        const validateEmail = () => {
            if (emailServerError && !emailServerError.classList.contains('hidden') && emailServerError.textContent.trim().length > 0) {
                return true
            }
            if (!email.value.trim()) {
                setClientError(email, emailClientError, 'El correo es obligatorio.')
                return false
            }
            if (!isValidEmail(email.value.trim())) {
                setClientError(email, emailClientError, 'Introduce un correo válido.')
                return false
            }
            setClientError(email, emailClientError, null)
            return true
        }

        const validatePassword = () => {
            if (passwordServerError && !passwordServerError.classList.contains('hidden') && passwordServerError.textContent.trim().length > 0) {
                return true
            }
            if (!password.value) {
                setClientError(password, passwordClientError, 'La contraseña es obligatoria.')
                return false
            }
            setClientError(password, passwordClientError, null)
            return true
        }

        const validateAll = () => {
            const okEmail = validateEmail()
            const okPass = validatePassword()
            return okEmail && okPass
        }

        const setLoading = (isLoading) => {
            form.toggleAttribute('aria-busy', isLoading)
            submit.disabled = isLoading
            spinner.classList.toggle('hidden', !isLoading)
            submitText.textContent = isLoading ? 'Iniciando sesión…' : '{{ __('Log in') }}'
        }

        email.addEventListener('input', () => {
            if (emailClientError.classList.contains('hidden')) {
                validateEmail()
                return
            }
            validateEmail()
        })

        password.addEventListener('input', () => {
            if (passwordClientError.classList.contains('hidden')) {
                validatePassword()
                return
            }
            validatePassword()
        })

        form.addEventListener('submit', (event) => {
            if (!validateAll()) {
                event.preventDefault()
                return
            }
            setLoading(true)
        })
    </script>
</x-layouts::auth>
