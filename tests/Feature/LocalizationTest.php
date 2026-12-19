<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('default locale is ar', function () {
    $this->get('/');

    expect(app()->getLocale())->toBe('ar');
});

test('authenticated user locale wins over session', function () {
    $user = User::factory()->create(['locale' => 'en']);

    $this->actingAs($user)
        ->withSession(['locale' => 'ar'])
        ->get('/')
        ->assertOk();

    expect(app()->getLocale())->toBe('en');
});

test('session locale is used for guests', function () {
    $this->withSession(['locale' => 'en'])
        ->get('/')
        ->assertOk();

    expect(app()->getLocale())->toBe('en');
});

test('api accept language is used', function (?string $header, string $expected) {
    $request = $this;

    if ($header !== null) {
        $request = $request->withHeader('Accept-Language', $header);
    }

    $request->get('/api/locale')
        ->assertOk()
        ->assertJson(['locale' => $expected]);
})->with([
    'arabic' => ['ar-SA,ar;q=0.9', 'ar'],
    'english' => ['en-US,en;q=0.9', 'en'],
]);

test('unsupported session locale falls back to ar', function () {
    $this->withSession(['locale' => 'fr'])
        ->get('/')
        ->assertOk();

    expect(app()->getLocale())->toBe('ar');
});

test('unsupported user locale falls back to ar', function () {
    $user = User::factory()->create(['locale' => 'fr']);

    $this->actingAs($user)->get('/');

    expect(app()->getLocale())->toBe('ar');
});

test('unsupported api header falls back to ar', function () {
    $this->withHeader('Accept-Language', 'fr-FR,fr;q=0.9')
        ->get('/api/locale')
        ->assertOk()
        ->assertJson(['locale' => 'ar']);
});

test('guest switcher updates session only', function () {
    $this->from('/')
        ->post('/locale/en')
        ->assertRedirect('/');

    expect(session('locale'))->toBe('en');
});

test('authenticated switcher updates session and database', function () {
    $user = User::factory()->create(['locale' => 'ar']);

    $this->actingAs($user)
        ->from('/')
        ->post('/locale/en')
        ->assertRedirect('/');

    expect(session('locale'))->toBe('en');
    expect($user->fresh()->locale)->toBe('en');
});

test('unsupported locale is rejected without changing state', function () {
    $user = User::factory()->create(['locale' => 'ar']);

    $this->actingAs($user)
        ->withSession(['locale' => 'ar'])
        ->post('/locale/fr')
        ->assertNotFound();

    expect(session('locale'))->toBe('ar');
    expect($user->fresh()->locale)->toBe('ar');
});

test('filament login page includes the language switcher', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee(__('general.languages.ar'))
        ->assertSee(__('general.languages.en'));
});

test('arabic and english translation keys are in parity', function () {
    $languages = ['ar', 'en'];
    $files = ['auth', 'passwords', 'pagination', 'validation', 'general'];

    foreach ($files as $file) {
        $translations = [];

        foreach ($languages as $language) {
            $translations[$language] = require lang_path($language.'/'.$file.'.php');
        }

        expect(array_key_paths($translations['ar']))->toBe(array_key_paths($translations['en']));
    }
});

function array_key_paths(array $array, string $prefix = ''): array
{
    $paths = [];

    foreach ($array as $key => $value) {
        $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;
        $paths[] = $path;

        if (is_array($value)) {
            $paths = array_merge($paths, array_key_paths($value, $path));
        }
    }

    sort($paths);

    return $paths;
}
