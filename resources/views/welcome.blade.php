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
                    {{ $hero->title ?? 'Transforme sua Presença Digital' }}
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 mb-12 max-w-2xl mx-auto font-light leading-relaxed">
                    {{ $hero->subtitle ?? 'Landing pages estratégicas e rápidas.' }}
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
        <section id="hero" class="relative min-h-[90vh] bg-white flex items-center overflow-hidden">
            <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 py-20 items-center">
                <div class="animate-fade-in-up">
                    <h1 class="text-5xl md:text-7xl font-bold text-gray-900 mb-8 leading-tight">
                        {{ $hero->title ?? 'Landing Pages que Convertem' }}
                    </h1>
                    <p class="text-xl text-gray-600 mb-12 max-w-xl">
                        {{ $hero->subtitle ?? 'Foco em performance e acessibilidade.' }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @foreach($buttons as $btn)
                            <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                               class="{{ $btn['style'] === 'primary' ? 'btn-primary' : 'border-2 border-gray-900 text-gray-900 !bg-transparent hover:bg-gray-900 hover:text-white' }} px-8 py-4 rounded-full text-lg font-bold shadow-lg transition transform hover:-translate-y-1">
                                {{ $btn['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="relative lg:block">
                    @if($bgPath)
                        <img src="{{ $bgPath }}" class="w-full h-auto rounded-3xl shadow-2xl transform lg:rotate-2 hover:rotate-0 transition duration-500" alt="Hero">
                    @endif
                    @if($overlay)
                        <img src="{{ $overlay }}" class="absolute -bottom-10 -left-10 w-48 h-auto drop-shadow-2xl animate-float lg:block hidden">
                    @endif
                </div>
            </div>
        </section>

        {{-- HERO 03: Minimal Clean --}}
        @elseif($style === 'hero_03')
        <section id="hero" class="min-h-[80vh] flex flex-col items-center justify-center bg-gray-50 text-center px-6">
            <div class="max-w-4xl mx-auto space-y-10 animate-fade-in">
                <h1 class="text-6xl md:text-8xl font-black text-gray-900 tracking-tight">
                    {{ $hero->title ?? 'Menos Ruído. Mais Conversão.' }}
                </h1>
                <p class="text-2xl text-gray-500 font-light max-w-2xl mx-auto">
                    {{ $hero->subtitle ?? 'Estética refinada e foco total em resultado.' }}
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
        <section id="hero" class="relative min-h-screen flex items-end justify-start overflow-hidden bg-black p-10 lg:p-20">
            @if($bgPath)
                <img src="{{ $bgPath }}" class="absolute inset-0 w-full h-full object-cover opacity-70" alt="Hero">
            @endif
            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
            
            <div class="relative z-20 max-w-3xl animate-fade-in-up">
                <h1 class="text-5xl md:text-7xl font-light text-white mb-8 leading-tight italic">
                    {{ $hero->title ?? 'Cada Detalhe Comunica Valor' }}
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-10 font-light max-w-xl">
                    {{ $hero->subtitle ?? 'Construímos experiências digitais que transmitem credibilidade.' }}
                </p>
                <div>
                    @foreach($buttons as $btn)
                        <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                           class="border-b-2 border-white text-white text-2xl font-bold py-2 hover:border-primary transition">
                            {{ $btn['label'] }} →
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- HERO 05: Moderno com Ícones --}}
        @elseif($style === 'hero_05')
        <section id="hero" class="relative min-h-[95vh] flex items-center justify-center bg-gray-900 overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary/20 blur-[120px] rounded-full -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary/20 blur-[120px] rounded-full -ml-48 -mb-48"></div>
            
            <div class="container mx-auto px-6 text-center z-10 animate-fade-in">
                <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-primary uppercase bg-primary/10 rounded-full">
                    Sua Melhor Escolha
                </span>
                <h1 class="text-5xl md:text-8xl font-black text-white mb-8 tracking-tighter leading-none">
                    {{ $hero->title ?? 'Pronto para o Próximo Nível?' }}
                </h1>
                <p class="text-xl md:text-2xl text-gray-400 mb-12 max-w-3xl mx-auto">
                    {{ $hero->subtitle ?? 'Desenvolvedores com foco em experiência.' }}
                </p>
                <div class="flex flex-wrap justify-center gap-6">
                    @foreach($buttons as $btn)
                        <a href="{{ $btn['url'] }}" target="{{ $btn['target'] ?? '_self' }}"
                           class="{{ $btn['style'] === 'primary' ? 'bg-white text-gray-900' : 'border border-gray-700 text-white !bg-transparent hover:bg-gray-800' }} px-8 py-4 rounded-2xl text-lg font-bold shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-3">
                            @if($btn['icon'])
                                <span class="text-2xl">{{ $btn['icon'] }}</span>
                            @endif
                            <span>{{ $btn['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @if($bgPath)
                <div class="absolute inset-0 z-0 opacity-10">
                    <img src="{{ $bgPath }}" class="w-full h-full object-cover">
                </div>
            @endif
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