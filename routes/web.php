<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\JobOpportunityController;
use App\Http\Controllers\JournalistProfilesController;
use App\Livewire\About;
use App\Livewire\Achievements;
use App\Livewire\Community;
use App\Livewire\DataStatistics;
use App\Livewire\Documents;
use App\Livewire\FeaturedMedia;
use App\Livewire\HomePage;
use App\Livewire\JobOpportunities;
use App\Livewire\MediaAssociation;
use App\Livewire\MediaDirectory;
use App\Livewire\MediaEvents;
use App\Livewire\Newsroom;
use App\Livewire\OnlineMedia;
use App\Livewire\OverView;
use App\Livewire\PrintMedia;
use App\Livewire\RadioStations;
use App\Livewire\SingleEvent;
use App\Livewire\SingleJobOpportunity;
use App\Livewire\Televisions;
use App\Livewire\UpcomingEvents;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Navigation routes starts
Route::get('/', HomePage::class)->name('home');
Route::get('/overview', OverView::class)->name('overview');
Route::get('/about', About::class)->name('about');
Route::get('/achievements', Achievements::class)->name('achievements');
Route::get('/media-directory', MediaDirectory::class)->name('media-directory');
Route::get('/televisions', Televisions::class)->name('televisions');
Route::get('/radio-stations', RadioStations::class)->name('radio-stations');
Route::get('/online-medias', OnlineMedia::class)->name('online-medias');
Route::get('/print-media', PrintMedia::class)->name('print-media');
Route::get('/documents', Documents::class)->name('documents');
Route::get('/data-statistics', DataStatistics::class)->name('data-statistics');
Route::get('/newsroom', Newsroom::class)->name('newsroom');
Route::get('/community', Community::class)->name('community');
Route::get('/media-events', MediaEvents::class)->name('media-events');
Route::get('/opportunities', JobOpportunities::class)->name('opportunities');

// Navigation routes ends
Route::get('/media-associations', MediaAssociation::class)->name('media-associations');
Route::get('/featured-media', FeaturedMedia::class)->name('featured-media');
Route::get('/upcoming-events', UpcomingEvents::class)->name('upcoming-events');
Route::get('/single-event/{event:slug}', SingleEvent::class)->name('single-event');
Route::get('/single-opportunity/{opportunity:slug}', SingleJobOpportunity::class)
    ->name('single-opportunity');
/////

// Achievement Routes
Route::get('/achievements/{id}', [AchievementController::class, 'printAchievement'])
    ->name('PRINT.ACHIEVEMENT')
    ->middleware('auth');

Route::get('/print-all-achievements', [AchievementController::class, 'printAll'])
    ->name('PRINT.ALL.ACHIEVEMENT');

// Document Routes
Route::get('/documents/{id}', [DocumentController::class, 'printDocument'])
    ->name('PRINT.DOCUMENT');

// Journalist Profile Routes
Route::get('/journalist/{id}', [JournalistProfilesController::class, 'printJournalist'])
    ->name('PRINT.JOURNALIST');

// All Journalist Profiles Print
Route::get('/journalists', [JournalistProfilesController::class, 'printAllJournalists'])
    ->name('PRINT.ALL.JOURNALISTS');

// JOB Routes
Route::get('/jobs/{id}', [JobOpportunityController::class, 'printJob'])
    ->name('PRINT.JOB');

Route::get('/download-job-attachment/{path}', function ($path) {
    // 1. Check the 'private' disk specifically
    if (!Storage::disk('private')->exists($path)) {
        abort(404, 'File not found.');
    }

    // 2. Return the file as a download (this bypasses web server blocks)
    return Storage::disk('private')->download($path);
})->where('path', '.*')->name('job.attachment.download')->middleware('auth');


// Job routes ends here
// secure achievement evidence document download route starts here
Route::get('/secure-document/{path}', function ($path) {
    // 1. Check if user is logged in
    if (!auth()->check()) {
        abort(403, 'Unauthorized access.');
    }

    // 2. Check if file exists in the private disk
    if (!Storage::disk('private')->exists("evidence-documents/{$path}")) {
        abort(404);
    }

    // 3. Serve the file directly
    return Storage::disk('private')->response("evidence-documents/{$path}");
})->where('path', '.*')->name('secure.document');
// secure achievement evidence document download route ends here

// job files route starts here
Route::get('/download-job-attachment/{path}', function ($path) {
    if (!Storage::disk('private')->exists($path)) {
        abort(404, 'File not found at: ' . $path);
    }

    // 2. Stream the download
    return Storage::disk('private')->download($path);
})
->where('path', '.*')
->name('job.attachment.download')
->middleware('auth');
// job files route starts here

