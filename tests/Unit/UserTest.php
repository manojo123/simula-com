<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

test('admin has admin role', function () {
    $admin = User::role('admin')->first();
    expect($admin->hasRole('admin'))->toBeTrue();
});

test('only admin user can bypass all policies through gate before callback', function () {
    $admin = User::role('admin')->first();
    $user = User::withoutRole('admin')->first();

    // Test that admin can pass any gate check
    expect(Gate::forUser($admin)->allows('any-permission'))->toBeTrue();
    expect(Gate::forUser($admin)->allows('another-permission'))->toBeTrue();
    expect(Gate::forUser($admin)->allows('non-existent-permission'))->toBeTrue();

    // Test that admin can pass any policy check
    expect(Gate::forUser($admin)->allows('view', User::class))->toBeTrue();
    expect(Gate::forUser($admin)->allows('create', User::class))->toBeTrue();
    expect(Gate::forUser($admin)->allows('update', $admin))->toBeTrue();
    expect(Gate::forUser($admin)->allows('delete', $admin))->toBeTrue();

    // Test that non-admin users cannot pass arbitrary gate checks
    expect(Gate::forUser($user)->allows('any-permission'))->toBeFalse();
    expect(Gate::forUser($user)->allows('another-permission'))->toBeFalse();
});

test('only admin users has access to log-viewer', function () {
    $admin = User::role('admin')->first();
    $user = User::withoutRole('admin')->first();

    // Test that admin can access log-viewer
    expect(Gate::forUser($admin)->allows('viewLogViewer'))->toBeTrue();

    // Test that non-admin users cannot access log-viewer
    expect(Gate::forUser($user)->allows('viewLogViewer'))->toBeFalse();
});

test('activity log is populated for user CRUD', function () {
    // Clear any existing activities for this test
    Activity::query()->delete();

    // Create a new user
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);

    // Check that activity log was created for the creation
    $createActivity = Activity::where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->where('event', 'created')
        ->first();

    expect($createActivity)->not->toBeNull();
    expect($createActivity->event)->toBe('created');
    expect($createActivity->subject_type)->toBe(User::class);
    expect($createActivity->subject_id)->toBe($user->id);

    // Update the user
    $user->update(['name' => 'Updated Name']);

    // Check that activity log was created for the update
    $updateActivity = Activity::where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->where('event', 'updated')
        ->first();

    expect($updateActivity)->not->toBeNull();
    expect($updateActivity->event)->toBe('updated');
    expect($updateActivity->subject_type)->toBe(User::class);
    expect($updateActivity->subject_id)->toBe($user->id);

    // Check that the changes are logged
    expect($updateActivity->changes)->toHaveKey('attributes');
    expect($updateActivity->changes)->toHaveKey('old');
    expect($updateActivity->changes['old']['name'])->toBe('Test User');
    expect($updateActivity->changes['attributes']['name'])->toBe('Updated Name');

    // Delete the user
    $user->delete();

    // Check that activity log was created for the deletion
    $deleteActivity = Activity::where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->where('event', 'deleted')
        ->first();

    expect($deleteActivity)->not->toBeNull();
    expect($deleteActivity->event)->toBe('deleted');
    expect($deleteActivity->subject_type)->toBe(User::class);
    expect($deleteActivity->subject_id)->toBe($user->id);
});
