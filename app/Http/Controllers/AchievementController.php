<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Notifications\Notification;

class AchievementController extends Controller
{
        public function printAll()
        {

            // Use with('stakeholder') to prevent 'N+1' database queries
            // Then group the results by the stakeholder's name
            $groupedAchievements = Achievement::with('stakeholder')
                ->get()
                ->groupBy(fn($item) => $item->stakeholder->name ?? 'Other');

            if ($groupedAchievements->isNotEmpty()) {
                $pdf = Pdf::loadView('achievements', [
                    'groupedAchievements' => $groupedAchievements,
                    'printDate' => now('Africa/Kigali')->format('d-m-Y H:i'),
                ]);

                $pdf->setPaper('a4', 'portrait');
                
                // Note: Using ':' in filenames can fail on Windows (D: drive), 
                // changed to '_' for safer saving.
                $filename = "achievements-" . date('d-m-Y-H_i') . ".pdf";
                
                return $pdf->stream($filename);
            // $achievements = Achievement::with('stakeholder')->get();

            // if ($achievements) {
            //     $pdf = Pdf::loadView('achievements', [
            //         'achievements' => $achievements,
            //     ]);

            //     $pdf->setPaper('a4', 'portrait');
            //     $filename = "achievements-" . date('d-m-Y-H:i') . ".pdf";
            //     return $pdf->stream($filename);
            // }

            Notification::make()
                ->title('Achievements Not Found')
                ->danger()
                ->send();
            return redirect()->back();
        }
    }

    public function printAchievement($id) 
    {
        $achievement = Achievement::with('stakeholder')->find($id);

        if ($achievement) {
            $pdf = Pdf::loadView('achievement_print', [
                'achievement' => $achievement,
                'printDate' => now('Africa/Kigali')->format('d/m/Y H:i'),
            ]);

            $pdf->setPaper('a4', 'portrait');
            return $pdf->stream("achievement-{$achievement->id}.pdf");
        }

        Notification::make()
            ->title('Achievement Not Found')
            ->danger()
            ->send();
        return redirect()->back();
    }
}
