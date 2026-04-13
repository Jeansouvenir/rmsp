<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function printDocument($id)
    {
        // Fetch the document by ID
        $document = Document::with('user')->findOrFail($id);

        if($document) {
            // Generate PDF using a view (you can customize this view as needed)
            // $pdf = Pdf::loadView('documents.pdf', ['document' => $document]);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('documents', [
                'document' => $document,
                'printDate' => now('Africa/Kigali')->format('d-m-Y H:i'),
            ]);

            $filename = "document-{$document->id}-" . now()->format('d-m-Y') . ".pdf";

            return $pdf->stream($filename);
        }

        Notification::make()
            ->title('Document Not Found')
            ->danger()
            ->send();
        return redirect()->back();
    }
}
