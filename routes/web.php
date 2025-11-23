<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});

// Contact Routes - Place merged route BEFORE resource to avoid route conflict
Route::get('/contacts/merged', [ContactController::class, 'merged'])->name('contacts.merged');
Route::get('/contacts-merge/get-contacts', [ContactController::class, 'getContactsForMerge'])->name('contacts.get-for-merge');
Route::post('/contacts-merge/confirmation', [ContactController::class, 'showMergeConfirmation'])->name('contacts.merge.confirmation');
Route::post('/contacts-merge/execute', [ContactController::class, 'merge'])->name('contacts.merge.execute');
Route::resource('contacts', ContactController::class);

// Custom Field Routes
Route::resource('custom-fields', CustomFieldController::class);
