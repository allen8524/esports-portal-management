<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the freshly migrated portal serves its home screen', function () {
    $this->get(route('home'))->assertOk();
});
