
@php
    $isEdit = isset($course);

    $sections = old('sections');

    if ($sections === null) {
        $sections = $isEdit
            ? $course->sections->map(fn ($section) => [
                'title' => $section->title,
                'description' => $section->description,
                'lessons' => $section->lessons->map(fn ($lesson) => [
                    'title' => $lesson->title,
                    'content_type' => $lesson->content_type,
                    'video_url' => $lesson->video_url,
                    'content' => $lesson->content,
                    'duration_minutes' => $lesson->duration_minutes,
                    'is_preview' => $lesson->is_preview,
                ])->toArray(),
            ])->toArray()
            : [];
    }
@endphp

<form method="POST"
      action="{{ $isEdit
        ? route('dashboard.trainer.courses.update', $course)
        : route('dashboard.trainer.courses.store') }}"
      enctype="multipart/form-data"
      class="space-y-5">

    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 rounded-lg p-3 text-sm">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="bg-white border rounded-xl p-4 space-y-4">

        <h2 class="font-bold text-gray-800">কোর্সের সাধারণ তথ্য</h2>

        <div>
            <label class="block text-sm font-medium mb-1">কোর্সের নাম *</label>
            <input name="title" required
                   value="{{ old('title', $course->title ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm"
                   placeholder="যেমন: ওয়েব ডিজাইন ও ডেভেলপমেন্ট">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">সংক্ষিপ্ত বিবরণ</label>
            <textarea name="short_description" rows="2"
                      class="w-full border rounded-lg px-3 py-2 text-sm"
                      placeholder="কোর্সটি সম্পর্কে সংক্ষেপে লিখুন">{{ old('short_description', $course->short_description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">বিস্তারিত বিবরণ</label>
            <textarea name="description" rows="5"
                      class="w-full border rounded-lg px-3 py-2 text-sm"
                      placeholder="কোর্সে কী কী শেখানো হবে লিখুন">{{ old('description', $course->description ?? '') }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-3">

            <div>
                <label class="block text-sm mb-1">ক্যাটাগরি</label>
                <select name="category_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $course->category_id ?? '') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">দক্ষতার স্তর *</label>
                <select name="course_level" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['beginner'=>'শুরুর পর্যায়','intermediate'=>'মধ্যম পর্যায়','advanced'=>'উন্নত পর্যায়','all'=>'সবার জন্য'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('course_level', $course->course_level ?? 'beginner') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">কোর্সের ধরন *</label>
                <select name="course_type" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['recorded'=>'রেকর্ডেড','live'=>'লাইভ','offline'=>'সরাসরি প্রশিক্ষণ','hybrid'=>'অনলাইন ও সরাসরি'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('course_type', $course->course_type ?? 'recorded') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">কোর্সের ভাষা *</label>
                <select name="language" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="bn" @selected(old('language', $course->language ?? 'bn') === 'bn')>বাংলা</option>
                    <option value="en" @selected(old('language', $course->language ?? '') === 'en')>ইংরেজি</option>
                    <option value="other" @selected(old('language', $course->language ?? '') === 'other')>অন্যান্য</option>
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">কোর্সের মূল্য (টাকা) *</label>
                <input type="number" min="0" step="0.01" name="price" required
                       value="{{ old('price', $course->price ?? 0) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm mb-1">ছাড়ের মূল্য</label>
                <input type="number" min="0" step="0.01" name="discount_price"
                       value="{{ old('discount_price', $course->discount_price ?? '') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>


{{-- Initial Enrollment Payment --}}
<div class="md:col-span-2">
    <label for="initial_payment_amount"
           class="block text-sm font-semibold text-gray-700 mb-2">
        ভর্তির সময় ন্যূনতম জমা (৳)
        <span class="text-red-500">*</span>
    </label>

    <input
        type="number"
        name="initial_payment_amount"
        id="initial_payment_amount"
        min="0"
        step="0.01"
        value="{{ old('initial_payment_amount', $course->initial_payment_amount ?? 0) }}"
        required
        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
        placeholder="যেমন: 1500"
    >

    @error('initial_payment_amount')
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror

    <p class="text-xs text-gray-500 mt-2">
        শিক্ষার্থী ভর্তি হওয়ার সময় সর্বনিম্ন কত টাকা জমা দেবে তা লিখুন।
        বাকি টাকা শিক্ষার্থী পরবর্তীতে পরিশোধ করতে পারবে।
    </p>
</div>


        </div>

        <div>
            <label class="block text-sm mb-1">কোর্সের কভার ছবি</label>
            <input type="file" name="thumbnail" accept="image/*"
                   class="w-full border rounded-lg p-2 text-sm">

            @if($isEdit && $course->thumbnail)
                <img src="{{ asset('storage/'.$course->thumbnail) }}"
                     class="w-32 h-20 object-cover rounded-lg mt-2">
            @endif
        </div>

        <div>
            <label class="block text-sm mb-1">প্রকাশের অবস্থা *</label>
            <select name="status" required class="w-full border rounded-lg px-3 py-2 text-sm">
                <option value="draft" @selected(old('status', $course->status ?? 'draft') === 'draft')>Draft হিসেবে সংরক্ষণ</option>
                <option value="published" @selected(old('status', $course->status ?? '') === 'published')>প্রকাশ করুন</option>
            </select>
        </div>

    </div>

    <div class="bg-white border rounded-xl p-4 space-y-4">

        <div class="flex justify-between items-center gap-2">
            <div>
                <h2 class="font-bold text-gray-800">কোর্সের অধ্যায় ও পাঠ</h2>
                <p class="text-xs text-gray-500 mt-1">প্রতিটি অধ্যায়ের অধীনে একাধিক পাঠ যোগ করুন।</p>
            </div>

            <button type="button" onclick="addSection()"
                    class="px-3 py-2 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold">
                + অধ্যায়
            </button>
        </div>

        <div id="sectionsContainer" class="space-y-4"></div>

        <template id="sectionTemplate">
            <div class="section-item border rounded-xl p-3 space-y-3">

                <div class="flex justify-between items-center">
                    <strong class="text-sm text-gray-700">অধ্যায়</strong>
                    <button type="button" onclick="this.closest('.section-item').remove()"
                            class="text-xs text-red-600">অধ্যায় মুছুন</button>
                </div>

                <input data-field="title" required
                       placeholder="অধ্যায়ের নাম"
                       class="w-full border rounded-lg px-3 py-2 text-sm">

                <textarea data-field="description" rows="2"
                          placeholder="অধ্যায়ের বিবরণ"
                          class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>

                <div class="lessons-container space-y-3"></div>

                <button type="button" onclick="addLesson(this)"
                        class="text-xs font-semibold text-emerald-700">
                    + পাঠ যোগ করুন
                </button>

            </div>
        </template>

        <template id="lessonTemplate">
            <div class="lesson-item bg-gray-50 border rounded-lg p-3 space-y-2">

                <div class="flex justify-between">
                    <strong class="text-xs text-gray-700">পাঠ</strong>
                    <button type="button" onclick="this.closest('.lesson-item').remove()"
                            class="text-xs text-red-600">মুছুন</button>
                </div>

                <input data-field="title" required
                       placeholder="পাঠের নাম"
                       class="w-full border rounded-lg px-3 py-2 text-sm">

                <select data-field="content_type"
                        onchange="toggleLessonFields(this)"
                        class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="video">ভিডিও</option>
                    <option value="article">লিখিত পাঠ</option>
                    <option value="file">ফাইল / রিসোর্স</option>
                </select>

                <input data-field="video_url"
                       placeholder="ভিডিও URL"
                       class="lesson-video w-full border rounded-lg px-3 py-2 text-sm">

                <textarea data-field="content" rows="3"
                          placeholder="পাঠের লেখা / ফাইলের বিবরণ"
                          class="lesson-content w-full border rounded-lg px-3 py-2 text-sm"></textarea>

                <input data-field="duration_minutes" type="number" min="0"
                       placeholder="সময় (মিনিট)"
                       class="w-full border rounded-lg px-3 py-2 text-sm">

                <label class="flex items-center gap-2 text-xs text-gray-600">
                    <input data-field="is_preview" type="checkbox" value="1">
                    বিনামূল্যে Preview হিসেবে দেখান
                </label>

            </div>
        </template>

    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('dashboard.trainer.courses.index') }}"
           class="px-4 py-2 border rounded-lg text-sm">বাতিল</a>

        <button class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold">
            {{ $isEdit ? 'পরিবর্তন সংরক্ষণ' : 'কোর্স সংরক্ষণ করুন' }}
        </button>
    </div>

</form>



<div class="md:col-span-2 bg-emerald-50 border border-emerald-100 rounded-xl p-4 space-y-3">

    <h3 class="font-bold text-emerald-800">
        ফি-এর হিসাব
    </h3>

    <div class="flex justify-between text-sm">
        <span class="text-gray-600">মোট পরিশোধযোগ্য</span>
        <strong id="payableAmount">৳০</strong>
    </div>

    <div class="flex justify-between text-sm">
        <span class="text-gray-600">ভর্তির সময় জমা</span>
        <strong id="initialAmountPreview">৳০</strong>
    </div>

    <div class="flex justify-between text-sm border-t border-emerald-200 pt-3">
        <span class="text-gray-600">পরবর্তীতে বাকি</span>
        <strong id="remainingAmount">৳০</strong>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const priceInput = document.getElementById('price');
    const discountInput = document.getElementById('discount_price');
    const initialInput = document.getElementById('initial_payment_amount');

    if (!priceInput || !discountInput || !initialInput) {
        return;
    }

    function updateFeePreview() {

        const price = parseFloat(priceInput.value) || 0;
        const discountPrice = discountInput.value.trim() !== ''
            ? parseFloat(discountInput.value)
            : price;

        const payable = Math.max(0, discountPrice || 0);
        const initial = parseFloat(initialInput.value) || 0;
        const remaining = Math.max(0, payable - initial);

        document.getElementById('payableAmount').textContent =
            '৳' + payable.toLocaleString('en-BD');

        document.getElementById('initialAmountPreview').textContent =
            '৳' + initial.toLocaleString('en-BD');

        document.getElementById('remainingAmount').textContent =
            '৳' + remaining.toLocaleString('en-BD');
    }

    [priceInput, discountInput, initialInput].forEach(input => {
        input.addEventListener('input', updateFeePreview);
    });

    updateFeePreview();

});
</script>





<script>
let sectionIndex = 0;

function addSection(data = null) {
    const template = document.getElementById('sectionTemplate');
    const node = template.content.cloneNode(true);
    const item = node.querySelector('.section-item');

    const index = sectionIndex++;

    item.querySelector('[data-field="title"]').name =
        `sections[${index}][title]`;

    item.querySelector('[data-field="description"]').name =
        `sections[${index}][description]`;

    document.getElementById('sectionsContainer').appendChild(item);

    if (data) {
        item.querySelector('[data-field="title"]').value = data.title || '';
        item.querySelector('[data-field="description"]').value = data.description || '';
    }

    if (data && data.lessons) {
        data.lessons.forEach(lesson => addLesson(
            item.querySelector('.lessons-container').nextElementSibling,
            lesson
        ));
    }

    return item;
}

function addLesson(button, data = null) {
    const section = button.closest('.section-item');
    const container = section.querySelector('.lessons-container');
    const sectionPosition = Array.from(
        document.querySelectorAll('.section-item')
    ).indexOf(section);

    const lessonPosition = container.querySelectorAll('.lesson-item').length;

    const node = document.getElementById('lessonTemplate').content.cloneNode(true);
    const item = node.querySelector('.lesson-item');

    item.querySelectorAll('[data-field]').forEach(field => {
        const key = field.dataset.field;
        field.name = `sections[${sectionPosition}][lessons][${lessonPosition}][${key}]`;

        if (data && data[key] !== undefined) {
            if (field.type === 'checkbox') {
                field.checked = Boolean(data[key]);
            } else {
                field.value = data[key] ?? '';
            }
        }
    });

    container.appendChild(item);
    toggleLessonFields(item.querySelector('[data-field="content_type"]'));
}

function toggleLessonFields(select) {
    const item = select.closest('.lesson-item');
    const type = select.value;

    item.querySelector('.lesson-video').classList.toggle('hidden', type !== 'video');
    item.querySelector('.lesson-content').classList.toggle('hidden', type !== 'article');
}

document.addEventListener('DOMContentLoaded', () => {
    const oldSections = {{ Illuminate\Support\Js::from($sections) }};

    if (oldSections.length) {
        oldSections.forEach(section => addSection(section));
    } else {
        const section = addSection({title: 'প্রথম অধ্যায়'});
        addLesson(section.querySelector('.lessons-container').nextElementSibling);
    }
});
</script>
