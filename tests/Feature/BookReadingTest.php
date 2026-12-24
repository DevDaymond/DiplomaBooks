<?php

use App\Models\Book;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createReadingBook(Department $department, array $attributes = []): Book
{
    return Book::create(array_merge([
        'title' => 'Networking for Students',
        'subject_code' => '28562',
        'department_id' => $department->id,
        'semester' => 6,
        'publisher' => 'haq',
        'format' => 'image',
        'is_published' => true,
    ], $attributes));
}

it('lists real published books and filters by publisher semester and search text', function () {
    $user = User::factory()->create();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);
    createReadingBook($department);
    createReadingBook($department, [
        'title' => 'Civil Engineering',
        'subject_code' => '31001',
        'publisher' => 'technical',
        'semester' => 2,
    ]);
    createReadingBook($department, [
        'title' => 'Unpublished Draft',
        'subject_code' => '99999',
        'is_published' => false,
    ]);

    $response = $this->actingAs($user)->get(route('user.dashboard', [
        'publisher' => 'haq',
        'semester' => 6,
        'q' => 'Networking',
    ]));

    $response->assertOk();
    $response->assertSee('Networking for Students');
    $response->assertDontSee('Civil Engineering');
    $response->assertDontSee('Unpublished Draft');
    $response->assertSee('1টি বই পাওয়া গেছে');
});

it('shows image book chapters and streams only pages belonging to that published book', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);
    $book = createReadingBook($department);
    $page = $book->pages()->create([
        'page_number' => 1,
        'chapter_title' => 'নেটওয়ার্ক পরিচিতি',
        'image_path' => 'books/pages/'.$book->id.'/page-1.png',
    ]);
    Storage::disk('local')->put($page->image_path, 'fake page image');
    $otherBook = createReadingBook($department, ['subject_code' => '28563']);
    $otherPage = $otherBook->pages()->create([
        'page_number' => 1,
        'image_path' => 'books/pages/'.$otherBook->id.'/page-1.png',
    ]);

    $response = $this->actingAs($user)->get(route('books.show', $book));

    $response->assertOk();
    $response->assertSee('Networking for Students');
    $response->assertSee('নেটওয়ার্ক পরিচিতি');
    $response->assertSee('পৃষ্ঠা 1');
    $response->assertSee('আগের পৃষ্ঠা');
    $response->assertSee('পরের পৃষ্ঠা');

    $streamResponse = $this->get(route('books.stream.page', [$book, $page]));

    $streamResponse->assertOk();
    $streamResponse->assertHeader('X-Content-Type-Options', 'nosniff');

    $wrongBookResponse = $this->get(route('books.stream.page', [$book, $otherPage]));

    $wrongBookResponse->assertNotFound();
});

it('renders the PDF reader controls and streams the stored PDF inline', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);
    $pdfPath = 'books/pdfs/networking.pdf';
    Storage::disk('local')->put($pdfPath, '%PDF-1.4 sample content');
    $book = createReadingBook($department, [
        'title' => 'PDF Networking Guide',
        'format' => 'pdf',
        'pdf_path' => $pdfPath,
    ]);

    $response = $this->actingAs($user)->get(route('books.show', $book));

    $response->assertOk();
    $response->assertSee('PDF Networking Guide');
    $response->assertSee('PDF লোড হচ্ছে');
    $response->assertSee('stream-pdf');

    $streamResponse = $this->get(route('books.stream.pdf', $book));

    $streamResponse->assertOk();
    $streamResponse->assertHeader('Content-Type', 'application/pdf');
    $streamResponse->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('does not expose unpublished books in the catalog or reader', function () {
    $user = User::factory()->create();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);
    $book = createReadingBook($department, [
        'title' => 'Private Draft Book',
        'is_published' => false,
    ]);

    $catalogResponse = $this->actingAs($user)->get(route('user.dashboard'));

    $catalogResponse->assertOk();
    $catalogResponse->assertDontSee('Private Draft Book');

    $readerResponse = $this->get(route('books.show', $book));

    $readerResponse->assertNotFound();
});
