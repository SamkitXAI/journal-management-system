<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ActaMedicaSeeder extends Seeder
{
    public function run()
    {

$journal = \App\Models\Journal::create([
    'name' => 'Acta Medica International',
    'slug' => 'acta-medica',
    'discipline_id' => 1, // adjust based on your seeding
    'description' => 'Seeded description for Acta Medica International',
    'access_type' => 'full',
    'is_paid' => false,
    'status' => 'active',
    'priority' => 0,
]);


$journal->pages()->create([
    'type' => 'about',
    'content' => <<<HTML
<body class="lww-body ej-about" id="ctl00_BodyTag">
<h1 class="visually-hidden" id="ctl00_PageHeadingTitle">About the Journal : Acta Medica International</h1>
<span class="js-custom-event" data-config='{"name":"omni:page:view","detail":{"uid":"","uid_src":"None","page_loc":"https://journals.lww.com/amit/pages/aboutthejournal.aspx","page_ttl":"About the Journal : Acta Medica International"},"order":2147483647,"config":{"bubbles":true,"cancelable":true,"composed":false}}'></span>
<!-- Google Tag M
HTML,
    'sort_order' => 0,
    'status' => 'active',
    'priority' => 0,
]);


$journal->pages()->create([
    'type' => 'affiliated_society',
    'content' => <<<HTML
<body class="lww-body ej-society" id="ctl00_BodyTag">
<h1 class="visually-hidden" id="ctl00_PageHeadingTitle">Affiliated Society : Acta Medica International</h1>
<span class="js-custom-event" data-config='{"name":"omni:page:view","detail":{"uid":"","uid_src":"None","page_loc":"https://journals.lww.com/amit/pages/affiliatedsociety.aspx","page_ttl":"Affiliated Society : Acta Medica International"},"order":2147483647,"config":{"bubbles":true,"cancelable":true,"composed":false}}'></span>
<!-- Google
HTML,
    'sort_order' => 0,
    'status' => 'active',
    'priority' => 0,
]);


$journal->pages()->create([
    'type' => 'editorial_board',
    'content' => <<<HTML
<body class="lww-body ej-ed-board" id="ctl00_BodyTag">
<h1 class="visually-hidden" id="ctl00_PageHeadingTitle">Editorial Board : Acta Medica International</h1>
<span class="js-custom-event" data-config='{"name":"omni:page:view","detail":{"uid":"","uid_src":"None","page_loc":"https://journals.lww.com/amit/pages/editorialboard.aspx","page_ttl":"Editorial Board : Acta Medica International"},"order":2147483647,"config":{"bubbles":true,"cancelable":true,"composed":false}}'></span>
<!-- Google Tag Man
HTML,
    'sort_order' => 0,
    'status' => 'active',
    'priority' => 0,
]);

    }
}
