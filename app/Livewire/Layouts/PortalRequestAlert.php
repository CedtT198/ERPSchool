<?php

namespace App\Livewire\Layouts;

use App\Models\PortalRequest;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Tell school staff when a family sends a new request.
 *
 * The component polls while a school page is open. It refreshes the unread
 * counter in the sidebar and opens a pop-up when a request arrived since the
 * last time this session was told.
 */
class PortalRequestAlert extends Component
{
    /**
     * Check for new requests.
     */
    public function check(): void
    {
        if (!$this->enabled()) {
            return;
        }

        $key = 'portal_requests.notified_id.'.current_school_id();
        $newestId = (int) PortalRequest::query()->inSchool()->max('id');
        $notifiedId = session($key);

        // The first check of a session only sets the baseline, so opening a page
        // never announces requests the person can already see in the sidebar.
        if ($notifiedId === null) {
            session([$key => $newestId]);
        } elseif ($newestId > (int) $notifiedId) {
            $arrived = PortalRequest::query()
                ->inSchool()
                ->open()
                ->where('id', '>', (int) $notifiedId)
                ->with(['studentRecord.user:id,name', 'requestedBy:id,name'])
                ->latest('id')
                ->get();

            session([$key => $newestId]);

            if ($arrived->isNotEmpty()) {
                $latest = $arrived->first();

                $this->dispatch(
                    'portal-request-arrived',
                    count: $arrived->count(),
                    subject: $latest->subject,
                    student: $latest->studentRecord?->user?->name,
                    family: $latest->requestedBy?->name,
                    url: route('portal-requests.index'),
                );
            }
        }

        $this->dispatch(
            'portal-requests-counted',
            count: PortalRequest::query()->inSchool()->open()->count(),
        );
    }

    public function render(): View
    {
        return view('livewire.layouts.portal-request-alert', [
            'enabled' => $this->enabled(),
        ]);
    }

    /**
     * Check if the person works the school's request inbox.
     */
    private function enabled(): bool
    {
        $user = auth()->user();

        return $user !== null
            && current_school() !== null
            && !$user->isPortalOnly()
            && $user->can('read portal request');
    }
}
