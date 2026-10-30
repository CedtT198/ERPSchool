<div @if ($enabled) wire:poll.10s.keep-alive="check" wire:init="check" @endif>
    @if ($enabled)
        <div
            x-data="{
                alert: null,
                show(detail) {
                    this.alert = detail;
                    clearTimeout(this.timer);
                    this.timer = setTimeout(() => this.alert = null, 30000);
                },
            }"
            x-on:portal-request-arrived.window="show($event.detail)"
            x-on:visibilitychange.document="if (document.visibilityState === 'visible') $wire.check()"
            class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-full max-w-sm flex-col p-0 sm:p-0"
        >
            <div
                x-cloak
                x-show="alert"
                x-transition
                role="alert"
                class="pointer-events-auto relative flex w-full gap-x-3 rounded-lg border bg-background p-4 text-foreground shadow-lg"
            >
                <div class="flex items-start pt-0.5">
                    <x-lucide-message-square class="size-4" />
                </div>
                <div class="min-w-0 flex-1 pr-6">
                    <p class="mb-1 font-medium leading-none tracking-tight"
                        x-text="alert && alert.count > 1 ? alert.count + ' new family requests' : 'New family request'"></p>
                    <p class="break-words text-sm text-muted-foreground" x-show="alert && alert.subject">
                        <span x-text="alert && alert.subject"></span>
                        <template x-if="alert && alert.student">
                            <span x-text="' · ' + alert.student"></span>
                        </template>
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground" x-show="alert && alert.family"
                        x-text="alert && alert.family ? 'From ' + alert.family : ''"></p>
                    <a x-bind:href="alert && alert.url" wire:navigate x-on:click="alert = null"
                        class="mt-3 inline-block text-sm font-medium underline underline-offset-4">View requests</a>
                </div>
                <button type="button" class="absolute right-4 top-4 rounded-sm opacity-70 transition-opacity hover:opacity-100"
                    aria-label="Dismiss notification" x-on:click="alert = null">
                    <x-lucide-x class="size-4" />
                </button>
            </div>
        </div>
    @endif
</div>
