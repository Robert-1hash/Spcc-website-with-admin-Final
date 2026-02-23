@extends('layouts.breadcrumbs')

@section('title', 'Contacts')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Contact</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Contact</span>
@endsection


@section('content')
    <div class="bg-white min-h-screen pb-16 sm:pb-24 lg:pb-32">
        <x-sub-page-header title="CONTACTS" />
        
        <div class="contacts-page-container">
            {{-- Contact Cards Grid --}}
            <div class="contacts-grid">
                
                {{-- Registrar's Office --}}
                <div class="contact-card">
                    <div class="contact-card-header">
                        <h3 class="font-poppins contact-card-title">Registrar's Office</h3>
                    </div>
                    <div class="contact-card-body space-y-3 sm:space-y-4">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="contact-icon text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins contact-text font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins contact-text text-gray-600 break-words">@spcc.edu.ph</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="contact-icon text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="font-poppins contact-text font-semibold text-gray-700">Cellphone Number:</span>
                            </div>
                            <p class="font-poppins contact-text text-gray-600">0999 228 1095</p>
                        </div>
                    </div>
                </div>

                {{-- Payment concerns --}}
                <div class="contact-card">
                    <div class="contact-card-header">
                        <h3 class="font-poppins contact-card-title">Payment concerns</h3>
                    </div>
                    <div class="contact-card-body space-y-3 sm:space-y-4">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="contact-icon text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins contact-text font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins contact-text text-gray-600 break-words">accountingoffice@spcc.edu.ph</p>
                        </div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="contact-icon text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <span class="font-poppins contact-text font-semibold text-gray-700">Cellphone Number:</span>
                            </div>
                            <p class="font-poppins contact-text text-gray-600">0999 228 1094</p>
                        </div>
                    </div>
                </div>

                {{-- General Inquiries --}}
                <div class="contact-card">
                    <div class="contact-card-header">
                        <h3 class="font-poppins contact-card-title">General Inquiries</h3>
                    </div>
                    <div class="contact-card-body contact-card-body--stretch">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="contact-icon text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins contact-text font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins contact-text text-gray-600 break-words">cares@spcc.edu.ph</p>
                        </div>
                    </div>
                </div>

                {{-- Student Portal and ID Concerns --}}
                <div class="contact-card">
                    <div class="contact-card-header">
                        <h3 class="font-poppins contact-card-title">Student Portal and ID Concerns</h3>
                    </div>
                    <div class="contact-card-body contact-card-body--stretch">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="contact-icon text-gray-700 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <span class="font-poppins contact-text font-semibold text-gray-700">Email:</span>
                            </div>
                            <p class="font-poppins contact-text text-gray-600 break-words">studentportal@spcc.edu.ph</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<style>
    /* ─────────────────────────────────────────────
       CONTAINER
       Widens to use more of the screen on 24-inch
       while staying comfortable on 14-inch (1366px)
    ───────────────────────────────────────────── */
    .contacts-page-container {
        width: 90%;
        /* min ~700px on 14", grows to ~1400px on 24" */
        max-width: clamp(700px, 88vw, 1400px);
        margin-left: auto;
        margin-right: auto;
        padding-top:    clamp(1.5rem, 2.5vw, 3rem);
        padding-bottom: clamp(1.5rem, 2.5vw, 3rem);
    }

    /* ─────────────────────────────────────────────
       2-COLUMN GRID
       Always 2 columns above ~560px, matching the
       original screenshot layout
    ───────────────────────────────────────────── */
    .contacts-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: clamp(1rem, 1.8vw, 1.75rem);
        margin-bottom: clamp(1.25rem, 2vw, 2rem);
    }

    /* Stack to 1 column only on very small screens */
    @media (max-width: 560px) {
        .contacts-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ─────────────────────────────────────────────
       CARD SHELL
       Uses flex-column so body can stretch to fill
       remaining height — keeps bottom 2 cards the
       same visual weight as the top 2
    ───────────────────────────────────────────── */
    .contact-card {
        display: flex;
        flex-direction: column;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,.08);
        transition: box-shadow .2s ease, transform .2s ease;
    }
    .contact-card:hover {
        box-shadow: 0 6px 18px rgba(0,0,0,.13);
        transform: translateY(-2px);
    }

    /* ─────────────────────────────────────────────
       CARD HEADER — dark navy strip
    ───────────────────────────────────────────── */
    .contact-card-header {
        background: #0a1628;
        color: #fff;
        text-align: center;
        /* fluid vertical padding: 0.875rem → 1.5rem */
        padding: clamp(0.875rem, 1.2vw, 1.5rem)
                 clamp(1rem,    2vw,   2rem);
    }

    /* ── Title fluid: 0.9rem → 1.125rem ── */
    .contact-card-title {
        font-size: clamp(0.9rem, 0.5vw + 0.6rem, 1.125rem);
        font-weight: 500;
        margin: 0;
    }

    /* ─────────────────────────────────────────────
       CARD BODY — grey area
    ───────────────────────────────────────────── */
    .contact-card-body {
        background: #D9D9D9;
        /* fluid padding: 1rem → 2.5rem */
        padding: clamp(1rem, 2vw, 2.5rem);
    }

    /* Bottom 2 cards (single-row content) stretch
       their body to match the top 2 card height */
    .contact-card-body--stretch {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* ── Icon fluid: 14px → 18px ── */
    .contact-icon {
        width:  clamp(0.875rem, 0.5vw + 0.5rem, 1.125rem);
        height: clamp(0.875rem, 0.5vw + 0.5rem, 1.125rem);
    }

    /* ── Label + value text fluid: 0.8125rem → 1.0625rem ── */
    .contact-text {
        font-size: clamp(0.8125rem, 0.5vw + 0.5rem, 1.0625rem);
    }
</style>

@endsection