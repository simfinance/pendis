<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pendis Connect | Kementerian Agama RI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Pattern Futuristik Latar Belakang */
        .bg-kemenag-grid {
            background-color: #064e3b; /* Deep Emerald */
            background-image: 
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(245, 158, 11, 0.1) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(15, 23, 42, 0.6) 0px, transparent 100%);
        }
        /* Efek Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-kemenag-grid font-sans text-slate-800 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Ornamen Elemen Dekoratif Futuristik -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- MAIN CONTAINER CARD -->
    <div class="w-full max-w-4xl glass-card rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12 relative z-10 border border-emerald-900/10">
        
        <!-- SIDEBAR PANEL KIRI (Brand Highlight & Informasi System) -->
        <div class="md:col-span-5 bg-gradient-to-br from-emerald-900 via-emerald-800 to-slate-900 p-8 text-white flex flex-col justify-between relative">
            <div class="absolute inset-0 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:16px_16px] opacity-10"></div>
            
            <div class="relative z-10 space-y-6">
                <!-- Logo & Identitas Kemenag (Gambar diganti) -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-xl p-1.5 flex items-center justify-center shadow-lg border border-white/20">
                        <img src="<?php echo e(env('APP_URL')); ?>/images/logo-kemenag.png" alt="Logo Kemenag" class="w-full h-full object-contain filter drop-shadow">
                    </div>
                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-widest text-emerald-300">Kementerian Agama RI</h2>
                        <p class="text-[10px] text-emerald-100/70">Ditjen Pendidikan Islam</p>
                    </div>
                </div>

                <!-- Judul Platform -->
                <div class="pt-4">
                    <h1 class="text-2xl font-black tracking-tight text-white leading-snug">
                        PENDIS <span class="text-amber-400">CONNECT</span>
                    </h1>
                    <p class="text-xs text-emerald-100/80 mt-2 leading-relaxed">
                        Platform Terpadu Layanan Luar Negeri & Kerja Sama (MoU/PKS) berbasis Otomasi Workflow & SLA Monitoring.
                    </p>
                </div>
            </div>

            <!-- Footer Panel Kiri -->
            <div class="relative z-10 pt-8 border-t border-emerald-700/50 space-y-3">
                <div class="flex items-center space-x-2 text-[11px] text-emerald-200">
                    <i class="fa-solid fa-shield-halved text-amber-400"></i>
                    <span>Audit Trail System</span>
                </div>
                <p class="text-[10px] text-emerald-400/60">&copy; 2026 Ditjen Pendis - Kemenag RI</p>
            </div>
        </div>

        <!-- FORM PANEL KANAN (Formulir Login Dinamis) -->
        <div class="md:col-span-7 p-8 md:p-10 flex flex-col justify-center bg-white/80">
            
            <div class="mb-6">
                <h3 class="text-xl font-bold text-slate-900">Selamat Datang</h3>
                <p class="text-xs text-slate-500 mt-1">Silakan masuk menggunakan kredensial akun terdaftar Anda.</p>
            </div>

            <form class="space-y-4" action="<?php echo e(route('login')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <!-- Input Username / NIP -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        NIP / Username
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 text-xs">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <input type="text" id="user" name="user" placeholder="Masukkan NIP atau username..." 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition outline-none">
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Password</label>
                        <a href="#" class="text-[11px] font-semibold text-emerald-700 hover:underline">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 text-xs">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" placeholder="••••••••" 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-10 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition outline-none">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye text-xs" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Checkbox Remember Me -->
                <div class="flex items-center space-x-2 pt-1">
                    <input type="checkbox" id="remember" class="w-3.5 h-3.5 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 cursor-pointer">
                    <label for="remember" class="text-xs text-slate-600 cursor-pointer">Ingat saya di perangkat ini</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-emerald-700 to-emerald-600 hover:from-emerald-800 hover:to-emerald-700 text-white font-bold text-xs py-3 rounded-xl shadow-lg shadow-emerald-900/20 active:scale-[0.99] transition transform flex items-center justify-center space-x-2">
                    <span>Masuk ke Dashboard</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </form>

            <div class="mt-6 text-center border-t border-slate-100 pt-4">
                <p class="text-[11px] text-slate-400">
                    Mengalami kendala login? Hubungi <a href="#" class="text-emerald-700 font-semibold hover:underline">Helpdesk Tim OKH Pendis</a>
                </p>
            </div>

        </div>
    </div>

    <!-- JavaScript Sederhana Interaktivitas -->
    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html><?php /**PATH /home/pent6488/public_html/staging.pendisconnect.id/machine/resources/views/auth/login.blade.php ENDPATH**/ ?>