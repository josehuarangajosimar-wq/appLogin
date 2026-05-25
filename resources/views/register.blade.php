<!DOCTYPE html>
<html lang="es" class="h-full bg-black">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiante</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;600;700&family=Plus+Jakarta+Sans:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-tech { font-family: 'JetBrains Mono', monospace; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }

        @keyframes border-rotate {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .neon-border-wrapper {
            background: linear-gradient(90deg, #3b82f6, #9333ea, #3b82f6);
            background-size: 200% 200%;
            animation: border-rotate 8s linear infinite;
        }

        @keyframes noise {
            0% { transform: translate(0, 0); }
            10% { transform: translate(-5px, -5px); }
            20% { transform: translate(-10px, 5px); }
            30% { transform: translate(5px, -10px); }
            40% { transform: translate(-5px, 15px); }
            50% { transform: translate(-10px, 5px); }
            60% { transform: translate(15px, 0); }
            70% { transform: translate(0, 10px); }
            80% { transform: translate(-15px, 0); }
            90% { transform: translate(10px, 5px); }
            100% { transform: translate(5px, 0); }
        }
        .noise-bg {
            position: absolute;
            inset: -100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.02;
            animation: noise 2s steps(10) infinite;
            pointer-events: none;
        }

        .cyber-input {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: rgba(10, 10, 10, 0.8);
            border: 1px solid #1a1a1a;
        }
        .cyber-input:focus {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.05);
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.3), inset 0 0 1px rgba(255, 255, 255, 0.1);
            transform: translateY(-2px) scale(1.01);
        }

        @keyframes pulse-light {
            0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(255, 255, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
        .luxe-btn-active:hover {
            animation: pulse-light 1.5s infinite;
        }

        .reveal-card {
            opacity: 0;
            transform: scale(0.95);
            animation: reveal 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes reveal {
            to { opacity: 1; transform: scale(1); }
        }

        /* Animación para la notificación moderna */
        @keyframes notification-slide {
            0% { transform: translateY(-20px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        .modern-notification {
            animation: notification-slide 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-6 relative overflow-x-hidden bg-black bg-[url('/images/background.png')] bg-cover bg-center bg-no-repeat fixed">

    <div class="fixed inset-0 z-0 bg-black/70 pointer-events-none"></div>

    <div class="fixed inset-0 z-5 pointer-events-none">
        <div class="absolute -top-[30%] -left-[20%] w-[1200px] h-[1200px] bg-indigo-950/20 rounded-full blur-[160px]"></div>
        <div class="absolute -bottom-[30%] -right-[20%] w-[1200px] h-[1200px] bg-purple-950/20 rounded-full blur-[160px]"></div>
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#3b82f6 0.5px, transparent 0.5px); background-size: 50px 50px;"></div>
    </div>

    <div class="w-full max-w-[480px] relative z-10 p-[1px] neon-border-wrapper rounded-3xl reveal-card">
        
        <div class="relative bg-[#050505]/95 backdrop-blur-3xl rounded-[23px] p-12 md:p-14 overflow-hidden border border-white/5 shadow-2xl shadow-black/80">
            <div class="noise-bg"></div>

            <div class="mb-10 text-center relative z-10">
                <h1 class="text-4xl font-extrabold text-white font-display tracking-tighter italic uppercase">Registro de estudiante</h1>
            </div>

            @if (session('success'))
                <div class="modern-notification mb-8 p-4 bg-gradient-to-r from-emerald-950/40 to-teal-950/40 border border-emerald-500/30 rounded-2xl flex items-center gap-4 shadow-[0_10px_30px_rgba(16,185,129,0.15)] relative overflow-hidden backdrop-blur-md">
                    <div class="absolute top-0 left-0 w-[4px] h-full bg-gradient-to-b from-emerald-400 to-teal-500"></div>
                    <div class="w-8 h-8 rounded-full bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-tech text-emerald-400 uppercase tracking-widest font-bold">Transmisión Exitosa</p>
                        <p class="text-xs text-neutral-200 mt-0.5 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="space-y-6 relative z-10">
                @csrf

                <div class="space-y-5">
                    <div class="group">
                        <label class="block text-[10px] font-semibold text-neutral-400 uppercase tracking-widest mb-2 group-focus-within:text-blue-400 transition-colors">Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe"
                            class="cyber-input w-full px-5 py-4 rounded-xl text-sm text-white placeholder-neutral-700 outline-none">
                        @error('name')
                            <p class="text-rose-400 text-xs mt-2 flex items-center gap-1.5 font-tech">
                                <span>/ ERROR ></span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-semibold text-neutral-400 uppercase tracking-widest mb-2 group-focus-within:text-blue-400 transition-colors">Correo</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nombre@ejemplo.com"
                            class="cyber-input w-full px-5 py-4 rounded-xl text-sm text-white placeholder-neutral-700 outline-none">
                        @error('email')
                            <p class="text-rose-400 text-xs mt-2 flex items-center gap-1.5 font-tech">
                                <span>/ ERROR ></span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="group">
                            <label class="block text-[10px] font-semibold text-neutral-400 uppercase tracking-widest mb-2 group-focus-within:text-blue-400 transition-colors">Contraseña</label>
                            <input type="password" name="password" required placeholder="••••••••"
                                class="cyber-input w-full px-5 py-4 rounded-xl text-sm text-white placeholder-neutral-800 outline-none">
                            @error('password')
                                <p class="text-rose-400 text-xs mt-2 flex items-center gap-1.5 font-tech">
                                    <span>/ ERROR ></span> {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-semibold text-neutral-400 uppercase tracking-widest mb-2 group-focus-within:text-blue-400 transition-colors">Confirma contraseña</label>
                            <input type="password" name="password_confirmation" required placeholder="••••••••"
                                class="cyber-input w-full px-5 py-4 rounded-xl text-sm text-white placeholder-neutral-800 outline-none">
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-[10px] font-semibold text-neutral-400 uppercase tracking-widest mb-2 group-focus-within:text-blue-400 transition-colors">Seleccionar carrera</label>
                        <div class="relative">
                            <select name="career_id" required 
                                class="cyber-input w-full px-5 py-4 rounded-xl text-sm text-white outline-none appearance-none cursor-pointer">
                                <option value="" class="bg-[#101010] text-neutral-700">Selecciona tu carrera</option>
                                @foreach ($carrers as $career)
                                    <option value="{{ $career->id }}" class="bg-[#101010] text-white" {{ old('career_id') == $career->id ? 'selected' : '' }}>
                                        {{ $career->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-5 pointer-events-none text-neutral-600 transition-colors group-focus-within:text-blue-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                        @error('career_id')
                            <p class="text-rose-400 text-xs mt-2 flex items-center gap-1.5 font-tech">
                                <span>/ ERROR ></span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-start pt-2">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required
                                class="w-4 h-4 rounded bg-neutral-900 border-neutral-800 text-blue-600 focus:ring-blue-500/40 focus:ring-2 transition-all outline-none cursor-pointer accent-blue-600">
                        </div>
                        <div class="ml-3 text-xs">
                            <label for="terms" class="font-medium text-neutral-400 cursor-pointer select-none hover:text-neutral-200 transition-colors">Acepto los términos y condiciones</label>
                        </div>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full mt-4 py-5 rounded-xl bg-white text-black font-semibold text-xs uppercase tracking-[0.3em] luxe-btn-active transition-all duration-300 ease-out shadow-[0_4px_30px_rgba(255,255,255,0.2)] hover:shadow-[0_8px_50px_rgba(255,255,255,0.4)] hover:scale-[1.02]">
                    Registrar
                </button>
            </form>

        </div>
    </div>
</body>
</html>