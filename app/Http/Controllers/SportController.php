<?php
namespace App\Http\Controllers;
use App\Models\Sport;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class SportController extends Controller
{
    public function index()
    {
        $sports = Sport::withCount(['teams','tournaments'])->latest()->get();
        return view('sports.index', compact('sports'));
    }

    public function create() { return view('sports.create'); }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required|string|max:100','type'=>'required|in:sports,esports','description'=>'nullable|string']);
        try {
            Sport::create($request->only('name','type','description'));
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to create sport. Please try again.']);
        }
        return redirect()->route('sports.index')->with('success','Sport created!');
    }

    public function edit(Sport $sport) { return view('sports.edit', compact('sport')); }

    public function update(Request $request, Sport $sport)
    {
        $request->validate(['name'=>'required|string|max:100','type'=>'required|in:sports,esports','description'=>'nullable|string']);
        try {
            $sport->update($request->only('name','type','description'));
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update sport. Please try again.']);
        }
        return redirect()->route('sports.index')->with('success','Sport updated!');
    }

    public function destroy(Sport $sport)
    {
        if ($sport->teams()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this sport because it has associated teams.']);
        }
        if ($sport->tournaments()->where('status', '!=', 'cancelled')->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this sport because it has active or upcoming tournaments.']);
        }
        try {
            $sport->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to delete sport. Please try again.']);
        }
        return redirect()->route('sports.index')->with('success','Sport deleted.');
    }
}
