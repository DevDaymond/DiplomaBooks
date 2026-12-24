<?php

use App\Models\Book;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

function makeAdminUser(string $roleName = 'admin'): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::findOrCreate($roleName, 'web'));

    return $user;
}

function makeManagedBook(Department $department, string $format = 'image'): Book
{
    return Book::create([
        'title' => 'Networking Basics',
        'subject_code' => '28562',
        'department_id' => $department->id,
        'semester' => 6,
        'publisher' => 'haq',
        'format' => $format,
        'is_published' => true,
    ]);
}

it('denies the admin workspace to regular users', function () {
    $user = User::factory()->create();
    $user->assignRole(Role::findOrCreate('user', 'web'));

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertForbidden();
});

it('renders the redesigned admin dashboard for admins', function () {
    $admin = makeAdminUser();

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('কন্ট্রোল প্যানেল');
    $response->assertSee('বই ম্যানেজমেন্ট');
    $response->assertSee('ইউজার ম্যানেজমেন্ট');
});

it('lets an admin upload a PDF book with its department', function () {
    Storage::fake('local');
    Storage::fake('public');
    $admin = makeAdminUser();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);
    $pdf = UploadedFile::fake()->createWithContent('networking.pdf', '%PDF-1.4 sample pdf');

    $response = $this->actingAs($admin)->post(route('admin.books.store'), [
        'title' => 'Networking Basics',
        'subject_code' => '28562',
        'department_id' => $department->id,
        'semester' => 6,
        'publisher' => 'haq',
        'format' => 'pdf',
        'pdf_file' => $pdf,
    ]);

    $book = Book::where('subject_code', '28562')->firstOrFail();
    $response->assertRedirect(route('admin.books.edit', $book));
    $response->assertSessionHasNoErrors();
    expect($book->department_id)->toBe($department->id);
    expect($book->format)->toBe('pdf');
    Storage::disk('local')->assertExists($book->pdf_path);
});

it('lets an admin rename and remove only pages belonging to the selected book', function () {
    Storage::fake('local');
    $admin = makeAdminUser();
    $department = Department::create(['name' => 'কম্পিউটার', 'code' => 'CST']);
    $book = makeManagedBook($department);
    $otherBook = makeManagedBook($department);
    $pagePath = 'books/pages/'.$book->id.'/page-1.png';
    $page = $book->pages()->create(['page_number' => 1, 'image_path' => $pagePath]);
    Storage::disk('local')->put($pagePath, 'image');
    $otherPage = $otherBook->pages()->create(['page_number' => 1, 'image_path' => 'books/pages/'.$otherBook->id.'/page-1.png']);

    $updateResponse = $this->actingAs($admin)->patch(route('admin.books.pages.update', [$book, $page]), [
        'chapter_title' => 'Network fundamentals',
    ]);

    $updateResponse->assertRedirect();
    expect($page->refresh()->chapter_title)->toBe('Network fundamentals');

    $wrongBookResponse = $this->patch(route('admin.books.pages.update', [$book, $otherPage]), [
        'chapter_title' => 'Should not update',
    ]);

    $wrongBookResponse->assertNotFound();

    $deleteResponse = $this->delete(route('admin.books.pages.destroy', [$book, $page]));

    $deleteResponse->assertRedirect();
    $this->assertDatabaseMissing('book_pages', ['id' => $page->id]);
    Storage::disk('local')->assertMissing($pagePath);
});

it('allows admins to update a student profile but not promote them to admin', function () {
    $admin = makeAdminUser();
    $student = User::factory()->create();
    $student->assignRole(Role::findOrCreate('user', 'web'));
    $department = Department::create(['name' => 'সিভিল', 'code' => 'CT']);

    $response = $this->actingAs($admin)->patch(route('admin.users.update', $student), [
        'name' => $student->name,
        'email' => $student->email,
        'role' => 'user',
        'department_id' => $department->id,
        'semester' => 4,
    ]);

    $response->assertRedirect();
    expect($student->refresh()->department_id)->toBe($department->id);
    expect($student->semester)->toBe(4);

    $promotionResponse = $this->patch(route('admin.users.update', $student), [
        'name' => $student->name,
        'email' => $student->email,
        'role' => 'admin',
        'department_id' => $department->id,
        'semester' => 4,
    ]);

    $promotionResponse->assertSessionHasErrors('role');
    expect($student->refresh()->hasRole('user'))->toBeTrue();
});

it('allows super admins to promote users to admin', function () {
    $superAdmin = makeAdminUser('super-admin');
    $student = User::factory()->create();
    $student->assignRole(Role::findOrCreate('user', 'web'));

    $response = $this->actingAs($superAdmin)->patch(route('admin.users.update', $student), [
        'name' => $student->name,
        'email' => $student->email,
        'role' => 'admin',
        'department_id' => null,
        'semester' => null,
    ]);

    $response->assertRedirect();
    expect($student->refresh()->hasRole('admin'))->toBeTrue();
});
