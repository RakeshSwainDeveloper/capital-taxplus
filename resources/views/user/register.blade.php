<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Register</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex items-center justify-center min-h-screen p-6 lg:p-8 font-sans">

    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
        <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl lg:flex-row shadow-xl rounded-lg overflow-hidden">

            {{-- Left Column: Illustration --}}
            <div
                class="bg-[#eef4ff] dark:bg-[#0c1b3a] relative min-h-[380px] lg:min-h-0 lg:aspect-auto w-full lg:w-1/2 shrink-0 flex flex-col items-center justify-center p-8 lg:p-12">
                <a href="{{ url('/') }}"
                    class="absolute top-4 left-4 lg:top-8 lg:left-8 text-[#0c1b3a] dark:text-[#EDEDEC] hover:text-[#0057ff] dark:hover:text-[#38bdf8] transition-all hover:scale-110 z-20 bg-white/20 backdrop-blur-md w-10 h-10 flex items-center justify-center rounded-full shadow-sm">
                    <i class="fa fa-arrow-left text-base lg:text-lg"></i>
                </a>

                <div class="text-center z-10 mb-6 mt-12 lg:mt-0 transition-all duration-500">
                    <img src="{{ asset('images/logoB.jpeg') }}" alt="Capital TaxPlus Logo" class="h-14 lg:h-22 w-auto mb-4 drop-shadow-xl rounded-xl mx-auto shadow-inner border-2 border-white/30" />
                    <p class="text-[#0c1b3a] dark:text-[#A1A09A] text-[10px] lg:text-xs font-bold tracking-[0.1em] uppercase opacity-80 px-4">Join us and simplify your tax filing today.</p>
                </div>

                <div class="w-full max-w-[240px] lg:max-w-[320px] z-10 transition-all duration-700">
                    <img src="{{ asset('images/Signup-B.png') }}" alt="Signup Illustration"
                        class="w-full h-auto drop-shadow-2xl rounded-2xl" />
                </div>

                {{-- Decorative background element matching home screen aesthetic --}}
                <div
                    class="absolute -bottom-24 -left-24 w-64 h-64 bg-gradient-to-tr from-[#0057ff]/20 to-transparent rounded-full blur-3xl">
                </div>
                <div
                    class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-bl from-[#0c1b3a]/20 to-transparent rounded-full blur-3xl">
                </div>
            </div>

            {{-- Right Column: Form --}}
            <div
                class="text-[13px] leading-[20px] flex-1 p-8 lg:p-16 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] flex flex-col justify-center">

                <div class="mb-8">
                    <h2 class="text-3xl font-semibold mb-2 tracking-tight text-[#0c1b3a] dark:text-[#EDEDEC]">Create an Account</h2>
                    <p class="text-[#706f6c] dark:text-[#A1A09A] text-sm">It's completely free to register.</p>
                </div>

                <form id="registerForm" method="POST" action="{{ url('/register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name"
                            class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">Full
                            Name</label>
                        <input type="text" name="name" id="name" placeholder="John Doe" required
                            class="w-full px-4 py-2.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm">
                        <span class="text-[#ef4444] text-xs mt-1.5 hidden" id="nameError">Please enter your full
                            name.</span>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email"
                            class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">Email
                            Address</label>
                        <input type="email" name="email" id="email" placeholder="you@example.com" required
                            class="w-full px-4 py-2.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm">
                        <span class="text-[#ef4444] text-xs mt-1.5 hidden" id="emailError">Please enter a valid email
                            address.</span>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">Password</label>
                        <div class="relative flex items-center">
                            <input type="password" name="password" id="password" placeholder="••••••••" required
                                class="w-full px-4 py-2.5 pr-10 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm">
                            <i class="fa fa-eye absolute right-3 text-[#706f6c] dark:text-[#A1A09A] hover:text-[#0057ff] cursor-pointer transition-colors"
                                id="togglePassword"></i>
                        </div>
                        <span class="text-[#ef4444] text-xs mt-1.5 hidden" id="passwordError">
                            Must start with a capital letter, contain at least one number and one special character.
                        </span>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="confirmPassword"
                            class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">Confirm
                            Password</label>
                        <div class="relative flex items-center">
                            <input type="password" name="password_confirmation" id="confirmPassword"
                                placeholder="••••••••" required
                                class="w-full px-4 py-2.5 pr-10 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm">
                            <i class="fa fa-eye absolute right-3 text-[#706f6c] dark:text-[#A1A09A] hover:text-[#0057ff] cursor-pointer transition-colors"
                                id="toggleConfirmPassword"></i>
                        </div>
                        <span class="text-[#ef4444] text-xs mt-1.5 hidden" id="confirmPasswordError">Passwords do not
                            match.</span>
                    </div>

                    {{-- Backend Error Messages --}}
                    @if ($errors->any())
                        <div
                            class="p-3 mt-4 rounded-md bg-[#eef4ff] dark:bg-[#1a2a6c]/20 border border-blue-200 dark:border-blue-900/50">
                            <p class="text-sm text-[#ef4444] dark:text-[#ef4444]">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    {{-- Success Message --}}
                    @if (session('success'))
                        <div
                            class="p-3 mt-4 rounded-md bg-green-50 dark:bg-[#0e2a14] border border-green-200 dark:border-green-900">
                            <p class="text-sm text-green-600 dark:text-green-400">{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="pt-2 mt-6">
                        <button type="submit"
                            class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#0c1b3a] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:border-[#eeeeec] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0c1b3a] transition-colors">
                            Create Account
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        Already have an account?
                        <a href="{{ url('/login') }}"
                            class="font-medium text-[#0057ff] hover:text-[#0047d4] dark:text-[#38bdf8] transition-colors underline-offset-4 hover:underline">Log
                            in here</a>
                    </p>
                </div>

            </div>
        </main>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');

        // Styles for invalid input
        const invalidBorderClasses = ['border-[#ef4444]', 'focus:ring-[#ef4444]'];
        const defaultBorderClasses = ['border-[#e3e3e0]', 'dark:border-[#3E3E3A]'];

        function setInvalidVisuals(inputElement, isInvalid) {
            if (isInvalid) {
                inputElement.classList.add(...invalidBorderClasses);
                inputElement.classList.remove(...defaultBorderClasses);
            } else {
                inputElement.classList.remove(...invalidBorderClasses);
                inputElement.classList.add(...defaultBorderClasses);
            }
        }

        // Validation functions
        function validateEmail() {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const valid = regex.test(email.value) || email.value === ''; // Don't show error if empty (handled by HTML required)
            setInvalidVisuals(email, !valid && email.value !== '');
            emailError.style.display = valid || email.value === '' ? 'none' : 'block';
            return valid || email.value === '';
        }

        function validatePassword() {
            // Must start with capital, contain at least one number and one special char
            const regex = /^(?=[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{6,}$/;
            const valid = regex.test(password.value) || password.value === '';
            setInvalidVisuals(password, !valid && password.value !== '');
            passwordError.style.display = valid || password.value === '' ? 'none' : 'block';
            return valid || password.value === '';
        }

        function validateConfirmPassword() {
            const valid = (password.value === confirmPassword.value) || confirmPassword.value === "";
            setInvalidVisuals(confirmPassword, !valid && confirmPassword.value !== "");
            confirmPasswordError.style.display = valid || confirmPassword.value === "" ? 'none' : 'block';
            return valid || confirmPassword.value === '';
        }

        // Real-time validation
        email.addEventListener('input', validateEmail);
        password.addEventListener('input', validatePassword);
        confirmPassword.addEventListener('input', validateConfirmPassword);

        form.addEventListener('submit', function (e) {
            const validEmail = validateEmail();
            const validPassword = validatePassword();
            const validConfirm = validateConfirmPassword();
            if (!validEmail || !validPassword || !validConfirm || password.value === '') {
                e.preventDefault();
                // Force validation display on submit
                setInvalidVisuals(email, !validEmail);
                emailError.style.display = validEmail ? 'none' : 'block';

                setInvalidVisuals(password, !validPassword || password.value === '');
                passwordError.style.display = validPassword && password.value !== '' ? 'none' : 'block';

                setInvalidVisuals(confirmPassword, !validConfirm);
                confirmPasswordError.style.display = validConfirm ? 'none' : 'block';
            }
        });

        // Show / Hide Password
        const togglePassword = document.getElementById('togglePassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

        togglePassword.addEventListener('click', () => {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            togglePassword.classList.toggle('fa-eye');
            togglePassword.classList.toggle('fa-eye-slash');
        });

        toggleConfirmPassword.addEventListener('click', () => {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            toggleConfirmPassword.classList.toggle('fa-eye');
            toggleConfirmPassword.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>