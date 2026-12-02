<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DeenCard::query()->updateOrCreate(
            ['question_text' => 'Question 1'],
            [
                'question_text' => 'Question 1',
                'topic' => 'fiqh',
                'answer_line' => 'Answer 1',
                'age_band' => 'child',
                'points' => 3,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 1.'
            ]
        );
        \App\Models\DeenCard::query()->updateOrCreate(
            ['question_text' => 'Question 2'],
            [
                'question_text' => 'Question 2',
                'topic' => 'seerah',
                'answer_line' => 'Answer 2',
                'age_band' => 'youth',
                'points' => 7,
                'checked' => false,
                'explanation' => 'Notes for explanation on record 2.'
            ]
        );
        \App\Models\DeenCard::query()->updateOrCreate(
            ['question_text' => 'Question 3'],
            [
                'question_text' => 'Question 3',
                'topic' => 'quran',
                'answer_line' => 'Answer 3',
                'age_band' => 'adult',
                'points' => 11,
                'checked' => true,
                'explanation' => 'Notes for explanation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Deenquiz Masjid',
                'reach' => 'desk1@islamic-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Deenquiz Masjid',
                'reach' => 'desk2@islamic-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Deenquiz Masjid',
                'reach' => 'desk3@islamic-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
