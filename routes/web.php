<?php

use App\Http\Controllers\Admin\BookManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/books', [BookController::class, 'books'])->name('books.list');
    Route::get('/mybooks', [BookController::class, 'myBooks'])->name('books.myBooks');

    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/{book}/chapters/{chapter}/stream-pdf', [BookController::class, 'streamChapterPdf'])->name('books.chapters.pdf');
    Route::get('/books/{book}/stream-pdf', [BookController::class, 'streamPdf'])->name('books.stream.pdf');
    Route::get('/books/{book}/pages/{page}', [BookController::class, 'streamPage'])->name('books.stream.page');
    Route::view('/ai-exam', 'user.ai-exam')->name('ai.exam');
});

Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {

    Route::get('/', function () {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    })->name('index');

    Route::patch('/{id}/read', function ($id) {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back()->with('success', 'নোটিফিকেশনটি পড়া হয়েছে।');
    })->name('read');

    Route::post('/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'সব নোটিফিকেশন পড়া হয়েছে।');
    })->name('read-all');

    Route::delete('/{id}', function ($id) {
        auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail()
            ->delete();

        return back()->with('success', 'নোটিফিকেশন মুছে ফেলা হয়েছে।');
    })->name('destroy');

});



Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin|super-admin'])->group(function () {
    Route::get('/dashboard', [BookManagementController::class, 'index'])->name('dashboard');
    Route::get('/books', [BookManagementController::class, 'books'])->name('books.index');
    Route::get('/books/create', [BookManagementController::class, 'create'])->name('books.create');
    Route::post('/books', [BookManagementController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookManagementController::class, 'edit'])->name('books.edit');
    Route::patch('/books/{book}', [BookManagementController::class, 'update'])->name('books.update');
    Route::post('/books/{book}/chapters', [BookManagementController::class, 'storeChapter'])->name('books.chapters.store');
    Route::patch('/books/{book}/chapters/{chapter}', [BookManagementController::class, 'updateChapter'])->name('books.chapters.update');
    Route::post('/books/{book}/chapters/{chapter}/pages', [BookManagementController::class, 'storeChapterPages'])->name('books.chapters.pages.store');
    Route::delete('/books/{book}/chapters/{chapter}', [BookManagementController::class, 'destroyChapter'])->name('books.chapters.destroy');
    Route::post('/books/{book}/pages', [BookManagementController::class, 'storePages'])->name('books.pages.store');
    Route::patch('/books/{book}/pages/{page}', [BookManagementController::class, 'updateChapterTitle'])
        ->scopeBindings()->name('books.pages.update');
    Route::delete('/books/{book}/pages/{page}', [BookManagementController::class, 'destroyPage'])
        ->scopeBindings()->name('books.pages.destroy');
    Route::delete('/books/{book}', [BookManagementController::class, 'destroy'])->name('books.destroy');
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
});

Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::post('/photo', [ProfileController::class, 'updatePhoto'])->name('photo.update');
    Route::delete('/photo', [ProfileController::class, 'destroyPhoto'])->name('photo.destroy');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';
