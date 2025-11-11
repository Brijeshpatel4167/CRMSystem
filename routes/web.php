<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;
use App\Http\Controllers\MergeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('contacts.index');
});

// Contacts Routes
Route::get('contacts/search', [ContactController::class, 'search'])->name('contacts.search');
Route::get('contacts/{contact}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
Route::resource('contacts', ContactController::class);

// Custom Fields Routes
Route::resource('custom-fields', CustomFieldController::class);
Route::post('custom-fields/{customField}/toggle-status', [CustomFieldController::class, 'toggleStatus'])->name('custom-fields.toggle-status');

// Merge Routes
Route::get('merge/get-contacts', [MergeController::class, 'getContacts'])->name('merge.get-contacts');
Route::post('merge/contacts', [MergeController::class, 'merge'])->name('merge.contacts');