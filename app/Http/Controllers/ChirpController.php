<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChirpRequest;
use App\Http\Requests\UpdateChirpRequest;
use App\Models\Chirp;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ChirpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $chirps = Chirp::query()
            ->with('user')
            ->when($request->user(), function (Builder $query, User $user): void {
                $query->withExists([
                    'likedBy as liked_by_user' => fn (Builder $likeQuery) => $likeQuery->whereKey($user->id),
                ]);
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('message', 'like', "%{$search}%")
                        ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('chirps.index', [
            'chirps' => $chirps,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        Gate::authorize('create', Chirp::class);

        return view('chirps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChirpRequest $request): RedirectResponse
    {
        Gate::authorize('create', Chirp::class);

        $request->user()->chirps()->create($request->validated());

        return to_route('chirps.index')
            ->with('status', 'Chirp creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Chirp $chirp): View
    {
        $chirp->load('user');

        if ($request->user()) {
            $chirp->loadExists([
                'likedBy as liked_by_user' => fn (Builder $likeQuery) => $likeQuery->whereKey($request->user()->id),
            ]);
        }

        return view('chirps.show', [
            'chirp' => $chirp,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chirp $chirp): View
    {
        Gate::authorize('update', $chirp);

        $chirp->load('user');

        return view('chirps.edit', [
            'chirp' => $chirp,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChirpRequest $request, Chirp $chirp): RedirectResponse
    {
        Gate::authorize('update', $chirp);

        $chirp->update($request->validated());

        return to_route('chirps.index')
            ->with('status', 'Chirp actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chirp $chirp): RedirectResponse
    {
        Gate::authorize('delete', $chirp);

        $chirp->delete();

        return to_route('chirps.index')
            ->with('status', 'Chirp eliminado correctamente.');
    }

    /**
     * Toggle like/unlike for the authenticated user on the specified chirp.
     */
    public function like(Request $request, Chirp $chirp): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($chirp, $user): void {
            $toggled = $chirp->likedBy()->toggle($user->id);

            if ($toggled['attached'] !== []) {
                $chirp->increment('likes');
            } elseif ($toggled['detached'] !== [] && $chirp->likes > 0) {
                $chirp->decrement('likes');
            }
        });

        return back();
    }
}
