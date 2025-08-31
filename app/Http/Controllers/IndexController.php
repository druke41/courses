<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Language;
use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter');

        $courses = Course::with('language')
            ->select()
            ->selectSub(function($query) {
                $query->from('registrations')
                    ->whereColumn('registrations.course_id', 'courses.id')
                    ->selectRaw('COUNT(*)');
            }, 'registrations_count')
            ->when($filter === 'active', function ($query) {
                $query->where('start_datetime', '>', now())
                    ->whereRaw('(SELECT COUNT(*) FROM registrations WHERE registrations.course_id = courses.id) < courses.capacity');
            })
            ->when($filter === 'full', function ($query) {
                $query->where('start_datetime', '>', now())
                    ->whereRaw('(SELECT COUNT(*) FROM registrations WHERE registrations.course_id = courses.id) >= courses.capacity');
            })
            ->when($filter === 'past', function ($query) {
                $query->where('start_datetime', '<=', now());
            })
            ->orderBy('start_datetime', 'desc')
            ->get();

        return view('index', compact('courses', 'filter'));
    }


    public function language($id)
    {
        $language = Language::with(['courses' => function ($query) {
            $query->withCount('registrations')->orderBy('start_datetime', 'desc');
        }])->findOrFail($id);

        return view('language', compact('language'));
    }

    public function course($id)
    {
        $course = Course::with('language')->withCount('registrations')->findOrFail($id);
        return view('course', compact('course'));
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if ($course->image && file_exists(public_path('images/' . $course->image))) {
            unlink(public_path('images/' . $course->image));
        }

        $course->delete();

        return response()->json(['success' => true]);
    }

    public function createCourse()
    {
        $languages = Language::all();
        return view('add_course', compact('languages'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'start_datetime' => 'required|date|after:' . now()->addHour(),
            'image' => 'required|image|max:2048',
        ], [], [
            'name' => 'название курса',
            'description' => 'описание',
            'capacity' => 'количество мест',
            'start_datetime' => 'начало курса',
            'image' => 'изображение',
        ]);

        $duplicate = Course::where('name', $request->name)
            ->where('language_id', $request->language_id)
            ->exists();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['name' => 'Курс с таким названием уже существует на этом языке']);
        }

        $imageName = uniqid() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'start_datetime' => $request->start_datetime,
            'language_id' => $request->language_id,
            'image' => $imageName,
        ]);

        return redirect()->route('home')->with('success', 'Курс успешно добавлен!');
    }


    public function createLanguage()
    {
        return view('add_language');
    }

    public function storeLanguage(Request $request)
    {

        $request->validate([
            'language' => 'required|string|max:255',
        ], [], [
            'language' => 'язык'
        ]);

        $exists = Language::where('language', $request->language)->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Такой язык уже существует!');
        }

        Language::create([
            'language' => $request->language,
        ]);

        return redirect()->route('home')->with('success', 'Язык успешно добавлен!');
    }
    public function profile()
    {
        $user = Auth::user();

        $registrations = Registration::with('course.language')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('profile', compact('user', 'registrations'));
    }

    public function cancelRegistration($id)
    {
        $registration = Registration::with('course')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($registration->course->start_datetime->lt(Carbon::now()->addDay())) {
            return redirect()->back()->with('error', 'Нельзя отменить запись менее чем за 1 день до начала курса.');
        }

        $registration->delete();

        return redirect()->back()->with('success', 'Запись успешно отменена.');
    }


    public function createRegistration()
    {
        $languages = Language::with(['courses' => function ($query) {
            $query->where('start_datetime', '>', now())->withCount('registrations');
        }])->get();

        $validLanguages = $languages->filter(function ($lang) {
            return $lang->courses->filter(function ($course) {
                return $course->registrations_count < $course->capacity;
            })->count() > 0;
        });

        return view('registration_create', [
            'languages' => $validLanguages,
        ]);
    }

    public function getAvailableCourses($languageId)
    {
        $courses = Course::where('language_id', $languageId)
            ->where('start_datetime', '>', now())
            ->withCount('registrations')
            ->get()
            ->filter(fn($course) => $course->registrations_count < $course->capacity)
            ->map(fn($course) => [
                'id' => $course->id,
                'name' => $course->name,
                'start_datetime' => $course->start_datetime->format('d.m.Y H:i'),
            ])
            ->values();

        return response()->json($courses);
    }



    public function storeRegistration(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::findOrFail($request->course_id);

        $alreadyRegistered = $course->registrations()->where('user_id', auth()->id())->exists();

        if ($alreadyRegistered) {
            return redirect()->back()->with('success', 'Вы уже записаны на этот курс.');
        }

        if ($course->registrations()->count() >= $course->capacity) {
            return redirect()->back()->with('success', 'Мест на курс больше нет.');
        }

        $course->registrations()->create([
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('home')->with('success', 'Вы успешно записались на курс "' . $course->name . '"');
    }
    public function adminPanel()
    {
        $user = auth()->user();

        if ($user->role !== 'admin') {
            abort(403);
        }

        $courses = Course::with('language', 'registrations')->get();
        $registrations = Registration::with('user', 'course')->orderByDesc('created_at')->get();

        return view('admin_panel', compact('user', 'courses', 'registrations'));
    }

    public function destroyRegistration($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->delete();

        return response()->json(['message' => 'Запись удалена']);
    }
}
