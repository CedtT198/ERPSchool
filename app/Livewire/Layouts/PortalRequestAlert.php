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

        // A session that was never told about anything starts from zero, so the
        // requests already waiting are announced once when the person arrives.
        $notifiedId = (int) session($key, 0);

        if ($newestId > $notifiedId) {
            $arrived = PortalRequest::query()
                ->inSchool()
                ->open()
                ->where('id', '>', $notifiedId)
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
