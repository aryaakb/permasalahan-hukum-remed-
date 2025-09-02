<?php

namespace App\Http\Controllers;

use App\Models\CaseFeedback;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CaseFeedbackController extends Controller
{
    public function store(Request $request, LegalCase $legalCase)
    {
        // Semua user bisa menambahkan feedback

        $request->validate([
            'feedback' => 'required|string|min:5|max:1000'
        ]);

        $legalCase->feedbacks()->create([
            'user_id' => auth()->id(),
            'feedback' => $request->feedback
        ]);

        return redirect()->back()->with('success', 'Feedback berhasil ditambahkan!');
    }

    public function update(Request $request, CaseFeedback $feedback)
    {
        // Check if user can edit this feedback
        if (!$this->canEditFeedback($feedback)) {
            abort(403, 'Anda tidak memiliki izin untuk mengedit feedback ini.');
        }

        $request->validate([
            'feedback' => 'required|string|min:5|max:1000'
        ]);

        $feedback->update([
            'feedback' => $request->feedback
        ]);

        return redirect()->back()->with('success', 'Feedback berhasil diperbarui!');
    }

    public function destroy(CaseFeedback $feedback)
    {
        // Check if user can delete this feedback
        if (!$this->canEditFeedback($feedback)) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus feedback ini.');
        }

        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback berhasil dihapus!');
    }

    private function canEditFeedback(CaseFeedback $feedback): bool
    {
        $user = auth()->user();
        
        // User can edit their own feedback
        if ($user->role === 'user') {
            return $feedback->user_id === $user->id;
        }
        
        // Admin can edit any feedback
        if ($user->role === 'admin') {
            return true;
        }
        
        // Manager can only edit their own feedback
        return $feedback->user_id === $user->id;
    }
}
