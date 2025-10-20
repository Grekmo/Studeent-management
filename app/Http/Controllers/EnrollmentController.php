<?php

namespace App\Http\Controllers;

use App\Models\Batche;
use App\Models\Student;
use Illuminate\View\View;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(): View
    {
        /* $enrollments =Enrollment::all();
        return  view('enrollments.index')->with('enrollments',$enrollments);*/ 
        $enrollments = Enrollment::with('students', 'batche')->get();
        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $batches = Batche::pluck('name','id');
        $students = Student::pluck('name','id');
        return view('enrollments.create', compact('batches','students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
       /* $input = $request->all();
        Enrollment::create($input);
        return redirect('enrollments')->with('flash_message','Enrollment Added!!'); */

        $validated = $request->validate([
            'enroll_no' => 'required|string|max:255',
            'batche_id' => 'required|integer',
            'join_date' => 'required|date',
            'fee' => 'required|numeric',
            'student_ids' => 'required|array',
        ]);

        $enrollment = Enrollment::create([
            'enroll_no' => $validated['enroll_no'],
            'batche_id' => $validated['batche_id'],
            'join_date' => $validated['join_date'],
            'fee' => $validated['fee'],
        ]);

        $enrollment->students()->attach($validated['student_ids']);

        return redirect('enrollments')->with('success', 'Enrollment ajouté avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $enrollments = Enrollment::find($id);
        return view('enrollments.show')->with('enrollments', $enrollments);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): view
    {
        $enrollments = Enrollment::findOrFail($id);
        $batches = Batche::pluck('name', 'id');
        $students = Student::pluck('name', 'id');
        
        $selectedStudents = $enrollments->students()->pluck('students.id')->toArray();

        return view('enrollments.edit', compact('enrollments', 'batches', 'students', 'selectedStudents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
            $validated = $request->validate([
            'enroll_no' => 'required|string|max:255',
            'batche_id' => 'required|integer',
            'join_date' => 'required|date',
            'fee' => 'required|numeric',
            'student_ids' => 'required|array',
        ]);

        $enrollment = Enrollment::findOrFail($id);

        $enrollment->update([
            'enroll_no' => $validated['enroll_no'],
            'batche_id' => $validated['batche_id'],
            'join_date' => $validated['join_date'],
            'fee' => $validated['fee'],
        ]);

        // هذا هو المهم، باش تحيد العلاقات القديمة وتخلي غير اللي مختار دابا
        $enrollment->students()->sync($validated['student_ids']);

        return redirect('enrollments')->with('success', 'Enrollment تم التحديث بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Enrollment::destroy($id);
        return redirect('enrollments')->with('flash_message', 'Enrollment Deleted');
    }
}
