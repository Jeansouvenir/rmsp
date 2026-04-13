<?php

namespace App\Http\Controllers;

use App\Models\JournalistProfiles;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

class JournalistProfilesController extends Controller
{
    // single journalist print
    public function printJournalist($id)
    {
        // Fetch the document by ID
        $journalist = JournalistProfiles::findOrFail($id);

        if($journalist) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('journalist', [
                'journalist' => $journalist,
                'printDate' => now('Africa/Kigali')->format('d-m-Y H:i'),
            ]);

            $filename = "document-{$journalist->id}-" . now()->format('d-m-Y') . ".pdf";

            return $pdf->stream($filename);
        }

        Notification::make()
            ->title('Profile Not Found')
            ->danger()
            ->send();
        return redirect()->back();
    }

    // all journalists print
    public function printAllJournalists()
    {
        // Fetch all journalists
        $journalists = JournalistProfiles::with('mediahouses')->get()->all();

        if($journalists) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('journalists', [
                'journalists' => $journalists,
                'printDate' => now('Africa/Kigali')->format('d-m-Y H:i'),
            ]);

            $filename = "Journalists-" . date('d-m-Y-H_i') . ".pdf";

            return $pdf->stream($filename);
        }

        Notification::make()
            ->title('Profile Not Found')
            ->danger()
            ->send();
        return redirect()->back();
    }    
}
