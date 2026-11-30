@extends('layouts.public')

@section('title', page_content('contact.meta_title', 'Contact – Geomatop | Expert en Géomatique aux Comores'))
@section('meta_description', page_content('contact.meta_description', 'Contactez Geomatop – Leader en cartographie, SIG et analyse spatiale aux Comores. Solutions géospatiales professionnelles pour vos projets.'))

@push('styles')
<style>
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
    .animate-float { animation: float 3s ease-in-out infinite; }
    
    .gradient-text {
        background: linear-gradient(135deg, #3B82F6 0%, #4F46E5 50%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .hover-lift {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .hover-lift:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.2);
    }
    
    .contact-input:focus {
        transform: scale(1.01);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    
    .success-flash {
        animation: successPulse 0.6s ease-in-out;
    }
    
    @keyframes successPulse {
        0% { transform: scale(0.95); opacity: 0; }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')

{{-- HERO SECTION --}}
<section class="relative py-20 lg:py-32 overflow-hidden" :class="darkMode ? 'bg-slate-900' : 'bg-slate-50'">
    {{-- Particules animées --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-gradient-to-r from-blue-400/15 to-violet-400/15 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-gradient-to-r from-indigo-400/10 to-blue-400/10 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-60 h-60 rounded-full bg-gradient-to-r from-violet-400/8 to-indigo-400/8 animate-float" style="animation-delay: 1s;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-20 items-start">
        
        {{-- COLONNE GAUCHE --}}
        <div class="space-y-10 animate-fadeInUp">
            
            {{-- Breadcrumb --}}
            <nav class="text-sm">
                <ul class="flex items-center space-x-2" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">
                            {{ page_content('contact.breadcrumb_home', 'Accueil') }}
                        </a>
                    </li>
                    <li class="before:content-['/'] before:mx-2">{{ page_content('contact.breadcrumb_current', 'Contact') }}</li>
                </ul>
            </nav>

            <div class="space-y-6">
                {{-- Badge --}}
                <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold"
                     :class="darkMode ? 'bg-blue-900/40 text-blue-300 ring-1 ring-blue-700/50' : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200'">
                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                    {{ page_content('contact.hero.badge', 'Nous sommes disponibles 24/7') }}
                </div>
                
                {{-- Titre --}}
                <h1 class="text-5xl lg:text-6xl font-bold leading-tight" :class="darkMode ? 'text-white' : 'text-slate-900'">
                    {!! page_content('contact.hero.title', 'Parlons de votre <span class="gradient-text">territoire</span>') !!}
                </h1>
                
                {{-- Description --}}
                <p class="text-xl max-w-2xl leading-relaxed" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                    {!! page_content('contact.hero.description', '<strong>Geomatop</strong> accompagne les institutions, entreprises et projets de développement aux <span class="text-blue-600 dark:text-blue-400 font-semibold">Comores</span> dans leurs besoins en cartographie, SIG et analyse spatiale de <strong>haute précision</strong>.') !!}
                </p>
            </div>

            {{-- COORDONNÉES --}}
            <div class="grid md:grid-cols-2 gap-5">
                {{-- Localisation --}}
                <div class="group p-5 rounded-2xl border hover-lift"
                     :class="darkMode ? 'bg-slate-800/60 border-slate-700/50 hover:bg-slate-800' : 'bg-white border-slate-200 hover:border-blue-200'">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-11 h-11 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center text-blue-600 dark:text-blue-400 group-hover:scale-110 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm" :class="darkMode ? 'text-slate-100' : 'text-slate-900'">{{ page_content('contact.card_location.title', 'Localisation') }}</p>
                            <p class="text-xs mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('contact.card_location.value', 'Union des Comores') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="group p-5 rounded-2xl border hover-lift"
                     :class="darkMode ? 'bg-slate-800/60 border-slate-700/50 hover:bg-slate-800' : 'bg-white border-slate-200 hover:border-emerald-200'">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-11 h-11 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm" :class="darkMode ? 'text-slate-100' : 'text-slate-900'">{{ page_content('contact.card_email.title', 'Email') }}</p>
                            <a href="mailto:{{ page_content('contact.card_email.value', 'contact@geomatop.com') }}"
                               class="text-xs mt-0.5 hover:underline" :class="darkMode ? 'text-blue-400' : 'text-blue-600'">
                                {{ page_content('contact.card_email.value', 'contact@geomatop.com') }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Téléphone --}}
                <div class="group p-5 rounded-2xl border hover-lift"
                     :class="darkMode ? 'bg-slate-800/60 border-slate-700/50 hover:bg-slate-800' : 'bg-white border-slate-200 hover:border-violet-200'">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-11 h-11 bg-violet-100 dark:bg-violet-900/30 rounded-xl flex items-center justify-center text-violet-600 dark:text-violet-400 group-hover:scale-110 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm" :class="darkMode ? 'text-slate-100' : 'text-slate-900'">{{ page_content('contact.card_phone.title', 'Téléphone') }}</p>
                            <a href="tel:{{ str_replace([' ', '-'], '', page_content('contact.card_phone.value', '+269 34 12 345')) }}"
                               class="text-xs mt-0.5 hover:underline" :class="darkMode ? 'text-blue-400' : 'text-blue-600'">
                                {{ page_content('contact.card_phone.value', '+269 34 12 345') }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Horaires --}}
                <div class="group p-5 rounded-2xl border hover-lift"
                     :class="darkMode ? 'bg-slate-800/60 border-slate-700/50 hover:bg-slate-800' : 'bg-white border-slate-200 hover:border-amber-200'">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-11 h-11 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center text-amber-600 dark:text-amber-400 group-hover:scale-110 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-sm" :class="darkMode ? 'text-slate-100' : 'text-slate-900'">{{ page_content('contact.card_hours.title', 'Horaires') }}</p>
                            <p class="text-xs mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">{{ page_content('contact.card_hours.value', 'Lun-Ven: 8h-17h') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARTE INTERACTIVE --}}
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/15 to-violet-500/15 rounded-3xl blur-xl group-hover:blur-2xl transition-all duration-500"></div>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border"
                     :class="darkMode ? 'border-slate-700/50' : 'border-slate-200'">
                    <iframe
                        class="w-full h-72 grayscale hover:grayscale-0 transition-all duration-700"
                        src="{{ page_content('contact.map.url', 'https://maps.google.com/maps?q=Moroni,Comores&t=&z=12&ie=UTF8&iwloc=&output=embed') }}"
                        loading="lazy"
                        title="{{ page_content('contact.map.iframe_title', 'Localisation Geomatop aux Comores') }}">
                    </iframe>
                    <div class="absolute top-3 left-3 px-3 py-1.5 rounded-full shadow-lg text-sm font-medium"
                         :class="darkMode ? 'bg-slate-900/90 text-slate-100' : 'bg-white/90 text-slate-800'">
                        {{ page_content('contact.map.location_text', '📍 Moroni, Comores') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- COLONNE DROITE : FORMULAIRE --}}
        <div class="animate-fadeInUp" style="animation-delay: 0.2s;">
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/8 to-violet-500/8 rounded-3xl blur-2xl"></div>
                
                <div class="relative rounded-3xl shadow-2xl p-8 lg:p-10 border"
                     :class="darkMode ? 'bg-slate-900 border-slate-700/50' : 'bg-white border-slate-200'">
                    
                    {{-- Header formulaire --}}
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold mb-2" :class="darkMode ? 'text-white' : 'text-slate-900'">
                            {{ page_content('contact.form.title', 'Démarrons votre projet') }}
                        </h2>
                        <p :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                            {!! page_content('contact.form.subtitle', 'Réponse garantie sous <strong>24h ouvrées</strong>') !!}
                        </p>
                    </div>

                    {{-- Message de succès --}}
                    @if(session('success'))
                        <div class="mb-6 px-5 py-4 rounded-2xl success-flash border"
                             :class="darkMode ? 'bg-emerald-900/30 border-emerald-700/50 text-emerald-300' : 'bg-emerald-50 border-emerald-200 text-emerald-700'">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ session('success') ?: page_content('contact.form.success_message', '✓ Votre message a été envoyé avec succès ! Nous vous répondrons dans les 24h.') }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" enctype="multipart/form-data"
                          class="space-y-5" id="contactForm"
                          x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="form_time" value="{{ time() }}">
                        <input type="hidden" name="user_agent" value="" id="userAgent">

                        {{-- Nom complet --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ page_content('contact.form.field_name_label', 'Nom complet') }} *
                                </span>
                            </label>
                            <input type="text" name="nom" required
                                class="w-full px-4 py-3.5 rounded-xl border-2 focus:ring-0 focus:outline-none transition-all duration-300 contact-input"
                                :class="darkMode ? 'border-slate-700 bg-slate-800 text-slate-100 placeholder-slate-500 focus:border-blue-500' : 'border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white'"
                                placeholder="{{ page_content('contact.form.field_name_placeholder', 'Votre nom et prénom') }}"
                                value="{{ old('nom') }}">
                            @error('nom')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ page_content('contact.form.field_email_label', 'Email professionnel') }} *
                                </span>
                            </label>
                            <input type="email" name="email" required
                                class="w-full px-4 py-3.5 rounded-xl border-2 focus:ring-0 focus:outline-none transition-all duration-300 contact-input"
                                :class="darkMode ? 'border-slate-700 bg-slate-800 text-slate-100 placeholder-slate-500 focus:border-blue-500' : 'border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white'"
                                placeholder="{{ page_content('contact.form.field_email_placeholder', 'votre.email@entreprise.com') }}"
                                value="{{ old('email') }}">
                            @error('email')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Téléphone --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ page_content('contact.form.field_phone_label', 'Téléphone') }}
                                </span>
                            </label>
                            <input type="tel" name="telephone"
                                class="w-full px-4 py-3.5 rounded-xl border-2 focus:ring-0 focus:outline-none transition-all duration-300 contact-input"
                                :class="darkMode ? 'border-slate-700 bg-slate-800 text-slate-100 placeholder-slate-500 focus:border-blue-500' : 'border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white'"
                                placeholder="{{ page_content('contact.form.field_phone_placeholder', '+269 XX XX XXX') }}"
                                value="{{ old('telephone') }}">
                            @error('telephone')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Type de projet --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    {{ page_content('contact.form.field_project_label', 'Type de projet') }} *
                                </span>
                            </label>
                            <select name="type_projet" required
                                class="w-full px-4 py-3.5 rounded-xl border-2 focus:ring-0 focus:outline-none transition-all duration-300 contact-input"
                                :class="darkMode ? 'border-slate-700 bg-slate-800 text-slate-100 focus:border-blue-500' : 'border-slate-200 bg-slate-50 text-slate-900 focus:border-blue-500 focus:bg-white'">
                                <option value="">{{ page_content('contact.form.field_project_placeholder', 'Sélectionnez votre besoin') }}</option>
                                <option value="cartographie" {{ old('type_projet') == 'cartographie' ? 'selected' : '' }}>{{ page_content('contact.form.project_type_1', 'Cartographie & Topographie') }}</option>
                                <option value="sig" {{ old('type_projet') == 'sig' ? 'selected' : '' }}>{{ page_content('contact.form.project_type_2', 'Système d\'Information Géographique (SIG)') }}</option>
                                <option value="analyse" {{ old('type_projet') == 'analyse' ? 'selected' : '' }}>{{ page_content('contact.form.project_type_3', 'Analyse spatiale') }}</option>
                                <option value="formation" {{ old('type_projet') == 'formation' ? 'selected' : '' }}>{{ page_content('contact.form.project_type_4', 'Formation & Accompagnement') }}</option>
                                <option value="consultation" {{ old('type_projet') == 'consultation' ? 'selected' : '' }}>{{ page_content('contact.form.project_type_5', 'Consultation gratuite') }}</option>
                                <option value="autre" {{ old('type_projet') == 'autre' ? 'selected' : '' }}>{{ page_content('contact.form.project_type_6', 'Autre projet') }}</option>
                            </select>
                            @error('type_projet')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Sujet --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    {{ page_content('contact.form.field_subject_label', 'Sujet du projet') }} *
                                </span>
                            </label>
                            <input type="text" name="sujet" required
                                class="w-full px-4 py-3.5 rounded-xl border-2 focus:ring-0 focus:outline-none transition-all duration-300 contact-input"
                                :class="darkMode ? 'border-slate-700 bg-slate-800 text-slate-100 placeholder-slate-500 focus:border-blue-500' : 'border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white'"
                                placeholder="{{ page_content('contact.form.field_subject_placeholder', 'Résumez votre projet en quelques mots') }}"
                                value="{{ old('sujet') }}">
                            @error('sujet')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Message --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    {{ page_content('contact.form.field_message_label', 'Décrivez votre projet') }} *
                                </span>
                            </label>
                            <textarea name="message" rows="5" required
                                class="w-full px-4 py-3.5 rounded-xl border-2 focus:ring-0 focus:outline-none transition-all duration-300 contact-input resize-none"
                                :class="darkMode ? 'border-slate-700 bg-slate-800 text-slate-100 placeholder-slate-500 focus:border-blue-500' : 'border-slate-200 bg-slate-50 text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:bg-white'"
                                placeholder="{{ page_content('contact.form.field_message_placeholder', 'Décrivez en détail votre projet, vos objectifs, votre échéance...') }}"
                                maxlength="1000" id="messageTextarea">{{ old('message') }}</textarea>
                            <div class="mt-1 text-xs text-right" :class="darkMode ? 'text-slate-500' : 'text-slate-400'" id="charCount">0/1000 caractères</div>
                            @error('message')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Pièce jointe --}}
                        <div>
                            <label class="block text-sm font-semibold mb-2" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    {{ page_content('contact.form.field_attachment_label', 'Pièce jointe') }}
                                    <span class="text-xs ml-2" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                                        {{ page_content('contact.form.field_attachment_hint', '(Optionnel)') }}
                                    </span>
                                </span>
                            </label>
                            <div class="relative">
                                <input type="file" name="piece_jointe" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                    id="fileInput" accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx">
                                <div class="border-2 border-dashed rounded-xl px-6 py-6 text-center transition-colors" id="dropZone"
                                     :class="darkMode ? 'border-slate-600 hover:border-blue-500' : 'border-slate-300 hover:border-blue-400'">
                                    <svg class="w-7 h-7 mx-auto mb-2" :class="darkMode ? 'text-slate-500' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="text-sm mb-1" id="fileText" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                        {!! page_content('contact.form.field_attachment_text', '<span class="font-semibold text-blue-600 dark:text-blue-400">Cliquez pour parcourir</span> ou glissez un fichier') !!}
                                    </p>
                                    <p class="text-xs" :class="darkMode ? 'text-slate-600' : 'text-slate-400'">
                                        {{ page_content('contact.form.field_attachment_formats', 'PDF, DOC, Images (max 10 Mo)') }}
                                    </p>
                                </div>
                            </div>
                            @error('piece_jointe')<p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- RGPD --}}
                        <div class="flex items-start">
                            <input type="checkbox" name="consent_rgpd" id="consent" required
                                class="mt-1 w-4 h-4 text-blue-600 rounded focus:ring-blue-500 border-slate-300 dark:border-slate-600 dark:bg-slate-800">
                            <label for="consent" class="ml-3 text-sm" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                {{ page_content('contact.form.consent_text', 'J\'accepte que mes données soient collectées et traitées pour répondre à ma demande.') }}
                                <a href="{{ page_content('contact.form.privacy_link_url', '#') }}"
                                   class="hover:underline" :class="darkMode ? 'text-blue-400' : 'text-blue-600'">
                                    {{ page_content('contact.form.privacy_link_text', 'Politique de confidentialité') }}
                                </a>
                            </label>
                        </div>

                        {{-- Bouton envoi --}}
                        <button type="submit"
                            class="group relative w-full overflow-hidden px-8 py-4 bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 hover:from-blue-800 hover:via-indigo-800 hover:to-violet-800 text-white font-semibold rounded-full shadow-xl hover:shadow-2xl hover:shadow-blue-900/30 transform hover:scale-105 transition-all duration-300">
                            <span class="relative flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                <span id="submitButtonText">{{ page_content('contact.form.submit_button_text', 'Envoyer ma demande') }}</span>
                            </span>
                        </button>

                        <p class="text-center text-xs" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">
                            {{ page_content('contact.form.security_text', '🔒 Vos données sont sécurisées et confidentielles') }}
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION CONFIANCE --}}
<section class="py-20" :class="darkMode ? 'bg-slate-800' : 'bg-white'">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-3xl lg:text-4xl font-bold mb-4" :class="darkMode ? 'text-white' : 'text-slate-900'">
                {!! page_content('contact.trust.title', 'Pourquoi choisir <span class="gradient-text">Geomatop</span> ?') !!}
            </h2>
            <p class="max-w-2xl mx-auto" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                {{ page_content('contact.trust.description', 'Une expertise reconnue au service de votre développement territorial') }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="rounded-2xl p-8 shadow-lg hover:shadow-xl transition border"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('contact.trust.advantage1.title', 'Expertise locale') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('contact.trust.advantage1.description', 'Une connaissance approfondie du territoire comorien et de ses spécificités géographiques.') }}</p>
            </div>

            <div class="rounded-2xl p-8 shadow-lg hover:shadow-xl transition border"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('contact.trust.advantage2.title', 'Technologies avancées') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('contact.trust.advantage2.description', 'Équipements GPS/GNSS RTK, drones professionnels et logiciels SIG dernière génération.') }}</p>
            </div>

            <div class="rounded-2xl p-8 shadow-lg hover:shadow-xl transition border"
                 :class="darkMode ? 'bg-slate-900 border-slate-700/60' : 'bg-slate-50 border-slate-200'">
                <div class="w-14 h-14 bg-violet-100 dark:bg-violet-900/30 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3" :class="darkMode ? 'text-white' : 'text-slate-900'">{{ page_content('contact.trust.advantage3.title', 'Support dédié') }}</h3>
                <p :class="darkMode ? 'text-slate-300' : 'text-slate-600'">{{ page_content('contact.trust.advantage3.description', 'Accompagnement personnalisé et support technique continu tout au long de votre projet.') }}</p>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('userAgent').value = navigator.userAgent;
        
        const textarea = document.getElementById('messageTextarea');
        const charCount = document.getElementById('charCount');
        if (textarea && charCount) {
            textarea.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = `${length}/1000 caractères`;
                charCount.classList.toggle('text-amber-500', length > 900);
            });
            charCount.textContent = `${textarea.value.length}/1000 caractères`;
        }
        
        const fileInput = document.getElementById('fileInput');
        const fileText = document.getElementById('fileText');
        const dropZone = document.getElementById('dropZone');
        if (fileInput && fileText) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const fileName = this.files[0].name;
                    const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2);
                    fileText.innerHTML = `<span class="font-semibold text-emerald-600 dark:text-emerald-400">✓ ${fileName}</span><br><span class="text-xs">(${fileSize} Mo)</span>`;
                    dropZone.classList.add('border-emerald-400');
                }
            });
            ['dragenter','dragover','dragleave','drop'].forEach(e => dropZone.addEventListener(e, ev => { ev.preventDefault(); ev.stopPropagation(); }));
            ['dragenter','dragover'].forEach(e => dropZone.addEventListener(e, () => dropZone.classList.add('border-blue-500')));
            ['dragleave','drop'].forEach(e => dropZone.addEventListener(e, () => dropZone.classList.remove('border-blue-500')));
            dropZone.addEventListener('drop', function(e) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
        
        const form = document.getElementById('contactForm');
        const submitButtonText = document.getElementById('submitButtonText');
        if (form && submitButtonText) {
            form.addEventListener('submit', function() {
                const button = form.querySelector('button[type="submit"]');
                submitButtonText.innerHTML = `<svg class="animate-spin w-5 h-5 mr-2 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>{{ page_content('contact.form.submit_button_loading', 'Envoi en cours...') }}`;
                button.disabled = true;
            });
        }
    });
</script>
@endpush
