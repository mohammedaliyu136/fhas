@extends('layouts.admin')

@section('content')
    <div class="space-y-6 max-w-4xl">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Payment Gateway Configuration</h1>
            <p class="text-sm text-muted-foreground">Configure your preferred payment options and API credentials.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md text-sm flex items-center gap-2">
                <i data-lucide="check-circle" class="h-4 w-4"></i>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update-payments') }}" method="POST" class="space-y-8">
            @csrf
            @method('PATCH')

            <!-- Gateway Activation Grid -->
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Mock Gateway -->
                <div class="rounded-xl border bg-card p-6 shadow-sm transition-all hover:shadow-md border-primary/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-gray-100 p-3 rounded-lg">
                            <i data-lucide="test-tube-2" class="h-6 w-6 text-gray-600"></i>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="mock_active" value="1" class="sr-only peer" {{ $settings['mock_active'] == '1' ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    <h3 class="font-bold text-lg">Mock Gateway</h3>
                    <p class="text-xs text-muted-foreground mt-1">Simulate instant payments for testing purposes.</p>
                </div>

                <!-- Paystack -->
                <div class="rounded-xl border bg-card p-6 shadow-sm transition-all hover:shadow-md border-[#011B33]/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-[#011B33]/5 p-3 rounded-lg">
                            <i data-lucide="zap" class="h-6 w-6 text-[#011B33]"></i>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="paystack_active" value="1" class="sr-only peer" {{ $settings['paystack_active'] == '1' ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#011B33]"></div>
                        </label>
                    </div>
                    <h3 class="font-bold text-lg">Paystack</h3>
                    <p class="text-xs text-muted-foreground mt-1">Accept payments via cards, banks, and USSD.</p>
                </div>

                <!-- Flutterwave -->
                <div class="rounded-xl border bg-card p-6 shadow-sm transition-all hover:shadow-md border-[#F5A623]/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="bg-[#F5A623]/5 p-3 rounded-lg">
                            <i data-lucide="waves" class="h-6 w-6 text-[#F5A623]"></i>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="flutterwave_active" value="1" class="sr-only peer" {{ $settings['flutterwave_active'] == '1' ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#F5A623]"></div>
                        </label>
                    </div>
                    <h3 class="font-bold text-lg">Flutterwave</h3>
                    <p class="text-xs text-muted-foreground mt-1">Global payments for businesses in Africa.</p>
                </div>
            </div>

            <!-- Credentials Section -->
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Paystack Config -->
                <div class="rounded-xl border bg-card shadow-sm border-[#011B33]/10 overflow-hidden">
                    <div class="px-6 py-4 bg-[#011B33]/5 border-b border-[#011B33]/10">
                        <h3 class="font-bold">Paystack Credentials</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="space-y-2">
                            <label for="paystack_public_key" class="text-sm font-semibold">Public Key</label>
                            <input type="text" name="paystack_public_key" id="paystack_public_key" value="{{ $settings['paystack_public_key'] }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#011B33]/20" placeholder="pk_test_...">
                        </div>

                        <div class="space-y-2">
                            <label for="paystack_secret_key" class="text-sm font-semibold">Secret Key</label>
                            <input type="password" name="paystack_secret_key" id="paystack_secret_key" value="{{ $settings['paystack_secret_key'] }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#011B33]/20" placeholder="sk_test_...">
                        </div>
                    </div>
                </div>

                <!-- Flutterwave Config -->
                <div class="rounded-xl border bg-card shadow-sm border-[#F5A623]/10 overflow-hidden">
                    <div class="px-6 py-4 bg-[#F5A623]/5 border-b border-[#F5A623]/10">
                        <h3 class="font-bold">Flutterwave Credentials</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="space-y-2">
                            <label for="flutterwave_public_key" class="text-sm font-semibold">Public Key</label>
                            <input type="text" name="flutterwave_public_key" id="flutterwave_public_key" value="{{ $settings['flutterwave_public_key'] }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5A623]/20" placeholder="FLWPUBK_TEST-...">
                        </div>

                        <div class="space-y-2">
                            <label for="flutterwave_secret_key" class="text-sm font-semibold">Secret Key</label>
                            <input type="password" name="flutterwave_secret_key" id="flutterwave_secret_key" value="{{ $settings['flutterwave_secret_key'] }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5A623]/20" placeholder="FLWSECK_TEST-...">
                        </div>

                        <div class="space-y-2">
                            <label for="flutterwave_encryption_key" class="text-sm font-semibold">Encryption Key</label>
                            <input type="password" name="flutterwave_encryption_key" id="flutterwave_encryption_key" value="{{ $settings['flutterwave_encryption_key'] }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5A623]/20" placeholder="FLWSECK-...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="inline-flex items-center justify-center rounded-lg text-sm font-bold transition-all focus:ring-2 focus:ring-offset-2 bg-primary text-primary-foreground hover:bg-primary/90 h-11 px-8 shadow-sm">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i> Save All Settings
                </button>
            </div>
        </form>
    </div>
@endsection
