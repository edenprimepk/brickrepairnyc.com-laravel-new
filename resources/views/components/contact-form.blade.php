@php
    $site = config('site');
    $source = $source ?? 'contact_page';
    $submitLabel = $submitLabel ?? 'Request my free estimate';
@endphp

<div id="custom-form" class="scroll-mt-28">
    @if (session('success'))
        <div role="status"
            class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-600/25 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            @include('components.icon', ['name' => 'check', 'class' => 'mt-0.5 h-4 w-4 shrink-0'])
            <span>{{ session('success') }}</span>
        </div>
    @elseif (session('error'))
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            Please check the highlighted fields and try again.
        </div>
    @endif

    <form method="post" action="{{ route('contact.submit') }}" class="space-y-4" data-np-ajax="false">
        @csrf
        <input type="hidden" name="redirect_url" value="{{ url()->current() }}">
        <input type="hidden" name="{{ $source }}" value="1">

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="first_name" class="field-label">First name</label>
                <input type="text" name="first_name" id="first_name" class="field" required
                    autocomplete="given-name" placeholder="Jane" value="{{ old('first_name') }}">
                @error('first_name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="last_name" class="field-label">Last name</label>
                <input type="text" name="last_name" id="last_name" class="field" required
                    autocomplete="family-name" placeholder="Doe" value="{{ old('last_name') }}">
                @error('last_name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="email" class="field-label">Email address</label>
                <input type="email" name="email" id="email" class="field" required autocomplete="email"
                    placeholder="you@example.com" value="{{ old('email') }}">
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="phone" class="field-label">Phone number</label>
                <input type="tel" name="phone" id="phone" class="field" required autocomplete="tel"
                    placeholder="(646) 555-0134" value="{{ old('phone') }}">
                @error('phone')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="zip" class="field-label">ZIP code</label>
                <input type="text" name="zip" id="zip" class="field" required autocomplete="postal-code"
                    inputmode="numeric" placeholder="10475" value="{{ old('zip') }}">
                @error('zip')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="service" class="field-label">Service needed</label>
                <select name="service" id="service" required
                    class="field appearance-none bg-[length:16px] bg-[right_1rem_center] bg-no-repeat pr-10"
                    style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23746A61' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E&quot;)">
                    <option value="" disabled {{ old('service') ? '' : 'selected' }}>Select a service</option>
                    @foreach ($site['services'] as $option)
                        <option value="{{ $option['title'] }}" {{ old('service') === $option['title'] ? 'selected' : '' }}>
                            {{ $option['title'] }}</option>
                    @endforeach
                    <option value="Not sure, please advise" {{ old('service') === 'Not sure, please advise' ? 'selected' : '' }}>Not
                        sure, please advise</option>
                </select>
                @error('service')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div>
            <label for="message" class="field-label">What's going on with the brickwork?</label>
            <textarea name="message" id="message" rows="4" class="field" required
                placeholder="Cracked mortar on the front facade, water coming through the bedroom wall…">{{ old('message') }}</textarea>
            @error('message')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="agree" class="flex cursor-pointer items-start gap-3 text-sm text-coal-600">
                <input type="checkbox" name="agree" id="agree" required {{ old('agree') ? 'checked' : '' }}
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-paper-300 accent-gold-600">
                <span>I accept the <a href="/terms-of-use" target="_blank" rel="noopener"
                        class="font-medium text-gold-700 underline underline-offset-2">Terms of Use</a> and agree to be
                    contacted about my request.</span>
            </label>
            @error('agree')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full !py-4">
            {{ $submitLabel }}
            @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
        </button>
    </form>
</div>
