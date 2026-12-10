<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrainerCourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('trainer_id', auth()->id())
            ->withCount([
                'enrollments as students_count' => fn ($q) =>
                    $q->where('status', 'active'),
                'lessons',
            ])
            ->latest()
            ->paginate(12);

        return view('dashboard.trainer.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::where('type', 'training')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('dashboard.trainer.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateCourse($request);
        

        DB::transaction(function () use ($request, $validated) {

            $thumbnail = $request->file('thumbnail')
                ? $request->file('thumbnail')->store('courses/thumbnails', 'public')
                : null;

            $course = Course::create([
                'trainer_id' => auth()->id(),
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'slug' => $this->makeSlug($validated['title']),
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'] ?? null,
                'course_level' => $validated['course_level'],
                'course_type' => $validated['course_type'],
                'language' => $validated['language'],
                'price' => $validated['price'],
                'initial_payment_amount' => $validated['initial_payment_amount'],
                'discount_price' => $validated['discount_price'] ?? null,
                'thumbnail' => $thumbnail,
                'duration_minutes' => 0,
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published' ? now() : null,
            ]);

            $this->syncSections($course, $validated['sections'] ?? []);
        });

        return redirect()
            ->route('dashboard.trainer.courses.index')
            ->with('success', 'কোর্স সফলভাবে সংরক্ষণ হয়েছে।');
    }

    public function edit(Course $course)
    {
        $this->authorizeOwner($course);

        $course->load('sections.lessons');

        $categories = Category::where('type', 'training')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.trainer.courses.edit', compact(
            'course',
            'categories'
        ));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeOwner($course);

        $validated = $this->validateCourse($request, $course->id);

        DB::transaction(function () use ($request, $validated, $course) {

            $thumbnail = $course->thumbnail;

            if ($request->hasFile('thumbnail')) {
                if ($thumbnail) {
                    Storage::disk('public')->delete($thumbnail);
                }

                $thumbnail = $request->file('thumbnail')
                    ->store('courses/thumbnails', 'public');
            }

            $course->update([
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'] ?? null,
                'course_level' => $validated['course_level'],
                'course_type' => $validated['course_type'],
                'language' => $validated['language'],
                'price' => $validated['price'],
                'initial_payment_amount' => $validated['initial_payment_amount'],
                'discount_price' => $validated['discount_price'] ?? null,
                'thumbnail' => $thumbnail,
                'status' => $validated['status'],
                'published_at' => $validated['status'] === 'published'
                    ? ($course->published_at ?? now())
                    : null,
            ]);

            // শিক্ষার্থী ভর্তি না থাকলে Course Curriculum পরিবর্তন করা যাবে।
            if (!$course->enrollments()->exists()) {
                $this->syncSections($course, $validated['sections'] ?? []);
            }
        });

        return redirect()
            ->route('dashboard.trainer.courses.index')
            ->with('success', 'কোর্স আপডেট হয়েছে।');
    }

    public function destroy(Course $course)
    {
        $this->authorizeOwner($course);

        if ($course->enrollments()->exists()) {
            return back()->with(
                'error',
                'এই কোর্সে শিক্ষার্থী ভর্তি আছেন। তাই কোর্সটি মুছে ফেলা যাবে না।'
            );
        }

        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();

        return back()->with('success', 'কোর্স মুছে ফেলা হয়েছে।');
    }

    private function validateCourse(Request $request, ?int $courseId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],

            'course_level' => [
                'required',
                'in:beginner,intermediate,advanced,all',
            ],

            'course_type' => [
                'required',
                'in:recorded,live,offline,hybrid',
            ],

            'language' => ['required', 'in:bn,en,other'],

            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

'initial_payment_amount' => [
    'required',
    'numeric',
    'min:0',
    function ($attribute, $value, $fail) use ($request) {

       
        $price = (float) $request->input('price', 0);

        $discount = (float) $request->input('discount_price', 0);

        // Discount হলো ছাড়ের পরিমাণ
        $payable = max(0, $price - $discount);

        $initial = (float) $value;

        if ($discount < 0 || $discount > $price) {
            $fail('ছাড়ের পরিমাণ কোর্স ফি-এর চেয়ে বেশি হতে পারবে না।');
            return;
        }

        if ($initial > $payable) {
            $fail('ভর্তির সময় জমার পরিমাণ মোট পরিশোধযোগ্য ফি-এর বেশি হতে পারবে না।');
            return;
        }

        if ($payable > 0 && $initial <= 0) {
            $fail('পেইড কোর্সের জন্য ভর্তির ন্যূনতম জমার পরিমাণ দিতে হবে।');
        }

    },
],

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => ['required', 'in:draft,published'],

            'sections' => ['nullable', 'array', 'max:50'],
            'sections.*.title' => ['required', 'string', 'max:255'],
            'sections.*.description' => ['nullable', 'string', 'max:2000'],

            'sections.*.lessons' => ['nullable', 'array', 'max:100'],
            'sections.*.lessons.*.title' => ['required', 'string', 'max:255'],
            'sections.*.lessons.*.content_type' => [
                'required',
                'in:video,article,file',
            ],
            'sections.*.lessons.*.video_url' => ['nullable', 'url', 'max:2000'],
            'sections.*.lessons.*.content' => ['nullable', 'string'],
            'sections.*.lessons.*.duration_minutes' => [
                'nullable',
                'integer',
                'min:0',
                'max:10000',
            ],
            'sections.*.lessons.*.is_preview' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'কোর্সের নাম লিখুন।',
            'price.required' => 'কোর্সের মূল্য লিখুন।',
            'sections.*.title.required' => 'প্রতিটি অধ্যায়ের নাম লিখুন।',
            'sections.*.lessons.*.title.required' => 'প্রতিটি পাঠের নাম লিখুন।',
        ]);
    }

private function syncSections(Course $course, array $sections): void
{
    // এখানে কেবল ভর্তি শিক্ষার্থী নেই এমন কোর্সের পুরোনো
    // Section/Lesson পুনর্নির্মাণ করা হবে।
    $course->sections()->delete();

    foreach ($sections as $sectionIndex => $sectionData) {

        $section = $course->sections()->create([
            'title' => $sectionData['title'],
            'description' => $sectionData['description'] ?? null,
            'sort_order' => $sectionIndex,
        ]);

        foreach (($sectionData['lessons'] ?? []) as $lessonIndex => $lessonData) {

            $section->lessons()->create([
                'title' => $lessonData['title'],
                'content_type' => $lessonData['content_type'],
                'video_url' => $lessonData['video_url'] ?? null,
                'content' => $lessonData['content'] ?? null,
                'duration_minutes' => $lessonData['duration_minutes'] ?? 0,
                'is_preview' => (bool) ($lessonData['is_preview'] ?? false),
                'sort_order' => $lessonIndex,
            ]);
        }
    }

    $course->update([
        'duration_minutes' => $course->lessons()->sum('duration_minutes'),
    ]);
}

    private function makeSlug(string $title): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'course';
        }

        return $base . '-' . Str::lower(Str::random(8));
    }

    private function authorizeOwner(Course $course): void
    {
        abort_unless(
            (int) $course->trainer_id === (int) auth()->id(),
            403
        );
    }
}
