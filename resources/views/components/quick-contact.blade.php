@props(['title', 'description', 'submit', 'serviceOptions' => null, 'defaultMessage' => null])

{{-- Short contact form: once per page, because the fields use their names as ids.
     With service options the visitor picks one. Without them, the page sets data-services and data-notes
     on the form, and the message becomes optional because the page already knows what they want. --}}
<form data-quick-contact data-url="{{ route('contact.store') }}" data-default-message="{{ $defaultMessage }}"
      data-csrf-error="{{ __('form.error.csrf') }}" data-network-error="{{ __('form.error.network') }}" data-generic-error="{{ __('form.error.generic') }}"
      {{ $attributes->class('p-6 lg:p-8 rounded-2xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 shadow-xl shadow-primary/5 text-left') }}>
    <div data-fields>
        <h2 class="text-2xl font-heading font-bold text-gray-900 dark:text-white">{{ $title }}</h2>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ $description }}</p>

        <div class="mt-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="name" :label="__('form.field.name')" :required="true" maxlength="100" autocomplete="name" />
                <x-form-input name="email" :label="__('form.field.email')" type="email" :required="true" maxlength="200" autocomplete="email" />
            </div>

            @if($serviceOptions)
                <div>
                    <x-form-label for="service" :required="true">{{ __('contact.quick.service_label') }}</x-form-label>
                    <select id="service" name="service" required class="form-control">
                        <option value="">{{ __('contact.quick.service_placeholder') }}</option>
                        @foreach($serviceOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <x-form-textarea name="message" rows="3" maxlength="2000"
                :label="$defaultMessage ? __('contact.quick.notes_label') : __('contact.quick.message_label')"
                :required="! $defaultMessage" :optional="(bool) $defaultMessage"
                :placeholder="__('contact.quick.message_placeholder')" />

            {{-- Honeypot: invisible to people, so only bots fill it in. --}}
            <div class="hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>
        </div>

        <p data-error role="alert" class="hidden mt-4 text-sm font-medium text-red-700 dark:text-red-300"></p>

        <button type="submit" class="mt-6 btn btn-primary btn-shimmer w-full">{{ $submit }}</button>
    </div>

    <div data-success role="status" class="hidden py-6 text-center">
        <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="text-xl font-heading font-bold text-gray-900 dark:text-white">{{ __('form.success.title') }}</h2>
        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ __('form.success.message') }}</p>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('[data-quick-contact]');
        const field = name => form.elements.namedItem(name);
        const error = form.querySelector('[data-error]');
        const button = form.querySelector('button[type="submit"]');

        function showError(message) {
            error.textContent = message;
            error.classList.remove('hidden');
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            error.classList.add('hidden');
            button.disabled = true;

            try {
                const response = await fetch(form.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        services: field('service') ? [field('service').value] : (form.dataset.services || '').split(','),
                        name: field('name').value.trim(),
                        email: field('email').value.trim(),
                        message: field('message').value.trim() || form.dataset.defaultMessage,
                        tech_notes: (form.dataset.notes || '').slice(0, 1000),
                        website: field('website').value,
                    }),
                });

                if (response.status === 419) {
                    showError(form.dataset.csrfError);
                    return;
                }

                const result = await response.json();

                if (response.ok && result.ok) {
                    form.querySelector('[data-fields]').classList.add('hidden');
                    form.querySelector('[data-success]').classList.remove('hidden');
                    return;
                }

                showError(result.errors ? Object.values(result.errors).flat().join(' ') : result.message || form.dataset.genericError);
            } catch (e) {
                showError(form.dataset.networkError);
            } finally {
                button.disabled = false;
            }
        });
    });
</script>
