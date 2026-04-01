<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Capital Taxplus')</title>
    <link rel="icon" href="{{ asset('images/logoB.jpeg') }}" type="image/jpeg">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <!-- App CSS/JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>

    {{-- Header --}}
    @include('layouts.header')
    <!-- {{-- Show sidebar only if NOT on service or contact pages --}} -->
    @if (!request()->is('itr-filing') && !request()->is('contact*') && !request()->is('gst-filing')&& !request()->is('coming-soon'))
    @include('layouts.sidebar')
    @endif

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.footer')

    <div id="user-email-modal" style="
        position: fixed;
        inset: 0;
        z-index: 9999999;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    ">

        <div style="
            background: linear-gradient(145deg, #0f1c35, #0a1428);
            padding: 40px 36px 36px;
            border-radius: 24px;
            width: 100%;
            max-width: 460px;
            text-align: center;
            box-shadow: 0 30px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.06) inset;
            border-top: 3px solid #4f46e5;
            position: relative;
            animation: emailModalIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        ">

            <!-- Close button -->
            <button onclick="document.getElementById('user-email-modal').style.display='none'; document.body.style.overflow='';" style="
                position: absolute;
                top: 16px;
                right: 18px;
                background: rgba(255,255,255,0.07);
                border: 1px solid rgba(255,255,255,0.12);
                color: #94a3b8;
                width: 34px;
                height: 34px;
                border-radius: 50%;
                font-size: 20px;
                line-height: 1;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
            " onmouseover="this.style.background='rgba(255,255,255,0.14)';this.style.color='#fff';"
               onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.color='#94a3b8';">
                &times;
            </button>

            <!-- Icon bubble -->
            <div style="
                width: 72px;
                height: 72px;
                border-radius: 20px;
                background: linear-gradient(135deg, rgba(79,70,229,0.2), rgba(6,182,212,0.15));
                border: 1px solid rgba(79,70,229,0.3);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 24px;
                font-size: 30px;
            ">✉️</div>

            <h3 style="
                color: #fff;
                font-size: 1.5rem;
                font-weight: 800;
                margin-bottom: 8px;
                letter-spacing: -0.02em;
            ">Enter Your Email Address</h3>

            <p style="
                color: #64748b;
                font-size: 0.9rem;
                margin-bottom: 28px;
                line-height: 1.55;
            ">We'll send your ITR documents to this email and a tax expert will get in touch shortly.</p>

            <!-- Email input -->
            <div style="position: relative; margin-bottom: 10px;">
                <span style="
                    position: absolute;
                    left: 16px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #818cf8;
                    font-size: 15px;
                    pointer-events: none;
                    font-weight: 700;
                ">@</span>
                <input id="user-email-input"
                    type="email"
                    placeholder="you@example.com"
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 14px 18px 14px 40px;
                        background: rgba(255,255,255,0.07);
                        border: 1.5px solid rgba(255,255,255,0.12);
                        border-radius: 14px;
                        color: #f1f5f9;
                        font-size: 1rem;
                        font-family: inherit;
                        outline: none;
                        display: block;
                        transition: border-color 0.3s ease, box-shadow 0.3s ease;
                    "
                    onfocus="this.style.borderColor='#4f46e5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.2)';"
                    onblur="this.style.borderColor='rgba(255,255,255,0.12)'; this.style.boxShadow='none';"
                >
            </div>

            <p id="email-error" style="color:#f87171; font-size:0.85rem; margin-bottom:14px; display:none; text-align:left;">
                ⚠ Please enter a valid email address.
            </p>

            <button onclick="confirmUserEmail()" style="
                margin-top: 10px;
                width: 100%;
                padding: 15px;
                background: linear-gradient(135deg, #4f46e5, #6366f1);
                color: white;
                border: none;
                border-radius: 30px;
                font-weight: 700;
                font-size: 1rem;
                cursor: pointer;
                box-shadow: 0 5px 20px rgba(79,70,229,0.4);
                transition: all 0.3s ease;
                letter-spacing: 0.3px;
                font-family: inherit;
            "
            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(79,70,229,0.5)';"
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(79,70,229,0.4)';">
                ✉ &nbsp;Send Documents via Email
            </button>

        </div>

        <style>
        @keyframes emailModalIn {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        #user-email-input::placeholder { color: #475569; }
        </style>
    </div>


    {{-- Floating Chart Assistant --}}
    <!-- <div id="chat-icon"
        style="position:fixed; bottom:20px; right:20px; background:#2563eb; color:white; 
                border-radius:50%; width:60px; height:60px; display:flex; align-items:center; 
                justify-content:center; cursor:pointer; box-shadow:0 4px 10px rgba(0,0,0,0.2); z-index:9999;">
        <i class="bi bi-chat-dots fs-3"></i>
    </div>

    <div id="chat-box"
        style="position:fixed; bottom:90px; right:20px; width:320px; background:white; 
                border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.3); display:none; 
                flex-direction:column; overflow:hidden; font-family:sans-serif; z-index:9999;">

        <div style="background:#2563eb; color:white; padding:10px; font-weight:bold;">
            Chart Assistant 🤖
        </div>

        <div id="chat-body" style="padding:10px; height:240px; overflow-y:auto;">
            <div>Hi! What would you like to see?</div>
            <button class="chat-btn btn btn-sm btn-outline-primary mt-2 w-100 text-start" data-msg="user_chart">📊 ITR</button>
            <button class="chat-btn btn btn-sm btn-outline-success mt-2 w-100 text-start" data-msg="revenue_chart">💰 GST</button>
            <button class="chat-btn btn btn-sm btn-outline-warning mt-2 w-100 text-start" data-msg="performance_chart">🚀 OTHERS</button>
        </div>

        <canvas id="chatChart" style="width:100%; height:150px; display:none;"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.getElementById('chat-icon').addEventListener('click', () => {
            const box = document.getElementById('chat-box');
            box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'flex' : 'none';
        });

        document.querySelectorAll('.chat-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const messageKey = btn.dataset.msg;
                const chatBody = document.getElementById('chat-body');
                const chartCanvas = document.getElementById('chatChart');

                chatBody.innerHTML += `<div class="mt-2 text-end"><b>🧑‍💼 ${btn.innerText}</b></div>`;
                chatBody.innerHTML += `<div>🤖 Processing...</div>`;

                const res = await fetch("{{ route('chat.widget.reply') }}", {
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        message: messageKey
                    })
                });

                const data = await res.json();

                chatBody.innerHTML += `<div class="mt-2">🤖 ${data.reply}</div>`;

                if (data.chartData.length > 0) {
                    chartCanvas.style.display = 'block';
                    const ctx = chartCanvas.getContext('2d');
                    if (window.chatChart) window.chatChart.destroy();
                    window.chatChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                            datasets: [{
                                label: 'Data',
                                data: data.chartData,
                                backgroundColor: 'rgba(37,99,235,0.5)',
                                borderColor: '#2563eb',
                                borderWidth: 1
                            }]
                        }
                    });
                }

                chatBody.scrollTop = chatBody.scrollHeight;
            });
        });
    </script> -->
    <script>
        const IS_LOGGED_IN = @json(auth()->check());
        const LOGIN_URL = "{{ route('login') }}";
        const SLOT_BOOK_URL = "{{ route('slot.book') }}";
        // const CSRF_TOKEN = "{{ csrf_token() }}";     
    </script>


    <!-- GLOBAL PAGE LOADER -->
    <div id="page-loader" onwheel="event.preventDefault()" ontouchmove="event.preventDefault()">
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <p id="loader-text">Loading...</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showPageLoader(message = 'Loading...') {
            const loader = document.getElementById('page-loader');
            document.getElementById('loader-text').textContent = message;
            loader.classList.add('show');
            document.body.style.overflow = 'hidden';
            document.documentElement.style.overflow = 'hidden';
        }
        function hidePageLoader() {
            document.getElementById('page-loader').classList.remove('show');
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }
    </script>
    @stack('scripts')
    @include('partials.toast')
</body>

</html>