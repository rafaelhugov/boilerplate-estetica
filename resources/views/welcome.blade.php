<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings->site_name ?? config('app.name', 'Boilerplate Estetica') }}</title>
    @if($settings->favicon)
        <link rel="icon" href="{{ asset('storage/' . $settings->favicon) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary:
                {{ $settings->primary_color ?? '#000000' }}
            ;
            --secondary:
                {{ $settings->secondary_color ?? '#FFFFFF' }}
            ;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--secondary);
            color: #333;
        }

        .text-primary {
            color: var(--primary);
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .border-primary {
            border-color: var(--primary);
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    @if($settings->logo_path)
                        <img class="h-12 w-auto" src="{{ asset('storage/' . $settings->logo_path) }}"
                            alt="{{ $settings->site_name }}">
                    @else
                        <span class="font-bold text-2xl text-primary">{{ $settings->site_name }}</span>
                    @endif
                </div>
                <div class="hidden md:flex space-x-8">
                    @if(isset($sections['about']) && $sections['about']->is_visible)
                        <a href="#about" class="text-gray-700 hover:text-primary font-medium transition">Sobre</a>
                    @endif
                    <a href="#services" class="text-gray-700 hover:text-primary font-medium transition">Serviços</a>
                    <a href="#transformations" class="text-gray-700 hover:text-primary font-medium transition">Resultados</a>
                    @if(isset($sections['testimonials']) && $sections['testimonials']->is_visible)
                        <a href="#testimonials" class="text-gray-700 hover:text-primary font-medium transition">Depoimentos</a>
                    @endif
                    @if(isset($sections['contact']) && $sections['contact']->is_visible)
                        <a href="#contact" class="text-gray-700 hover:text-primary font-medium transition">Contato</a>
                    @endif

                    @if($settings->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}"
                            target="_blank" class="btn-primary px-6 py-2 rounded-full font-semibold shadow-lg">
                            Agendar
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        @if(isset($sections['hero']) && $sections['hero']->is_visible)
        @php
            $hero       = $sections['hero'];
            $style      = $hero->hero_style ?? 'hero_01';
            $buttons    = $hero->buttons    ?? [];
            $bgPath     = $hero->image_path ? asset('storage/' . $hero->image_path) : null;
            $overlay    = $hero->overlay_image_path ? asset('storage/' . $hero->overlay_image_path) : null;
        @endphp

        {{-- HERO 01: Background Centralizado --}}
        @if($style === 'hero_01')
        <section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-black">
            @if($bgPath)
                <img src="{{ $bgPath }}" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Hero">
            @endif
            <div class="absolute inset-0 bg-black/40 z-10"></div>
            
            <div class="relative z-20 container mx-auto px-6 text-center animate-fade-in">
                <h1 class="text-5xl md:text-8xl font-extrabold text-white mb-8 tracking-tighter leading-none drop-shadow-2xl">
                    {{ data_get($hero->custom_texts, 'title') ?? $hero->title ?? 'Transforme sua Presença Digital' }}
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 mb-12 max-w-2xl mx-auto font-light leading-relaxed">
                    {{ data_get($hero->custom_texts, 'subtitle') ?? $hero->subtitle ?? 'Landing pages estratégicas e rápidas.' }}
                </p>
                <div class="flex flex-wrap justify-center gap-6">
                    @foreach($buttons as $btn)
                        <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                           class="{{ $btn['style'] === 'primary' ? 'btn-primary' : 'border-2 border-white text-white !bg-transparent hover:bg-white hover:text-black' }} px-10 py-5 rounded-full text-lg font-bold shadow-2xl transition transform hover:scale-110 active:scale-95">
                            {{ $btn['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- HERO 02: Split Layout --}}
        @elseif($style === 'hero_02')
        <section id="hero" class="relative min-h-[90vh] bg-[#F2F3F5] flex items-center overflow-hidden py-24">
            <div class="container mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                
                {{-- Coluna 1: Conteúdo --}}
                <div class="animate-fade-in-up flex flex-col items-center text-center lg:items-start lg:text-left order-2 lg:order-1 mt-10 lg:mt-0">
                    @if(data_get($hero->custom_texts, 'badge'))
                        <span class="text-[#C6A46C] font-semibold text-sm tracking-widest uppercase mb-4 md:mb-6 block">
                            {{ data_get($hero->custom_texts, 'badge') }}
                        </span>
                    @endif
                    <h1 class="text-4xl lg:text-5xl xl:text-[54px] font-bold text-[#0F1C2E] mb-4 md:mb-6 leading-[1.15] max-w-[600px]">
                        {{ data_get($hero->custom_texts, 'title') ?? $hero->title ?? 'Beleza e Cuidado com Excelência Profissional' }}
                    </h1>
                    <p class="text-lg lg:text-xl text-[#5F6B7A] mb-8 lg:mb-10 max-w-xl leading-relaxed lg:line-clamp-2">
                        {{ data_get($hero->custom_texts, 'subtitle') ?? $hero->subtitle ?? 'Tratamentos estéticos avançados realizados por profissionais especializados, focados em resultados naturais e duradouros.' }}
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                        @foreach($buttons as $index => $btn)
                            @if($index === 0)
                                <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                   class="bg-[#C6A46C] text-white px-8 py-4 rounded font-medium shadow-sm hover:bg-[#b0925e] transition text-center min-h-[44px] flex items-center justify-center w-full sm:w-auto focus:ring-4 focus:ring-[#C6A46C]/30 outline-none">
                                    {{ $btn['label'] ?? 'Agendar Atendimento' }}
                                </a>
                            @else
                                <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                   class="bg-transparent border border-[#0F1C2E] text-[#0F1C2E] px-8 py-4 rounded font-medium hover:bg-[#0F1C2E] hover:text-white transition text-center min-h-[44px] flex items-center justify-center w-full sm:w-auto focus:ring-4 focus:ring-[#0F1C2E]/20 outline-none">
                                    {{ $btn['label'] ?? 'Conhecer Serviços' }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Coluna 2: Imagem --}}
                <div class="relative order-1 lg:order-2 flex justify-center w-full">
                    @if($bgPath)
                        <img src="{{ $bgPath }}" class="w-full max-w-[500px] lg:max-w-none h-auto object-cover rounded-2xl shadow-xl lg:aspect-[4/5] hover:shadow-2xl transition-shadow duration-500" alt="Estúdio de Beleza">
                    @endif
                </div>
                
            </div>
        </section>

        {{-- HERO 03: Minimal Clean --}}
        @elseif($style === 'hero_03')
        <section id="hero" class="min-h-[80vh] flex flex-col items-center justify-center bg-gray-50 text-center px-6">
            <div class="max-w-4xl mx-auto space-y-10 animate-fade-in">
                <h1 class="text-6xl md:text-8xl font-black text-gray-900 tracking-tight">
                    {{ data_get($hero->custom_texts, 'title') ?? $hero->title ?? 'Menos Ruído. Mais Conversão.' }}
                </h1>
                <p class="text-2xl text-gray-500 font-light max-w-2xl mx-auto">
                    {{ data_get($hero->custom_texts, 'subtitle') ?? $hero->subtitle ?? 'Estética refinada e foco total em resultado.' }}
                </p>
                <div class="pt-6">
                    @foreach($buttons as $btn)
                        <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                           class="btn-primary text-2xl px-12 py-6 rounded-full font-black shadow-xl transition transform hover:scale-105 inline-block">
                            {{ $btn['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- HERO 04: Editorial Bottom Left --}}
        @elseif($style === 'hero_04')
        <section id="hero" class="relative min-h-[90vh] lg:min-h-screen flex items-end justify-start overflow-hidden bg-gray-900 px-6 py-16 md:p-16 lg:p-24">
            @if($bgPath)
                <img src="{{ $bgPath }}" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Hero">
            @endif
            <!-- Overlay leve para contraste -->
            <div class="absolute inset-0 bg-black/30 z-0"></div>
            <div class="absolute inset-x-0 bottom-0 h-3/4 bg-gradient-to-t from-gray-900/90 via-gray-900/40 to-transparent z-10"></div>
            
            <div class="relative z-20 max-w-4xl animate-fade-in-up text-left w-full">
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-serif text-white mb-6 leading-tight tracking-tight">
                    {{ data_get($hero->custom_texts, 'title') ?? $hero->title ?? 'Cada Detalhe Comunica Valor' }}
                </h1>
                <p class="text-lg md:text-xl lg:text-2xl text-gray-200 mb-10 font-light max-w-2xl leading-relaxed">
                    {{ data_get($hero->custom_texts, 'subtitle') ?? $hero->subtitle ?? 'Construímos experiências digitais que transmitem credibilidade desde o primeiro segundo.' }}
                </p>
                <div class="flex flex-wrap items-center gap-6">
                    @foreach($buttons as $index => $btn)
                        @if($index === 0)
                            <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                               @class([
                                   'inline-flex items-center justify-center px-8 py-4 text-sm md:text-base font-medium transition-all duration-300 uppercase tracking-widest',
                                   'bg-white text-gray-900 hover:bg-gray-200'
                               ])>
                                {{ $btn['label'] ?? 'Conhecer Metodologia' }}
                            </a>
                        @else
                            <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                               @class([
                                   'inline-flex items-center justify-center px-8 py-4 text-sm md:text-base font-medium transition-all duration-300 uppercase tracking-widest',
                                   'text-white border border-white/30 hover:bg-white/10 hover:border-white'
                               ])>
                                {{ $btn['label'] }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>

        {{-- HERO 06: Split Editorial Assimétrico --}}
        @elseif($style === 'hero_06')
        <section id="hero" class="relative min-h-screen bg-white flex items-center overflow-hidden py-24 lg:py-0">
            <div class="container mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-8 items-center">
                
                {{-- Coluna 1: Conteúdo Principal (Esquerda - 5 colunas no desktop) --}}
                <div class="col-span-1 lg:col-span-5 flex flex-col items-center text-center lg:items-start lg:text-left animate-fade-in-up z-20">
                    <h1 class="text-5xl lg:text-6xl xl:text-7xl font-serif text-gray-900 mb-6 lg:mb-8 leading-[1.1] tracking-tight max-w-[600px]">
                        {{ data_get($hero->custom_texts, 'title') ?? 'Sua Marca Merece Mais.' }}
                    </h1>
                    <p class="text-lg lg:text-xl text-gray-600 mb-10 max-w-lg leading-relaxed font-light">
                        {{ data_get($hero->custom_texts, 'subtitle') ?? 'Posicionamento premium que comunica valor e atrai clientes de alto ticket para o seu negócio.' }}
                    </p>
                    
                    <div class="w-full sm:w-auto">
                        @if(!empty($buttons) && isset($buttons[0]))
                            @php $btn = $buttons[0]; @endphp
                            <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                               @class([
                                   'inline-flex items-center justify-center px-10 py-5 rounded-2xl md:rounded-full text-base lg:text-lg font-medium shadow-lg transition-all duration-300 transform hover:-translate-y-1 w-full sm:w-auto',
                                   'bg-gray-900 text-white hover:bg-gray-800 hover:shadow-xl' => $btn['style'] === 'primary' || empty($btn['style']),
                                   'bg-transparent border-2 border-gray-900 text-gray-900 hover:bg-gray-50' => $btn['style'] === 'outline'
                               ])>
                                {{ $btn['label'] }}
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Coluna 2: Imagem Destaque (Direita - 7 colunas no desktop) --}}
                <div class="col-span-1 lg:col-span-7 relative flex justify-center lg:justify-end items-center z-10 lg:pl-10">
                    {{-- Forma orgânica decorativa atrás da imagem --}}
                    <div class="absolute w-[120%] h-[120%] bg-gray-100 rounded-full lg:rounded-[40%] -z-10 blur-3xl opacity-70 transform translate-x-10 translate-y-10"></div>
                    
                    @if($bgPath)
                        <img src="{{ $bgPath }}" 
                             alt="Destaque Editorial" 
                             class="w-full max-w-[600px] xl:max-w-[700px] h-auto object-cover rounded-3xl lg:rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] lg:translate-x-10 transform transition-transform duration-700 hover:scale-[1.02]">
                    @else
                        {{-- Placeholder visual caso não haja imagem --}}
                        <div class="w-full max-w-[600px] aspect-[4/3] rounded-3xl lg:rounded-[2.5rem] bg-gray-100 border border-gray-200 shadow-[0_20px_50px_rgba(0,0,0,0.1)] flex items-center justify-center">
                            <span class="text-gray-400 font-medium">Insira uma imagem de destaque</span>
                        </div>
                    @endif
                </div>

            </div>
        </section>
        {{-- HERO 07: Split Dark Premium --}}
        @elseif($style === 'hero_07')
        <section id="hero" class="relative min-h-screen bg-[#0A0D14] flex items-center overflow-hidden py-24 lg:py-0">
            <div class="container mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20 items-center">
                
                {{-- Coluna 1: Conteúdo Principal --}}
                <div class="flex flex-col items-center text-center lg:items-start lg:text-left animate-fade-in-up z-20 order-2 lg:order-1 mt-8 lg:mt-0">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-[68px] font-bold text-white mb-6 lg:mb-8 leading-[1.1] tracking-tight max-w-[520px]">
                        {{ data_get($hero->custom_texts, 'title') ?? 'Excelência em Cada Detalhe' }}
                    </h1>
                    <p class="text-lg lg:text-xl text-gray-400 mb-10 max-w-lg leading-relaxed font-light opacity-90">
                        {{ data_get($hero->custom_texts, 'subtitle') ?? 'Elevamos o padrão do seu negócio digital com design premium e foco absuluto em resultados reais.' }}
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-5 w-full sm:w-auto">
                        @foreach($buttons as $index => $btn)
                            @if($index === 0)
                                {{-- Botão Primário --}}
                                <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                   class="bg-white text-[#0A0D14] px-10 py-4 lg:py-5 rounded-full text-base lg:text-lg font-semibold shadow-lg hover:shadow-white/20 hover:-translate-y-1 transition-all duration-300 w-full sm:w-auto text-center flex items-center justify-center">
                                    {{ $btn['label'] }}
                                </a>
                            @else
                                {{-- Botão Secundário --}}
                                <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                   class="bg-transparent border border-gray-600 text-white px-10 py-4 lg:py-5 rounded-full text-base lg:text-lg font-medium hover:bg-white/5 hover:border-gray-400 transition-all duration-300 w-full sm:w-auto text-center flex items-center justify-center">
                                    {{ $btn['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>

                    {{-- CTA Secundário Circular (Scroll) --}}
                    <div class="mt-16 hidden lg:flex items-center gap-4 text-gray-500 hover:text-white transition-colors cursor-pointer" onclick="document.getElementById('about')?.scrollIntoView({behavior: 'smooth'})">
                        <div class="w-12 h-12 rounded-full border border-gray-700 flex items-center justify-center animate-bounce">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                        </div>
                        <span class="text-sm font-medium uppercase tracking-widest">Saiba Mais</span>
                    </div>
                </div>

                {{-- Coluna 2: Imagem Destaque --}}
                <div class="relative flex justify-center items-center z-10 order-1 lg:order-2">
                    {{-- Glow sutil atrás da imagem --}}
                    <div class="absolute w-[80%] h-[80%] bg-white/5 rounded-full blur-[100px] -z-10"></div>
                    
                    @if($bgPath)
                        <img src="{{ $bgPath }}" 
                             alt="Premium Destaque" 
                             class="w-full max-w-[500px] lg:max-w-[600px] h-auto object-cover rounded-3xl shadow-[0_30px_60px_rgba(0,0,0,0.5)] border border-white/10">
                    @else
                        {{-- Placeholder visual --}}
                        <div class="w-full max-w-[500px] aspect-[4/5] rounded-3xl bg-gray-800/50 border border-gray-700 shadow-2xl flex items-center justify-center backdrop-blur-sm">
                            <span class="text-gray-500 font-medium">Imagem Principal</span>
                        </div>
                    @endif
                </div>

            </div>
        </section>
        {{-- HERO 08: Split Circular Clean --}}
        @elseif($style === 'hero_08')
        <section id="hero" class="relative min-h-[90vh] lg:min-h-screen bg-[#FDFDFD] flex items-center overflow-hidden py-24 lg:py-0">
            {{-- Padrão geométrico sutil de fundo --}}
            <div class="absolute inset-0 z-0" style="background-image: radial-gradient(#E5E7EB 1px, transparent 1px); background-size: 32px 32px; opacity: 0.5;"></div>
            
            <div class="container mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center relative z-10">
                
                {{-- Coluna 1: Conteúdo Principal --}}
                <div class="flex flex-col items-center text-center lg:items-start lg:text-left animate-fade-in-up order-2 lg:order-1 mt-10 lg:mt-0">
                    @if(data_get($hero->custom_texts, 'badge'))
                        <span class="text-sm tracking-[0.2em] font-light text-gray-500 uppercase mb-4 md:mb-6 block">
                            {{ data_get($hero->custom_texts, 'badge') }}
                        </span>
                    @endif
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-[64px] font-serif text-gray-900 mb-6 lg:mb-8 leading-[1.1] tracking-tight max-w-[600px]">
                        {{ data_get($hero->custom_texts, 'title') ?? 'Sua Marca, Elevada à Potência Máxima.' }}
                    </h1>
                    <p class="text-lg lg:text-xl text-gray-600 mb-10 max-w-lg leading-relaxed font-light">
                        {{ data_get($hero->custom_texts, 'subtitle') ?? 'Refinamento estético e cuidado com os detalhes que o seu projeto exige.' }}
                    </p>
                    
                    <div class="w-full sm:w-auto">
                        @foreach($buttons as $index => $btn)
                            @if($index === 0)
                                <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                   class="bg-gray-900 text-white px-10 py-4 lg:py-5 rounded-xl lg:rounded-2xl text-base lg:text-lg font-medium shadow-xl hover:shadow-2xl hover:bg-black hover:-translate-y-1 transition-all duration-300 w-full sm:w-auto text-center flex items-center justify-center gap-2">
                                    {{ $btn['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Coluna 2: Imagem Circular + Miniatura --}}
                <div class="relative flex justify-center items-center order-1 lg:order-2">
                    {{-- Círculo de fundo decorativo --}}
                    <div class="absolute w-[110%] aspect-square bg-gray-100 rounded-full -z-10 translate-x-4 -translate-y-4"></div>
                    
                    @if($bgPath)
                        <img src="{{ $bgPath }}" 
                             alt="Imagem Principal" 
                             class="w-[85%] max-w-[500px] aspect-square object-cover rounded-full shadow-2xl border-8 border-white">
                    @else
                        {{-- Placeholder circular --}}
                        <div class="w-[85%] max-w-[500px] aspect-square rounded-full bg-gray-200 border-8 border-white shadow-2xl flex items-center justify-center">
                            <span class="text-gray-400 font-medium text-center px-4">Imagem Principal<br>(Circular)</span>
                        </div>
                    @endif

                    {{-- Miniaturas Sobrepostas --}}
                    @php
                        $hero08Images = data_get($hero->custom_texts, 'hero_08_images', []);
                        if (is_string($hero08Images)) {
                            $hero08Images = json_decode($hero08Images, true) ?? [];
                        }
                    @endphp

                    @if(!empty($hero08Images))
                        @foreach($hero08Images as $index => $imgPath)
                            @php
                                $positionClasses = match($index) {
                                    0 => 'absolute -bottom-4 -left-4 lg:-bottom-8 lg:-left-12 w-32 h-32 lg:w-52 lg:h-52 z-20',
                                    1 => 'absolute top-0 -right-4 lg:top-10 lg:-right-10 w-24 h-24 lg:w-40 lg:h-40 delay-100 z-10',
                                    2 => 'absolute -bottom-10 right-10 lg:-bottom-12 lg:right-16 w-28 h-28 lg:w-44 lg:h-44 delay-200 z-10',
                                    default => 'hidden',
                                };
                            @endphp
                            <div class="{{ $positionClasses }} rounded-full border-4 lg:border-[6px] border-white shadow-xl overflow-hidden animate-float">
                                <img src="{{ asset('storage/' . $imgPath) }}" alt="Miniatura {{ $index + 1 }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>
        </section>
        {{-- HERO 09: Split Overlay Trust --}}
        @elseif($style === 'hero_09')
        <section id="hero" class="relative min-h-[90vh] lg:min-h-screen bg-white flex items-center overflow-hidden pt-24 lg:pt-0">
            <div class="w-full flex flex-col lg:flex-row items-stretch min-h-[90vh] lg:min-h-screen">
                
                {{-- Coluna 1: Conteúdo Principal (Esquerda) --}}
                <div class="w-full lg:w-[45%] xl:w-[40%] flex items-center shrink-0 px-6 lg:px-12 xl:px-20 py-12 lg:py-24 relative z-20">
                    <div class="w-full max-w-[600px] mx-auto lg:mx-0 animate-fade-in-up">
                        
                        {{-- Prova Social / Badge --}}
                        @if(data_get($hero->custom_texts, 'badge'))
                            <div class="flex items-center gap-2 mb-6">
                                <div class="flex text-yellow-500 text-xl">
                                    ★★★★★
                                </div>
                                <span class="text-sm font-semibold text-gray-800 tracking-wide">
                                    {{ data_get($hero->custom_texts, 'badge') }}
                                </span>
                            </div>
                        @endif

                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-[1.15] tracking-tight">
                            {{ data_get($hero->custom_texts, 'title') ?? 'Sua Autoridade Digital Construída com Confiança.' }}
                        </h1>
                        <p class="text-lg lg:text-xl text-gray-600 mb-10 leading-relaxed font-light">
                            {{ data_get($hero->custom_texts, 'subtitle') ?? 'Estratégias comprovadas para transformar visitantes em clientes reais.' }}
                        </p>
                        
                        <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                            @foreach($buttons as $index => $btn)
                                @if($index === 0)
                                    <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                       class="bg-gray-900 text-white px-8 py-4 lg:py-5 rounded-xl text-base lg:text-lg font-medium shadow hover:bg-black transition-all duration-300 w-full sm:w-auto text-center">
                                        {{ $btn['label'] }}
                                    </a>
                                @else
                                    <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                                       class="bg-transparent border-2 border-gray-200 text-gray-900 px-8 py-4 lg:py-5 rounded-xl text-base lg:text-lg font-medium hover:bg-gray-50 hover:border-gray-300 transition-all duration-300 w-full sm:w-auto text-center">
                                        {{ $btn['label'] }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Coluna 2: Imagem Destaque com Overlay (Direita) --}}
                <div class="w-full lg:w-[55%] xl:w-[60%] relative min-h-[50vh] lg:min-h-screen flex mt-10 lg:mt-0">
                    @if($bgPath)
                        <img src="{{ $bgPath }}" 
                             alt="Imagem Principal" 
                             class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gray-100 flex items-center justify-center">
                            <span class="text-gray-400 font-medium">Imagem Destaque</span>
                        </div>
                    @endif
                    
                    {{-- Gradiente suave nas bordas para fundir imagem com conteúdo (Overlay Trust) --}}
                    <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-white via-white/40 to-transparent opacity-100 pointer-events-none w-full h-[30%] lg:h-full lg:w-[40%] bottom-0 lg:left-0"></div>
                </div>

            </div>
        </section>
        @endif
        @endif


        @if(isset($sections['about']) && $sections['about']->is_visible)
            <section id="about" class="py-24 bg-white relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                        <div class="relative group">
                            @if($sections['about']->image_path)
                                <div
                                    class="absolute -inset-4 bg-primary/20 rounded-2xl blur-lg transition duration-1000 group-hover:duration-200">
                                </div>
                                <img src="{{ asset('storage/' . $sections['about']->image_path) }}" alt="About"
                                    class="relative rounded-2xl shadow-2xl object-cover h-[500px] w-full transform transition duration-500 hover:scale-[1.02]">
                            @else
                                <div
                                    class="h-[500px] w-full bg-gray-100 rounded-2xl shadow-2xl flex items-center justify-center border border-gray-200">
                                    <span class="text-gray-400">Imagem da Profissional</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <span class="text-primary font-semibold tracking-wider uppercase text-sm mb-4 block">Sobre a
                                Clínica</span>
@php
                                $aboutTitleTag    = in_array($sections['about']->title_tag ?? 'h2', ['h1','h2','h3','h4','h5','h6']) ? ($sections['about']->title_tag ?? 'h2') : 'h2';
                                $aboutSubtitleTag = in_array($sections['about']->subtitle_tag ?? 'h3', ['h2','h3','h4','h5','h6','p']) ? ($sections['about']->subtitle_tag ?? 'h3') : 'h3';
                            @endphp
                            {!! "<{$aboutTitleTag} class='text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight'>" !!}{{ $sections['about']->title ?? 'Profissional Dedicada a Você' }}{!! "</{$aboutTitleTag}>" !!}
                            @if($sections['about']->subtitle)
                                {!! "<{$aboutSubtitleTag} class='text-xl text-gray-600 mb-8 font-light border-l-4 border-primary pl-4'>" !!}{{ $sections['about']->subtitle }}{!! "</{$aboutSubtitleTag}>" !!}
                            @endif
                            <div class="prose prose-lg text-gray-600">
                                {!! $sections['about']->body_text !!}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($services->count() > 0)
            <section id="services" class="py-24 bg-gray-50 relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-16">
                        <span class="text-primary font-semibold tracking-wider uppercase text-sm mb-4 block">Conheça
                            Nossos</span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Serviços Especializados</h2>
                        <p class="text-xl text-gray-600 font-light">Oferecemos tratamentos de estética avançada
                            desenvolvidos para resultados duradouros.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                        @foreach($services as $service)
                            <div
                                class="bg-white rounded-[2rem] overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition duration-500 transform hover:-translate-y-2 relative group flex flex-col h-full border border-gray-100">
                                @if($service->image_path)
                                    <div class="h-64 overflow-hidden relative">
                                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}"
                                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent"></div>
                                    </div>
                                @endif
                                <div
                                    class="p-8 flex-1 flex flex-col justify-between relative mt-[-10px] bg-white rounded-t-[2rem] z-10">
                                    <div>
                                        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $service->name }}</h3>
                                        <p class="text-gray-600 leading-relaxed mb-8">{{ $service->description }}</p>
                                    </div>

                                    @if($settings->whatsapp_number)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}?text=Ol%C3%A1%2C%20gostaria%20de%20saber%20mais%20sobre%20{{ urlencode($service->name) }}"
                                            target="_blank"
                                            class="inline-flex items-center text-primary font-semibold hover:text-opacity-80 transition group/link mt-auto">
                                            Agendar agora
                                            <svg class="w-5 h-5 ml-2 transition-transform transform group-hover/link:translate-x-1"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($transformations->count() > 0)
            <section id="transformations" class="py-32 bg-gray-900 text-white relative">
                <div class="absolute inset-0 overflow-hidden pointer-events-none">
                    <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-primary/10 blur-[150px] rounded-full"></div>
                    <div class="absolute bottom-0 left-0 w-1/2 h-1/2 bg-primary/10 blur-[150px] rounded-full"></div>
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="text-center max-w-3xl mx-auto mb-20">
                        <span class="text-primary font-semibold tracking-wider uppercase text-sm mb-4 block">Resultados
                            Reais</span>
                        <h2 class="text-4xl md:text-5xl font-bold mb-4">Antes e Depois</h2>
                        <p class="text-xl text-gray-400 font-light">Acompanhe algumas das incríveis transformações que
                            proporcionamos com nossos tratamentos.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-12">
                        @foreach($transformations as $transformation)
                            <div
                                class="bg-gray-800/80 rounded-3xl p-8 shadow-2xl border border-gray-700/50 backdrop-blur-xl hover:border-primary/50 transition-colors duration-300">
                                <div class="grid grid-cols-2 gap-3 mb-8 relative">
                                    @if($transformation->before_image_path)
                                        <div class="relative rounded-2xl overflow-hidden group shadow-lg">
                                            <img src="{{ asset('storage/' . $transformation->before_image_path) }}"
                                                class="w-full h-72 object-cover transform transition duration-500 group-hover:scale-105">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/40 to-transparent flex items-end p-5">
                                                <span
                                                    class="bg-gray-800/80 backdrop-blur border border-gray-700 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm">Antes</span>
                                            </div>
                                        </div>
                                    @endif
                                    @if($transformation->after_image_path)
                                        <div class="relative rounded-2xl overflow-hidden group shadow-lg">
                                            <img src="{{ asset('storage/' . $transformation->after_image_path) }}"
                                                class="w-full h-72 object-cover transform transition duration-500 group-hover:scale-105">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/40 to-transparent flex items-end p-5">
                                                <span
                                                    class="bg-primary shadow-lg shadow-primary/30 text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">Depois</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <h3 class="text-2xl font-bold mb-3 tracking-tight">{{ $transformation->procedure_title }}</h3>
                                <p class="text-gray-400 leading-relaxed font-light">{{ $transformation->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if(isset($sections['testimonials']) && $sections['testimonials']->is_visible)
            <section id="testimonials" class="py-24 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-16">
                        <span class="text-primary font-semibold tracking-wider uppercase text-sm mb-4 block">O Que
                            Dizem</span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                            {{ $sections['testimonials']->title ?? 'Depoimentos' }}</h2>
                        @if($sections['testimonials']->subtitle)
                            <p class="text-xl text-gray-600 font-light">{{ $sections['testimonials']->subtitle }}</p>
                        @endif
                    </div>
                    @if($sections['testimonials']->body_text)
                        <div class="prose prose-lg max-w-none text-gray-600 text-center">
                            {!! $sections['testimonials']->body_text !!}
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            @foreach([
                                    ['name' => 'Cliente Satisfeita', 'text' => 'Atendimento incrível! Os resultados superaram todas as minhas expectativas.'],
                                    ['name' => 'Ana Paula', 'text' => 'Profissionalismo e dedicação em cada detalhe. Me sinto renovada!'],
                                    ['name' => 'Mariana S.', 'text' => 'Ambiente aconchegante e procedimentos de altíssima qualidade.'],
                                ] as $t)



                                                            <div class="bg-gray-50 rounded-2xl p-8 shadow-sm border border-gray-100">
                                    <div class="flex mb-4">
                                        @for($i = 0; $i < 5; $i++)
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 mb-6 italic">"{{ $t['text'] }}"</p>
                                    <p class="font-semibold text-gray-900">{{ $t['name'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if(isset($sections['contact']) && $sections['contact']->is_visible)

                                   <section id="contact" class="py-24 bg-gray-50">

                                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                        <span class="text-primary font-semibold tracking-wider uppercase text-sm mb-4 block">Fale Conosco</span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $sections['contact']->title ?? 'Entre em Contato' }}</h2>
                        @if($sections['contact']->subtitle)
                            <p class="text-xl text-gray-600 font-light">{{ $sections['contact']->subtitle }}</p>
                        @endif
                </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-6">
                            @if($sections['contact']->body_text)
                                <div class="prose prose-lg text-gray-600">{!! $sections['contact']->body_text !!}</div>
                            @endif
                            @if($settings->whatsapp_number)



                                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-3 btn-primary px-8 py-4 rounded-full text-lg font-semibold shadow-xl">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    Chamar no WhatsApp
                                </a>
                            @endif

                                                   </div>
                        @if($sections['contact']->image_path)
                            <div class="rounded-2xl overflow-hidden shadow-2xl">
                                <img src="{{ asset('storage/' . $sections['contact']->image_path) }}" alt="Localização" class="w-full h-80 object-cover">
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

    </main>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        @if($settings->logo_path)
            <img class="h-12 w-auto mx-auto mb-6 brightness-0 invert"
                src="{{ asset('storage/' . $settings->logo_path) }}" alt="{{ $settings->site_name }}">
        @else
                <h2 class="text-2xl font-bold mb-6">{{ $settings->site_name }}</h2>
            @endif
            <p class="text-gray-400 mb-6">Realçando a sua beleza natural com excelência e cuidado.</p>
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} {{ $settings->site_name }}. Todos os direitos
                reservados.</p>
        </div>
    </footer>

</body>

</html>