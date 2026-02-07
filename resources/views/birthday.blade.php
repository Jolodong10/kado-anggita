<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data['meta']['title'] }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        /* Hilangkan scrollbar tapi tetap bisa scroll */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Smooth Scroll */
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-[#FDFBF7] text-stone-800 antialiased selection:bg-pink-200 selection:text-pink-900" 
      x-data="birthdayApp()">

    <div x-show="!isOpen" 
         class="fixed inset-0 z-50 bg-stone-900 flex flex-col items-center justify-center text-white transition-opacity duration-1000"
         x-transition:leave="opacity-0">
        
        <div class="text-center px-4">
            <p class="text-xs tracking-[0.3em] uppercase mb-4 text-stone-400">16 Februari 2003</p>
            <h1 class="text-4xl md:text-6xl serif italic mb-8">Anggita's Day</h1>
            
            <button @click="openGate" 
                    class="group relative px-8 py-3 overflow-hidden rounded-full bg-transparent border border-stone-600 hover:border-white transition-all duration-500">
                <span class="relative z-10 group-hover:text-black transition duration-500">Buka Galeri</span>
                <div class="absolute inset-0 h-full w-full scale-0 rounded-full transition-all duration-500 group-hover:scale-100 group-hover:bg-white"></div>
            </button>
        </div>
        <p class="absolute bottom-10 text-xs text-stone-600 animate-pulse">Please use headphones 🎧</p>
    </div>

    <audio x-ref="bgMusic" loop>
        <source src="{{ $data['meta']['music_src'] }}" type="audio/mpeg">
    </audio>

    <main x-show="isOpen" class="transition-opacity duration-1000 opacity-0" :class="{ 'opacity-100': isOpen }">

        <section class="relative h-screen w-full overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[20s] ease-out hover:scale-110" 
                 style="background-image: url('{{ $data['hero']['image'] }}');">
                <div class="absolute inset-0 bg-black/40"></div> </div>

            <div class="relative z-10 h-full flex flex-col items-center justify-center text-center text-white px-6">
                <p class="text-sm tracking-[0.3em] uppercase mb-4 border-b border-white/30 pb-2">Happy Birthday</p>
                <h1 class="text-5xl md:text-8xl serif font-bold mb-6 drop-shadow-2xl">{{ $data['hero']['name'] }}</h1>
                <p class="text-lg md:text-2xl font-light italic opacity-90">
                    "{{ $data['hero']['tagline'] }}"
                </p>
            </div>
            
            <div class="absolute bottom-8 w-full flex justify-center animate-bounce">
                <svg class="w-6 h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
            </div>
        </section>

        <section class="py-24 px-6 text-center max-w-2xl mx-auto">
            <span class="text-6xl text-stone-200 serif">“</span>
            <p class="text-xl md:text-2xl serif leading-relaxed text-stone-600 -mt-8">
                {{ $data['intro'] }}
            </p>
            <div class="w-24 h-[1px] bg-stone-300 mx-auto mt-12"></div>
        </section>

        <section class="py-10 px-6 max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 items-start">
                @foreach($data['traits'] as $index => $trait)
                <div class="group flex flex-col {{ $index === 1 ? 'md:mt-24' : '' }}"> <div class="overflow-hidden rounded-sm mb-6 relative shadow-xl aspect-[3/4]">
                        <img src="{{ $trait['image'] }}" 
                             class="w-full h-full object-cover transition duration-1000 group-hover:scale-105 grayscale group-hover:grayscale-0">
                        <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/60 to-transparent p-6 opacity-0 group-hover:opacity-100 transition duration-500">
                            <p class="text-white serif italic text-xl">{{ $trait['title'] }}</p>
                        </div>
                    </div>
                    <h3 class="text-2xl serif text-stone-800 mb-3 block md:hidden">{{ $trait['title'] }}</h3>
                    <p class="text-sm text-stone-500 leading-relaxed font-light">{{ $trait['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <section class="py-24 px-6 bg-stone-100 my-20">
            <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center gap-12">
                <div class="w-full md:w-1/2 relative">
                    <div class="absolute inset-0 border-2 border-stone-300 translate-x-4 translate-y-4 rounded-sm"></div>
                    <img src="{{ $data['gallery_extra'] }}" class="relative z-10 rounded-sm shadow-2xl w-full">
                </div>
                <div class="w-full md:w-1/2 text-center md:text-left">
                    <h2 class="text-4xl serif mb-6 text-stone-800">Effortlessly You.</h2>
                    <p class="text-stone-600 mb-6 leading-loose">
                        Satu hal yang aku sadari: kamu nggak perlu berusaha keras untuk terlihat bersinar. 
                        Baik saat pakai toga, bawa bunga, atau sekadar duduk santai... you are naturally stunning.
                    </p>
                    <span class="px-4 py-2 bg-stone-200 rounded-full text-xs uppercase tracking-widest text-stone-600">The 23rd Chapter</span>
                </div>
            </div>
        </section>

        <section class="py-20 px-6 text-center max-w-3xl mx-auto">
            <h2 class="text-3xl serif mb-12 font-bold text-stone-800">{{ $data['wishes']['opening'] }}</h2>
            
            <div class="bg-white p-10 md:p-16 shadow-[0_20px_50px_rgba(0,0,0,0.05)] rounded-sm border border-stone-50 relative">
                <p class="text-lg leading-loose text-stone-600 whitespace-pre-line mb-10 font-light">
                    {!! nl2br(e($data['wishes']['body'])) !!}
                </p>
                
                <p class="text-xl serif italic mb-8 text-stone-800">{{ $data['wishes']['closing'] }}</p>

                <div class="flex justify-center mt-8">
                    <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-stone-100 p-1">
                        <img src="{{ $data['wishes']['us_photo'] }}" class="w-full h-full object-cover rounded-full">
                    </div>
                </div>
            </div>
        </section>

        <section class="h-screen bg-stone-900 flex flex-col items-center justify-center text-white text-center px-4 relative overflow-hidden">
            
            <div x-show="!candleBlown" class="z-10 flex flex-col items-center transition duration-1000">
                <p class="mb-12 text-stone-400 text-xs tracking-[0.3em] uppercase animate-pulse">
                    Make a wish within your heart...
                </p>

                <button @click="blowCandle" class="relative group focus:outline-none">
                    <div class="absolute inset-0 bg-amber-200 rounded-full blur-[60px] opacity-20 group-hover:opacity-50 transition duration-1000 animate-pulse"></div>
                    <div class="w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-600 rounded-full shadow-[0_0_50px_rgba(251,191,36,0.4)] transform transition duration-700 group-hover:scale-110 flex items-center justify-center border border-amber-200/30">
                        <span class="text-2xl">✨</span>
                    </div>
                    <p class="mt-8 text-xs text-stone-500 group-hover:text-amber-200 transition duration-500">Tap the light</p>
                </button>
            </div>

            <div x-show="candleBlown" class="z-10 relative" style="display: none;">
                <div x-show="candleBlown" 
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0 scale-50"
                     x-transition:enter-end="opacity-100 scale-150"
                     class="absolute inset-0 -z-10 bg-amber-500/10 blur-[100px] rounded-full"></div>

                <h1 class="text-5xl md:text-8xl serif italic text-transparent bg-clip-text bg-gradient-to-r from-amber-100 via-yellow-200 to-amber-100 mb-6 animate-bounce drop-shadow-2xl">
                    Happy 23rd!
                </h1>
                
                <p class="text-lg md:text-2xl text-stone-300 font-light max-w-xl mx-auto leading-relaxed" 
                   x-show="candleBlown"
                   x-transition:enter="transition ease-out duration-[2000ms] delay-500"
                   x-transition:enter-start="opacity-0 translate-y-10"
                   x-transition:enter-end="opacity-100 translate-y-0">
                    Semoga semesta mengaminkan semua harapan baikmu tahun ini.
                </p>
            </div>

        </section>

        <footer class="py-8 text-center bg-stone-900 border-t border-stone-800">
            <p class="text-[10px] uppercase tracking-widest text-stone-600">Created with ❤️ for Anggita</p>
        </footer>

    </main>

    <script>
        function birthdayApp() {
            return {
                isOpen: false,
                candleBlown: false,
                openGate() {
                    this.isOpen = true;
                    // Volume pelan biar elegan
                    this.$refs.bgMusic.volume = 0.4; 
                    this.$refs.bgMusic.play().catch(e => console.log('Audio autoplay blocked', e));
                    window.scrollTo(0, 0);
                },
                blowCandle() {
                    this.candleBlown = true;
                    this.fireConfetti();
                },
                fireConfetti() {
                    // Confetti Emas & Putih (Elegan)
                    const duration = 3 * 1000;
                    const end = Date.now() + duration;

                    (function frame() {
                        confetti({
                            particleCount: 6,
                            angle: 60,
                            spread: 55,
                            origin: { x: 0 },
                            colors: ['#FCD34D', '#FFFBEB', '#FFFFFF'] // Emas & Putih
                        });
                        confetti({
                            particleCount: 6,
                            angle: 120,
                            spread: 55,
                            origin: { x: 1 },
                            colors: ['#FCD34D', '#FFFBEB', '#FFFFFF']
                        });

                        if (Date.now() < end) {
                            requestAnimationFrame(frame);
                        }
                    }());
                }
            }
        }
    </script>
</body>
</html>