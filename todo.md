TODO Tommorrow: 

->Revise all tables, check if all database migration files are ready,
 add more or remove tables if needed.

->Make posts functionality and it's resources done??????
===============================================================

Install filament shield plugin for permissions and access.(DONE)

Activity log plugin

<!-- Add post table
    ->tag
    ->categories
    ->relate it to user(posted_by)

add events table
    ->tag
    ->category
    ->relate it to user(posted_by) -->

CREATE DATABASES:

add opportunities table(for Jobs Listings.)

1. JOB Category table
    ->id
    ->title(Full Time, Contract, Internship, Part-time, Volunteer)
    ->softdeletes
    ->timestamps

2. Job tag Table
    ->id
    ->title
    ->softdeletes
    ->timestamps

3. Jobs
    ->id
    ->title
    ->position
    ->number_of_positions(ex: 2)
    ->description
    ->attachment
    ->posted_by(stakeholders table)
    ->job_category(Job category table)
    ->location
    ->posted_on
    ->expire_at
    ->softdeletes
    ->timestamps


use this plugin for media gallery management: https://filamentphp.com/plugins/filament-spatie-media-library

use this video for activity logs: https://www.youtube.com/watch?v=k8Agas9yiL4