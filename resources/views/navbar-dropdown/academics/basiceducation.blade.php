@extends('layouts.inner')

@section('content')
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Accountancy, Business and Management (ABM)
        </h1>

        {{-- Hero Image --}}
        <div class="relative w-full h-64 bg-gradient-to-r from-blue-900 to-blue-700 rounded-lg overflow-hidden mb-6">
            <img src="/images/abm-students.jpg" alt="ABM Students" class="w-full h-full object-cover opacity-80">
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center text-white">
                    <div class="flex items-center justify-center space-x-4">
                        <img src="/images/business-icon.png" alt="Business" class="w-12 h-12">
                        <img src="/images/accounting-icon.png" alt="Accounting" class="w-12 h-12">
                        <img src="/images/management-icon.png" alt="Management" class="w-12 h-12">
                    </div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        <p class="text-gray-700 leading-relaxed">
            ABM strand creates business-focused learning that prepares students for business-related courses in college and equips them with group of competent leaders. The fundamental essence of business accounting, corporate operations, and business administration.
        </p>
    </div>

    {{-- Career Path Section --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Career Path:</h2>
        <ul class="list-disc list-inside space-y-2 text-gray-700">
            <li>Corporate Leadership</li>
            <li>Financial management</li>
            <li>Business administration</li>
        </ul>
    </div>

    {{-- Course Subjects Section --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">
            Core Subjects for Accountancy, Business and Management
        </h2>

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Specialized Subjects --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-semibold text-lg text-gray-900 mb-3">Specialized Subjects</h3>
                <ul class="space-y-2 text-gray-700">
                    <li>• Business Marketing</li>
                    <li>• Applied Economics</li>
                    <li>• Organization and Management</li>
                    <li>• Business Finance</li>
                    <li>• Accounting Principles</li>
                    <li>• General Auditor</li>
                    <li>• Taxation</li>
                </ul>
            </div>

            {{-- Core Subjects --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="font-semibold text-lg text-gray-900 mb-3">Core Subjects</h3>
                <ul class="space-y-2 text-gray-700">
                    <li>• Fundamentals of Accountancy, Business and Management</li>
                    <li>• Business Math and Logic</li>
                    <li>• Oral Communication</li>
                    <li>• Reading and Writing</li>
                    <li>• Business Ethics</li>
                    <li>• Applied Economics</li>
                    <li>• Culminating Activity direct Responsibility</li>
                    <li>• Work Immersion</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- FAQ Section --}}
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">FREQUENTLY ASKED QUESTIONS</h2>

        <div class="space-y-4">
            {{-- Question 1 --}}
            <details class="bg-white rounded-lg shadow">
                <summary class="px-6 py-4 cursor-pointer font-medium text-gray-900 flex justify-between items-center">
                    <span>Question 1</span>
                    <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </summary>
                <div class="px-6 pb-4 text-gray-700">
                    <p>Answer to question 1 goes here...</p>
                </div>
            </details>

            {{-- Question 2 --}}
            <details class="bg-white rounded-lg shadow">
                <summary class="px-6 py-4 cursor-pointer font-medium text-gray-900 flex justify-between items-center">
                    <span>Question 2</span>
                    <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </summary>
                <div class="px-6 pb-4 text-gray-700">
                    <p>Answer to question 2 goes here...</p>
                </div>
            </details>

            {{-- Question 3 --}}
            <details class="bg-white rounded-lg shadow">
                <summary class="px-6 py-4 cursor-pointer font-medium text-gray-900 flex justify-between items-center">
                    <span>Question 3</span>
                    <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </summary>
                <div class="px-6 pb-4 text-gray-700">
                    <p>Answer to question 3 goes here...</p>
                </div>
            </details>

            {{-- Question 4 --}}
            <details class="bg-white rounded-lg shadow">
                <summary class="px-6 py-4 cursor-pointer font-medium text-gray-900 flex justify-between items-center">
                    <span>Question 4</span>
                    <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </summary>
                <div class="px-6 pb-4 text-gray-700">
                    <p>Answer to question 4 goes here...</p>
                </div>
            </details>

            {{-- Question 5 --}}
            <details class="bg-white rounded-lg shadow">
                <summary class="px-6 py-4 cursor-pointer font-medium text-gray-900 flex justify-between items-center">
                    <span>Question 5</span>
                    <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </summary>
                <div class="px-6 pb-4 text-gray-700">
                    <p>Answer to question 5 goes here...</p>
                </div>
            </details>
        </div>
    </div>

    {{-- Call to Action --}}
    <div class="bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="mb-4">
            <svg class="w-16 h-16 mx-auto text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Do you have more questions?</h3>
        <p class="text-gray-600 mb-6">
            Leave your query or your contact details and we'll be in touch with you as soon as we receive your inquiry. We promise!
        </p>
        <a href="/contact/feedback"
           class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
            Apply now
        </a>
    </div>
@endsection
