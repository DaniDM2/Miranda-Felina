<?php

it('translates laravel validation keys to spanish', function () {
    expect(__('validation.unique', ['attribute' => 'código']))
        ->toBe('El campo código ya está en uso.')
        ->and(__('validation.required', ['attribute' => 'código']))
        ->toBe('El campo código es obligatorio.')
        ->and(__('validation.unique'))
        ->not->toBe('validation.unique');
});
