php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GroceryCompare') - Bangladesh Price Comparison</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .best-price { border: 3px solid #10b981; background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); }
        .nav-link:hover { background: rgba(255,255,255,0.1); }
        .nav-link.active { background: rgba(255,255,255,0.2); border-left: 4px solid white; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    @if(session('success'))
    <div id="toast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    <script>setTimeout(() => document.getElementById('toast')?.remove(), 3000);</script>
    @endif

    @if(session('error'))
    <div id="toast" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    <script>setTimeout(() => document.getElementById('toast')?.remove(), 3000);</script>
    @endif

    @yield('content')

    <!-- Real QR Code Generator (qrcodejs) - generates scannable QR codes -->
    <!-- Local copy first (works offline), CDN fallback -->
    <script src="{{ asset('qrcode.min.js') }}"></script>
    <script>
        if (typeof QRCode === 'undefined') {
            document.write('<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"><\/script>');
        }
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-qr-code]').forEach(el => {
            const code = el.getAttribute('data-qr-code');
            const size = parseInt(el.getAttribute('data-qr-size') || '128');
            if (!code) return;
            el.innerHTML = '';
            try {
                new QRCode(el, {
                    text: code,
                    width: size,
                    height: size,
                    colorDark: '#000000',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
            } catch (e) {
                el.innerHTML = '<div style="font-family:monospace;font-weight:bold;color:#7c3aed">' + code + '</div>';
            }
        });
    });
    </script>
</body>
</html>