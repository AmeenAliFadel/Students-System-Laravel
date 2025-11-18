<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentCard;
use Illuminate\Http\Request;
use App\Http\Requests\StoreStudentCardRequest;
use App\Http\Requests\UpdateStudentCardRequest;

/**
 * Controller to manage StudentCard operations tied to a Student
 *
 * Using explicit routes (not resource) for simplicity in one-to-one relationship.
 */
class StudentCardController extends Controller
{
    /**
     * Show create form for a student's card
     */
    public function create(Student $student)
    {
        // prevent creating if card exists
        if ($student->studentCard) {
            return redirect()->route('students.show', $student)->with('error', 'Student already has a card.');
        }

        return view('student_cards.create', compact('student'));
    }

    /**
     * Store new card for given student
     */
    public function store(StoreStudentCardRequest $request, Student $student)
    {
        $student->studentCard()->create($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student card created.');
    }

    /**
     * Show edit form for a student's card
     */
    public function edit(Student $student)
    {
        $card = $student->studentCard;

        if (! $card) {
            return redirect()->route('students.show', $student)->with('error', 'No card found to edit.');
        }

        return view('student_cards.edit', compact('student', 'card'));
    }

    /**
     * Update the student's card
     */
    public function update(UpdateStudentCardRequest $request, Student $student)
    {
        $card = $student->studentCard;

        if (! $card) {
            return redirect()->route('students.show', $student)->with('error', 'No card found to update.');
        }

        $card->update($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student card updated.');
    }

    /**
     * Delete the student's card
     */
    public function destroy(Student $student)
    {
        $card = $student->studentCard;

        if ($card) {
            $card->delete();
            return redirect()->route('students.show', $student)->with('success', 'Student card deleted.');
        }

        return redirect()->route('students.show', $student)->with('error', 'No card found to delete.');
    }
}
