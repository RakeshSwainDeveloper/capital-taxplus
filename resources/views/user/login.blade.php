<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex items-center justify-center min-h-screen p-6 lg:p-8 font-sans">
    
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
        <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl lg:flex-row shadow-xl rounded-lg overflow-hidden">
            
            {{-- Left Column: Illustration --}}
            <div class="bg-[#eef4ff] dark:bg-[#0c1b3a] relative min-h-[380px] lg:min-h-0 lg:aspect-auto w-full lg:w-1/2 shrink-0 flex flex-col items-center justify-center p-8 lg:p-12">
                <a href="{{ url('/') }}" class="absolute top-4 left-4 lg:top-8 lg:left-8 text-[#0c1b3a] dark:text-[#EDEDEC] hover:text-[#0057ff] dark:hover:text-[#38bdf8] transition-all hover:scale-110 z-20 bg-white/20 backdrop-blur-md w-10 h-10 flex items-center justify-center rounded-full shadow-sm">
                    <i class="fa fa-arrow-left text-base lg:text-lg"></i>
                </a>
                
                <div class="text-center z-10 mb-6 mt-12 lg:mt-0 transition-all duration-500">
                    <img src="{{ asset('images/logoB.jpeg') }}" alt="Capital TaxPlus Logo" class="h-14 lg:h-22 w-auto mb-4 drop-shadow-xl rounded-xl mx-auto shadow-inner border-2 border-white/30" />
                    <p class="text-[#0c1b3a] dark:text-[#A1A09A] text-[10px] lg:text-xs font-bold tracking-[0.1em] uppercase opacity-80 px-4">Your Trusted Partner in Tax Planning</p>
                </div>

                <div class="w-full max-w-[240px] lg:max-w-[320px] z-10 transition-all duration-700">
                    <img src="{{ asset('images/Loginb.jpg') }}" alt="Login Illustration" class="w-full h-auto drop-shadow-2xl rounded-2xl" />
                </div>
                
                {{-- Decorative background element --}}
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-gradient-to-tr from-[#0057ff]/20 to-transparent rounded-full blur-3xl z-0"></div>
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-bl from-[#0c1b3a]/20 to-transparent rounded-full blur-3xl z-0"></div>
            </div>

            {{-- Right Column: Form --}}
            <div class="text-[13px] leading-[20px] flex-1 p-8 lg:p-16 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] flex flex-col justify-center">
                
                <div class="mb-8 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#0c1b3a] dark:bg-[#3E3E3A] flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24" class="w-6 h-6">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-semibold tracking-tight text-[#0c1b3a] dark:text-[#EDEDEC]">Login</h2>
                    </div>
                </div>

                {{-- Step 1A: Email Form (Default) --}}
                <form action="{{ url('/login') }}" method="POST" id="emailForm" class="space-y-5" style="{{ session('otp_sent') ? 'display:none;' : '' }}">
                    @csrf
                    <input type="hidden" name="login_type" value="email">

                    <div>
                        <label for="email" class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">Email Address</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-[#706f6c] dark:text-[#A1A09A]">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input type="email" name="email" id="email" placeholder="Enter your email address"
                                value="{{ old('email', session('login_type_flash') === 'email' ? session('email_flash', '') : '') }}"
                                class="w-full pl-10 pr-4 py-2.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm">
                        </div>
                    </div>

                    @if ($errors->has('email'))
                    <div class="p-3 rounded-md bg-[#eef4ff] dark:bg-[#1a2a6c]/20 border border-blue-200 dark:border-blue-900/50">
                        <p class="text-sm text-[#ef4444]">{{ $errors->first('email') }}</p>
                    </div>
                    @endif

                    <div class="pt-2 mt-6">
                        <button type="submit" id="sendEmailOtpBtn" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#0c1b3a] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:border-[#eeeeec] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0c1b3a] transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Send OTP to Email</span>
                        </button>
                    </div>

                    <div class="mt-6 text-center">
                        <button type="button" id="switchToMobileBtn" class="text-sm font-medium text-[#25D366] hover:text-[#128C7E] transition-colors flex items-center justify-center w-full gap-2 py-2 border border-[#25D366] rounded-md hover:bg-[#25D366]/10">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Login with WhatsApp
                        </button>
                    </div>
                </form>

                {{-- Step 1B: Mobile Number Form --}}
                <form action="{{ url('/login') }}" method="POST" id="mobileForm" class="space-y-5" style="display:none;">
                    @csrf
                    <input type="hidden" name="login_type" value="mobile">

                    <div>
                        <label for="mobile" class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">WhatsApp Number</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-[#706f6c] dark:text-[#A1A09A] text-sm font-medium">+91</span>
                            <input type="tel" name="mobile" id="mobile" placeholder="Enter 10-digit WhatsApp number"
                                value="{{ old('mobile', session('login_type_flash') === 'mobile' ? session('mobile_flash', '') : '') }}"
                                pattern="[0-9]{10}" maxlength="10" inputmode="numeric"
                                class="w-full pl-14 pr-4 py-2.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm">
                        </div>
                    </div>

                    {{-- Error Messages for mobile step --}}
                    @if ($errors->has('mobile'))
                    <div class="p-3 rounded-md bg-[#eef4ff] dark:bg-[#1a2a6c]/20 border border-blue-200 dark:border-blue-900/50">
                        <p class="text-sm text-[#ef4444]">{{ $errors->first('mobile') }}</p>
                    </div>
                    @endif

                    <div class="pt-2 mt-6">
                        <button type="submit" id="sendOtpBtn" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#25D366] hover:bg-[#128C7E] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#25D366] transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                            <i class="fa-brands fa-whatsapp flex space-between"></i>
                            <span>Send OTP via WhatsApp</span>
                        </button>
                    </div>

                    <div class="mt-6 text-center">
                        <button type="button" id="switchToEmailBtn" class="text-sm font-medium text-[#0c1b3a] dark:text-[#EDEDEC] hover:text-[#0057ff] dark:hover:text-[#38bdf8] transition-colors flex items-center justify-center w-full gap-2 py-2 border border-[#0c1b3a] dark:border-[#EDEDEC] rounded-md hover:bg-[#0c1b3a]/5 dark:hover:bg-[#EDEDEC]/10">
                            <i class="fa-regular fa-envelope"></i> Login with Email
                        </button>
                    </div>
                </form>

                {{-- Step 2: OTP Verification Form --}}
                <form action="{{ route('verify.otp') }}" method="POST" id="otpForm" class="space-y-5" style="{{ session('otp_sent') ? '' : 'display:none;' }}">
                    @csrf

                    <div class="p-3 rounded-md bg-[#eef4ff] dark:bg-[#1a2a6c]/20 border border-blue-200 dark:border-blue-900/50 text-center">
                        <p class="text-sm text-[#0c1b3a] dark:text-[#EDEDEC]">
                            <i class="fa-solid fa-check-circle text-green-500 mr-1"></i>
                            OTP sent to 
                            @if(session('login_type_flash') === 'email')
                                <strong>{{ session('email_flash') }}</strong>
                            @else
                                <strong>+91 {{ session('mobile_flash') }}</strong>
                            @endif
                        </p>
                    </div>

                    <div>
                        <label for="otp" class="block text-sm font-medium mb-1.5 text-[#0c1b3a] dark:text-[#EDEDEC]">Enter OTP</label>
                        <input type="tel" name="otp" id="otp" placeholder="Enter 6-digit OTP"
                            required pattern="[0-9]{6}" maxlength="6" inputmode="numeric" autocomplete="one-time-code"
                            class="w-full px-4 py-2.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] focus:outline-none focus:ring-2 focus:ring-[#0057ff] focus:border-transparent transition-all shadow-sm text-center text-lg font-semibold">
                    </div>

                    {{-- Error Messages for OTP step --}}
                    @if ($errors->has('otp'))
                    <div class="p-3 rounded-md bg-[#eef4ff] dark:bg-[#1a2a6c]/20 border border-blue-200 dark:border-blue-900/50">
                        <p class="text-sm text-[#ef4444]">{{ $errors->first('otp') }}</p>
                    </div>
                    @endif

                    <div class="pt-2 mt-6">
                        <button type="submit" id="verifyOtpBtn" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#0c1b3a] hover:bg-black dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:border-[#eeeeec] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0c1b3a] transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Verify OTP</span>
                        </button>
                    </div>

                    {{-- Back to login / Resend OTP --}}
                    <div class="flex items-center justify-between mt-4">
                        <a href="#" id="backToLogin" class="text-sm font-medium text-[#0057ff] hover:text-[#0047d4] dark:text-[#38bdf8] transition-colors">
                            <i class="fa-solid fa-arrow-left mr-1"></i> Change 
                            @if(session('login_type_flash') === 'email') email @else number @endif
                        </a>
                        <button type="button" id="resendOtpBtn" disabled
                            class="text-sm font-medium text-[#0057ff] dark:text-[#38bdf8] transition-colors hover:text-[#0047d4] disabled:text-[#a0aec0] disabled:no-underline disabled:cursor-not-allowed">
                            Resend OTP <span id="resendTimer">(30s)</span>
                        </button>
                    </div>

                    {{-- Hidden resend form --}}
                    <form action="{{ url('/login') }}" method="POST" id="resendForm" class="hidden">
                        @csrf
                        <input type="hidden" name="login_type" value="{{ session('login_type_flash') }}">
                        @if(session('login_type_flash') === 'email')
                            <input type="hidden" name="email" value="{{ session('email_flash') }}">
                        @else
                            <input type="hidden" name="mobile" value="{{ session('mobile_flash') }}">
                        @endif
                    </form>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        <i class="fa-solid fa-circle-info mr-1"></i>
                        New users are automatically registered on first login.
                    </p>
                </div>
                
            </div>
        </main>
    </div>

    <script>
        // Form toggles
        const emailForm = document.getElementById('emailForm');
        const mobileForm = document.getElementById('mobileForm');
        const otpForm = document.getElementById('otpForm');
        
        document.getElementById('switchToMobileBtn').addEventListener('click', function(e) {
            e.preventDefault();
            showCustomToast('Unavailable', 'This feature is temporarily unavailable. Please use Email login instead.');
            // emailForm.style.display = 'none';
            // mobileForm.style.display = '';
        });

        document.getElementById('switchToEmailBtn').addEventListener('click', function(e) {
            e.preventDefault();
            mobileForm.style.display = 'none';
            emailForm.style.display = '';
        });

        // Toggle back from OTP form
        const backToLoginBtn = document.getElementById('backToLogin');
        if (backToLoginBtn) {
            backToLoginBtn.addEventListener('click', function(e) {
                e.preventDefault();
                otpForm.style.display = 'none';
                
                // Check which type was used based on session
                const loginType = "{{ session('login_type_flash', 'email') }}";
                if (loginType === 'email') {
                    emailForm.style.display = '';
                } else {
                    mobileForm.style.display = '';
                }
            });
        }

        // Keep correct form open on validation error before OTP sent
        @if ($errors->has('email') && !session('otp_sent'))
            emailForm.style.display = '';
            mobileForm.style.display = 'none';
            otpForm.style.display = 'none';
        @elseif ($errors->has('mobile') && !session('otp_sent'))
            emailForm.style.display = 'none';
            mobileForm.style.display = '';
            otpForm.style.display = 'none';
        @endif

        // Loading spinner on form submit
        function addLoader(form, btn) {
            form.addEventListener('submit', function() {
                // Return false if validation fails (handled by HTML5 so this triggers after)
                btn.disabled = true;
                const icon = btn.querySelector('i');
                const text = btn.querySelector('span');
                icon.className = 'fa-solid fa-spinner fa-spin';
                text.textContent = 'Please wait...';
            });
        }
        addLoader(document.getElementById('emailForm'), document.getElementById('sendEmailOtpBtn'));
        document.getElementById('mobileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showCustomToast('Unavailable', 'This feature is temporarily unavailable. Please use Email login instead.');
        });
        addLoader(document.getElementById('otpForm'), document.getElementById('verifyOtpBtn'));

        // Resend OTP timer
        let resendTimer;
        function startResendTimer() {
            let seconds = 30;
            const btn = document.getElementById('resendOtpBtn');
            const timerSpan = document.getElementById('resendTimer');
            btn.disabled = true;
            timerSpan.textContent = '(' + seconds + 's)';
            resendTimer = setInterval(function() {
                seconds--;
                if (seconds <= 0) {
                    clearInterval(resendTimer);
                    btn.disabled = false;
                    timerSpan.textContent = '';
                } else {
                    timerSpan.textContent = '(' + seconds + 's)';
                }
            }, 1000);
        }

        // Start timer if OTP form is visible
        @if(session('otp_sent'))
            startResendTimer();
        @endif

        // Resend OTP click
        const resendOtpBtn = document.getElementById('resendOtpBtn');
        if (resendOtpBtn) {
            resendOtpBtn.addEventListener('click', function() {
                document.getElementById('resendForm').submit();
            });
        }

        // Clear timer when going back
        if (backToLoginBtn) {
            backToLoginBtn.addEventListener('click', function() {
                if (resendTimer) clearInterval(resendTimer);
            });
        }

    </script>

    @include('partials.toast')
</body>

</html>