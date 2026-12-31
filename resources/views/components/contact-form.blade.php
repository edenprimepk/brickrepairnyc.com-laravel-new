@php
    $site = config('site');
    $variant = $variant ?? 'light';
    $dark = $variant === 'dark';
    $source = $source ?? 'contact_page';
    $submitLabel = $submitLabel ?? 'Request my free estimate';

    $field = $dark ? 'field-dark' : 'field';
    $label = $dark ? 'field-label-dark' : 'field-label';
    $error = $dark ? 'field-error-dark' : 'field-error';
    $muted = $dark ? 'text-white/60' : 'text-ink-500';
    $link = $dark ? 'text-amber-400 underline underline-offset-2' : 'text-clay-600 underline underline-offset-2';
@endphp

<div id="custom-form" class="scroll-mt-28">
    @if (session('success'))
        <div role="status"
            class="mb-5 flex items-start gap-3 rounded-lg border {{ $dark ? 'border-amber-400/40 bg-amber-400/10 text-amber-100' : 'border-emerald-600/25 bg-emerald-50 text-emerald-800' }} px-4 py-3 text-sm">
            @include('components.icon', ['name' => 'check', 'class' => 'mt-0.5 h-4 w-4 shrink-0'])
            <span>{{ session('success') }}</span>
        </div>
    @elseif (session('error'))
        <div role="alert"
            class="mb-5 rounded-lg border {{ $dark ? 'border-clay-400/50 bg-clay-500/15 text-clay-100' : 'border-clay-500/30 bg-clay-100 text-clay-700' }} px-4 py-3 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert"
            class="mb-5 rounded-lg border {{ $dark ? 'border-clay-400/50 bg-clay-500/15 text-clay-100' : 'border-clay-500/30 bg-clay-100 text-clay-700' }} px-4 py-3 text-sm">
            Please check the highlighted fields and try again.
        </div>
    @endif

    <form method="post" action="{{ route('contact.submit') }}" class="space-y-4" data-np-ajax="false">
        @csrf
        <input type="hidden" name="redirect_url" value="{{ url()->current() }}">
        <input type="hidden" name="{{ $source }}" value="1">

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="first_name" class="{{ $label }}">First name</label>
                <input type="text" name="first_name" id="first_name" class="{{ $field }}" required
                    autocomplete="given-name" placeholder="Jane" value="{{ old('first_name') }}">
                @error('first_name')
                    <span class="{{ $error }}">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="last_name" class="{{ $label }}">Last name</label>
                <input type="text" name="last_name" id="last_name" class="{{ $field }}" required
                    autocomplete="family-name" placeholder="Doe" value="{{ old('last_name') }}">
                @error('last_name')
                    <span class="{{ $error }}">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="email" class="{{ $label }}">Email address</label>
                <input type="email" name="email" id="email" class="{{ $field }}" required autocomplete="email"
                    placeholder="you@example.com" value="{{ old('email') }}">
                @error('email')
                    <span class="{{ $error }}">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="phone" class="{{ $label }}">Phone number</label>
                <input type="tel" name="phone" id="phone" class="{{ $field }}" required autocomplete="tel"
                    placeholder="(646) 555-0134" value="{{ old('phone') }}">
                @error('phone')
                    <span class="{{ $error }}">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="zip" class="{{ $label }}">ZIP code</label>
                <input type="text" name="zip" id="zip" class="{{ $field }}" required autocomplete="postal-code"
                    inputmode="numeric" placeholder="10475" value="{{ old('zip') }}">
                @error('zip')
                    <span class="{{ $error }}">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="service" class="{{ $label }}">Service needed</label>
                <select name="service" id="service" required
                    class="{{ $field }} appearance-none bg-[length:16px] bg-[right_1rem_center] bg-no-repeat pr-10"
                    style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236E6156' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E&quot;)">
                    <option value="" disabled {{ old('service') ? '' : 'selected' }}>Select a service</option>
                    @foreach ($site['services'] as $option)
                        <option value="{{ $option['title'] }}" {{ old('service') === $option['title'] ? 'selected' : '' }}>
                            {{ $option['title'] }}</option>
                    @endforeach
                    <option value="Not sure, please advise" {{ old('service') === 'Not sure, please advise' ? 'selected' : '' }}>Not
                        sure, please advise</option>
                </select>
                @error('service')
                    <span class="{{ $error }}">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div>
            <label for="message" class="{{ $label }}">What's going on with the brickwork?</label>
            <textarea name="message" id="message" rows="4" class="{{ $field }}" required
                placeholder="Cracked mortar on the front facade, water coming through the bedroom wall…">{{ old('message') }}</textarea>
            @error('message')
                <span class="{{ $error }}">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="agree" class="flex cursor-pointer items-start gap-3 text-sm {{ $muted }}">
                <input type="checkbox" name="agree" id="agree" required {{ old('agree') ? 'checked' : '' }}
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-stoneish-300 text-amber-500 focus:ring-amber-500">
                <span>I accept the <a href="/terms-of-use" target="_blank" rel="noopener"
                        class="{{ $link }}">Terms of Use</a> and agree to be contacted about my request.</span>
            </label>
            @error('agree')
                <span class="{{ $error }}">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="{{ $dark ? 'btn-primary' : 'btn-clay' }} w-full">
            {{ $submitLabel }}
            @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
        </button>

        <p class="flex items-center justify-center gap-2 text-xs {{ $muted }}">
            @include('components.icon', ['name' => 'shield', 'class' => 'h-3.5 w-3.5'])
            No obligation. We usually book the visit within a day.
        </p>
    </form>
</div>
