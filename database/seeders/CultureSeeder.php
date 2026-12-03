<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A story that was offered'],
            [
                'title' => 'A story that was offered',
                'happened_on' => 'Children\'s shelf',
                'place' => 'Only public tellings',
                'summary' => 'Some stories are for children and some are kept. This desk only holds tales already published for a general reader.',
                'practice' => 'If you cannot name the teller and the people, leave the card blank.',
                'source' => 'Story ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kia ora'],
            [
                'title' => 'Kia ora',
                'happened_on' => 'A greeting',
                'place' => 'Te reo Māori',
                'summary' => 'Kia ora is a greeting. Ngā mihi are thanks. A pepeha is a formal introduction and is not a game.',
                'practice' => 'Learn a greeting. Do not perform a pepeha that is not yours.',
                'source' => 'Everyday te reo',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A Pacific hello'],
            [
                'title' => 'A Pacific hello',
                'happened_on' => 'Talofa, mālō e lelei, bula',
                'place' => 'Samoa, Tonga, Fiji',
                'summary' => 'Three countries, three words. They are not interchangeable.',
                'practice' => 'Use the word of the person in front of you.',
                'source' => 'Everyday speech',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Uluru'],
            [
                'title' => 'Uluru',
                'happened_on' => 'A request from the custodians',
                'place' => 'Anangu country',
                'summary' => 'Visitors are asked not to climb. The request is the cultural fact.',
                'practice' => 'Photograph from the published viewing areas.',
                'source' => 'Parks Australia visitor guidance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A weaving with a teacher'],
            [
                'title' => 'A weaving with a teacher',
                'happened_on' => 'Harakeke, pandanus, and others',
                'place' => 'The teacher\'s people',
                'summary' => 'Flax weaving and pandanus weaving are taught. The pattern can belong to a family.',
                'practice' => 'Learn from a named teacher. Do not copy a cloak pattern onto a tote bag.',
                'source' => 'Craft ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A chant you were taught'],
            [
                'title' => 'A chant you were taught',
                'happened_on' => 'Not a sample pack',
                'place' => 'The teacher\'s people',
                'summary' => 'Haka, meke, and Aboriginal songlines are not loops for a video.',
                'practice' => 'Perform what you were taught, in the setting you were taught.',
                'source' => 'Performance ethics',
            ]
        );
    }
}
