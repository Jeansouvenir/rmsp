<?php

namespace App\Http\Controllers;

use App\Models\JobOpportunity;
use Filament\Notifications\Notification;

class JobOpportunityController extends Controller
{
    public function printJob($id) {
        // Fetch the document by ID
        $job = JobOpportunity::with('stakeholder')->findOrFail($id);

        if($job) {
            // Generate PDF using a view (you can customize this view as needed)
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('jobs', [
                'job' => $job,
                'printDate' => now('Africa/Kigali')->format('d-m-Y H:i'),
            ]);

            $filename = "job-{$job->id}-" . now()->format('d-m-Y') . ".pdf";

            return $pdf->stream($filename);
        }

        Notification::make()
            ->title('Document Not Found')
            ->danger()
            ->send();
        return redirect()->back();
    }
}
