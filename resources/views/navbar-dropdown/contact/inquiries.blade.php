@extends('layouts.breadcrumbs')

@section('title', 'Contacts')

@section('breadcrumbs')
<a href="/" class="hover:text-blue-600">🏠 Home</a>
    <span class="px-[1px]">></span>
    <span class="text-gray-800">Contact</span>
    <span class="px-[1px]">></span>
    <span class="text-gray-800 font-semibold">Inquiries</span>
@endsection

@section('content')
    <div class="bg-white min-h-screen">
        <x-sub-page-header title="INQUIRIES" />

        <div class="inq-page">

            {{-- ── Contact Section ───────────────────────────────── --}}
            <div class="inq-contact-grid">

                {{-- Left: Form --}}
                <div class="inq-form-col">
                    <form action="#" method="POST" class="inq-form">
                        @csrf

                        <div class="inq-field">
                            <label for="name" class="inq-label">NAME</label>
                            <input type="text" id="name" name="name"
                                   placeholder="Your name"
                                   class="inq-input" required>
                        </div>

                        <div class="inq-field">
                            <label for="email" class="inq-label">EMAIL</label>
                            <input type="email" id="email" name="email"
                                   placeholder="Your email"
                                   class="inq-input" required>
                        </div>

                        <div class="inq-field">
                            <label for="message" class="inq-label">MESSAGE</label>
                            <textarea id="message" name="message" rows="6"
                                      placeholder="Your Message"
                                      class="inq-input inq-textarea" required></textarea>
                        </div>

                        <button type="submit" class="inq-submit">Send</button>
                    </form>
                </div>

                {{-- Right: Image + Text --}}
                <div class="inq-right-col">
                    <div class="inq-image-wrap">
                        <img src="/images/contact/contact1.png"
                             alt="Customer Service Representative"
                             class="inq-image"
                             onerror="this.closest('.inq-image-wrap').style.display='none'">
                    </div>

                    <div class="inq-blurb">
                        <h2 class="inq-blurb-title">Let's talk about everything!</h2>
                        <p class="inq-blurb-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce accumsan
                            tellus ut venenatis. Morbi sit enim ac malesuada nec odio interdum sed
                            facilisis libero varius. Integer sem erat, maximus eui tellus, gravida
                            maximus erat suscipit ultricies. Curabitur erat nisi, suscipit sed
                            egestas a, placerat sed augue. Nullam risus turpis lacus in faucibus.
                        </p>
                    </div>
                </div>

            </div>{{-- /inq-contact-grid --}}

            {{-- ── FAQ Section ────────────────────────────────────── --}}
            <div class="inq-faq-wrap">
                @php
                $enrollmentFaqs = [
                    ['title' => 'What documents do I need for enrollment?',
                     'answer' => 'You need a filled-up application form, report card with LRN, good moral certificate, PSA birth certificate, 2x2 ID pictures, and a long brown envelope.'],
                    ['title' => 'When is the enrollment period?',
                     'answer' => 'Enrollment period typically runs from March to June for the upcoming school year. Please check our announcements for specific dates.'],
                    ['title' => 'Can I enroll online?',
                     'answer' => 'Yes! You can register online through our enrollment portal. After registration, you will need to submit the required documents.'],
                    ['title' => 'What are the payment options?',
                     'answer' => 'We accept cash, check, and online payments. Installment plans are also available for qualified students.'],
                    ['title' => 'How do I know if I am accepted?',
                     'answer' => 'You will receive an email confirmation and acceptance letter within 3-5 business days after submitting your complete requirements.'],
                ];
                @endphp

                <x-faq-section :questions="$enrollmentFaqs" helpLink="/contact" helpButtonText="Contact Us">
                    Need assistance with your enrollment? Our admissions team is here to help you through every step of the process.
                </x-faq-section>
            </div>

        </div>{{-- /inq-page --}}
    </div>

    <script>
    (function () {
        'use strict';
        function initFAQ() {
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach((item, index) => {
                const toggle  = item.querySelector('.faq-toggle');
                const content = item.querySelector('.faq-content');
                const icon    = item.querySelector('.faq-icon');

                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isOpen = content.style.display === 'block';
                    faqItems.forEach(o => {
                        o.querySelector('.faq-content').style.display = 'none';
                        o.querySelector('.faq-icon').style.transform   = 'rotate(0deg)';
                    });
                    if (!isOpen) {
                        content.style.display = 'block';
                        icon.style.transform  = 'rotate(45deg)';
                    }
                });

                item.addEventListener('mouseenter', () => {
                    item.style.backgroundColor = '#f9fafb';
                    item.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,.1),0 2px 4px -1px rgba(0,0,0,.06)';
                    faqItems.forEach((o, i) => { if (i !== index) o.style.opacity = '0.5'; });
                });
                item.addEventListener('mouseleave', () => {
                    faqItems.forEach(o => {
                        o.style.backgroundColor = 'white';
                        o.style.boxShadow = '';
                        o.style.opacity = '1';
                    });
                });
            });
        }
        document.readyState === 'loading'
            ? document.addEventListener('DOMContentLoaded', initFAQ)
            : initFAQ();
    })();
    </script>

    <style>
        /* ── Variables ─────────────────────────────────────────────── */
        :root {
            --navy:        #0f2044;
            --navy-mid:    #1a3260;
            --label-color: #1a1a2e;
            --input-bg:    #ffffff;
            --input-border:#c8cdd8;
            --input-focus: #3b6fd4;
            --btn-bg:      #1a3260;
            --btn-hover:   #0f2044;
            --body-text:   #4a5568;
            --font:        'Poppins', sans-serif;

            /* fluid spacing that grows from 14" → 24" */
            --page-px:     clamp(16px, 4vw, 80px);
            --page-py:     clamp(20px, 4vh, 64px);
            --gap:         clamp(24px, 4vw, 72px);
        }

        /* ── Page wrapper ──────────────────────────────────────────── */
        .inq-page {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--page-py) var(--page-px) calc(var(--page-py) * 2);
            box-sizing: border-box;
        }

        /* ── Two-column contact grid ───────────────────────────────── */
        .inq-contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--gap);
            align-items: start;
            margin-bottom: clamp(32px, 6vh, 80px);
        }

        /* ── Form column ───────────────────────────────────────────── */
        .inq-form-col {
            display: flex;
            flex-direction: column;
        }
        .inq-form {
            display: flex;
            flex-direction: column;
            gap: clamp(14px, 2vh, 24px);
        }
        .inq-field {
            display: flex;
            flex-direction: column;
            gap: clamp(4px, 0.5vh, 8px);
        }
        .inq-label {
            font-family: var(--font);
            font-size: clamp(11px, 0.85vw, 15px);
            font-weight: 700;
            color: var(--label-color);
            letter-spacing: 0.06em;
        }
        .inq-input {
            font-family: var(--font);
            font-size: clamp(12px, 0.9vw, 15px);
            color: #2d3748;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 6px;
            padding: clamp(8px, 1.1vh, 14px) clamp(10px, 1vw, 16px);
            width: 100%;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .inq-input::placeholder { color: #a0aec0; }
        .inq-input:focus {
            border-color: var(--input-focus);
            box-shadow: 0 0 0 3px rgba(59, 111, 212, 0.12);
        }
        .inq-textarea {
            resize: none;
            min-height: clamp(100px, 14vh, 180px);
        }

        .inq-submit {
            font-family: var(--font);
            font-size: clamp(13px, 0.95vw, 16px);
            font-weight: 600;
            color: #ffffff;
            background: var(--btn-bg);
            border: none;
            border-radius: 6px;
            padding: clamp(10px, 1.4vh, 18px) clamp(16px, 2vw, 32px);
            cursor: pointer;
            width: 100%;
            letter-spacing: 0.03em;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        }
        .inq-submit:hover {
            background: var(--btn-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(15, 32, 68, 0.25);
        }
        .inq-submit:active { transform: translateY(0); }

        /* ── Right column ──────────────────────────────────────────── */
        .inq-right-col {
            display: flex;
            flex-direction: column;
            gap: clamp(14px, 2.5vh, 28px);
        }

        /* Image — fixed height that roughly matches the form fields above the Send button */
        .inq-image-wrap {
            flex: none;
            width: 100%;
            /* Tuned so the image stops around where the Send button ends on the left */
            height: clamp(200px, 38vh, 420px);
            border-radius: clamp(8px, 1vw, 16px);
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
            background: #e2e8f0;
        }
        .inq-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        /* Blurb text */
        .inq-blurb {}
        .inq-blurb-title {
            font-family: var(--font);
            font-size: clamp(18px, 2vw, 30px);
            font-weight: 700;
            color: var(--label-color);
            margin: 0 0 clamp(8px, 1.2vh, 16px);
            line-height: 1.25;
        }
        .inq-blurb-text {
            font-family: var(--font);
            font-size: clamp(12px, 0.85vw, 14px);
            color: var(--body-text);
            line-height: 1.7;
            margin: 0;
        }

        /* ── FAQ wrapper ───────────────────────────────────────────── */
        .inq-faq-wrap {
            max-width: 900px;
            margin: 0 auto;
        }

        /* ── Responsive ────────────────────────────────────────────── */

        /* Mid-range laptops (14"–16") — already handled by clamp(),
           but tighten gap and text a touch */
        @media (max-width: 1280px) {
            :root {
                --page-px: clamp(16px, 3.5vw, 56px);
                --gap: clamp(20px, 3.5vw, 52px);
            }
        }

        /* Large monitors (21"+) — let it breathe more */
        @media (min-width: 1600px) {
            :root {
                --page-px: clamp(60px, 5vw, 100px);
                --gap: clamp(60px, 5vw, 90px);
            }
        }

        /* Tablet — stack columns */
        @media (max-width: 900px) {
            .inq-contact-grid {
                grid-template-columns: 1fr;
                align-items: start;
            }
            .inq-image-wrap {
                height: clamp(180px, 35vw, 340px);
            }
        }

        /* Mobile */
        @media (max-width: 540px) {
            :root {
                --page-px: 16px;
                --page-py: 20px;
                --gap: 20px;
            }
            .inq-image-wrap { aspect-ratio: 4 / 3; }
            .inq-blurb-title { font-size: 18px; }
        }
    </style>

@endsection