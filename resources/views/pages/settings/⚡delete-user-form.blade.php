<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="mt-10 space-y-4 border-t border-line pt-8" aria-labelledby="delete-account-heading">
    <div>
        <h3 id="delete-account-heading" class="text-base font-semibold text-ink">{{ __('Delete account') }}</h3>
        <p class="mt-1 text-sm text-muted">{{ __('Delete your account and all of its resources') }}</p>
    </div>

    <flux:modal.trigger name="confirm-user-deletion">
        <flux:button variant="danger" data-test="delete-user-button">
            {{ __('Delete account') }}
        </flux:button>
    </flux:modal.trigger>

    <livewire:pages::settings.delete-user-modal />
</section>
