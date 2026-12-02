<?php

test('Laravel boots', function () {
    $this->get('/up')->assertOk();
});
