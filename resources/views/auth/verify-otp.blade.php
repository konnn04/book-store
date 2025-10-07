@extends('layouts.customer')

@section('title', 'Verify OTP')

@section('content')
    <div class="mb-4 text-sm text-gray-600">
        We've sent an OTP code to your phone. Please enter it below to verify.
    </div>

    @if (session('success'))
        <div class="mb-4 text-sm text-green-600">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('customer.verify-otp') }}">
        @csrf

        <!-- OTP Code -->
        <div>
            <label for="otp" class="block text-sm font-medium text-gray-700">OTP Code</label>
            <input id="otp" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="text" name="otp" value="{{ old('otp') }}" required autofocus placeholder="123456" maxlength="6" />
            @error('otp')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
            @error('error')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('customer.login') }}">
                Resend OTP
            </a>

            <button type="submit" class="ml-3 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Verify OTP
            </button>
        </div>
    </form>
@endsection
