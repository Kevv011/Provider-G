<?php

test('the root redirects to the login', function () {
    $this->get(route('home'))->assertRedirect('/login');
});
