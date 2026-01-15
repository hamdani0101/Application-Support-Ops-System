<?php

<<<<<<< HEAD
it('returns a successful response', function () {
=======
test('the application returns a successful response', function () {
>>>>>>> bf43caa (initial commit)
    $response = $this->get('/');

    $response->assertStatus(200);
});
