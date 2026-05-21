<?php
namespace App\Http\Controllers;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class VenueController extends Controller
{
    public function index()
    {
        $venues = Venue::withCount('matches')->latest()->get();
        return view('venues.index', compact('venues'));
    }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required|string|max:100','location'=>'nullable|string','capacity'=>'nullable|integer|min:1']);
        try {
            Venue::create($request->only('name','location','capacity'));
        } catch (QueryException $e) {
            Log::error('Failed to create venue: '.$e->getMessage(), ['exception' => $e]);
            report($e);
            return back()->withInput()->withErrors(['error' => 'Failed to add venue. Please try again.']);
        }
        return back()->with('success','Venue added!');
    }

    public function update(Request $request, Venue $venue)
    {
        $request->validate(['name'=>'required|string|max:100','location'=>'nullable|string','capacity'=>'nullable|integer|min:1']);
        try {
            $venue->update($request->only('name','location','capacity'));
        } catch (QueryException $e) {
            Log::error('Failed to update venue (id: '.$venue->id.'): '.$e->getMessage(), ['exception' => $e]);
            report($e);
            return back()->withInput()->withErrors(['error' => 'Failed to update venue. Please try again.']);
        }
        return back()->with('success','Venue updated!');
    }

    public function destroy(Venue $venue)
    {
        if ($venue->matches()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete this venue because it has scheduled matches.']);
        }
        try {
            $venue->delete();
        } catch (QueryException $e) {
            Log::error('Failed to delete venue (id: '.$venue->id.'): '.$e->getMessage(), ['exception' => $e]);
            report($e);
            return back()->withErrors(['error' => 'Failed to delete venue. Please try again.']);
        }
        return back()->with('success','Venue deleted.');
    }
}
