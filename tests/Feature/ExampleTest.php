<?php

test('the application redirects guests to the dashboard route', function () {
    $this->get('/')
        ->assertRedirect('/dashboard');
});
