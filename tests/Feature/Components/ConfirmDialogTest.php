<?php

it('renders an accessible dialog shell with a safe default action', function () {
    $this->blade('<x-confirm-dialog />')
        ->assertSee('role="dialog"', false)
        ->assertSee('aria-modal="true"', false)
        ->assertSee('aria-labelledby="confirm-dialog-title"', false)
        ->assertSee('aria-describedby="confirm-dialog-description"', false)
        ->assertSee('id="confirm-dialog-cancel"', false)
        ->assertSee('id="confirm-dialog-confirm"', false)
        ->assertSee('Batal')
        ->assertSee('Lanjutkan');
});

it('wires escape, backdrop, and tab handling through Alpine', function () {
    $this->blade('<x-confirm-dialog />')
        ->assertSee('x-on:keydown.escape.window', false)
        ->assertSee('x-on:click.self', false)
        ->assertSee('x-on:keydown.tab="trapFocus($event)"', false);
});
