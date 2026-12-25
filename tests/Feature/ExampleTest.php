<?php

it('redirects the start page to the login', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});
