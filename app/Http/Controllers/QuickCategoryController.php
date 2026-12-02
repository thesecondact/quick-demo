<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class QuickCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::where('user_id', $request->user()->id)
            ->withCount('transactions')
            ->orderBy('name')
            ->get();

        return view('quick.categories', compact('categories'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $name = trim((string) $request->input('name', ''));

        $data = validator(['name' => $name, 'color' => $request->input('color')], [
            'color' => ['nullable', 'in:#43BCAE,#69A9ED,#B39AF5,#E9A34B,#EF8FB5,#88C978,#ED8585,#9AA9BC'],
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('categories', 'name')
                    ->where('user_id', $request->user()->id),
            ],
        ])->validate();

        $category = Category::create([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'color' => $data['color'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $category->id,
                'name' => $category->name,
            ], 201);
        }

        return back()->with('status', 'Category created.');
    }

    public function update(
        Request $request,
        Category $category
    ): RedirectResponse {
        abort_unless($category->user_id === $request->user()->id, 404);

        $name = trim((string) $request->input('name', ''));

        $data = validator(['name' => $name, 'color' => $request->input('color')], [
            'color' => ['nullable', 'in:#43BCAE,#69A9ED,#B39AF5,#E9A34B,#EF8FB5,#88C978,#ED8585,#9AA9BC'],
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('categories', 'name')
                    ->where('user_id', $request->user()->id)
                    ->ignore($category->id),
            ],
        ])->validate();

        $category->update($data);

        return back()->with('status', 'Category renamed.');
    }

    public function updateColor(
        Request $request,
        Category $category
    ): \Illuminate\Http\JsonResponse {
        abort_unless(
            $category->user_id === $request->user()->id,
            404
        );

        $data = $request->validate([
            'color' => [
                'nullable',
                'in:#43BCAE,#69A9ED,#B39AF5,#E9A34B,#EF8FB5,#88C978,#ED8585,#9AA9BC',
            ],
        ]);

        $category->update([
            'color' => $data['color'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'color' => $category->color,
        ]);
    }


    public function restoreDefaults(
        \Illuminate\Http\Request $request
    ): \Illuminate\Http\RedirectResponse {
        $created = \App\Support\QuickDefaultCategories::install(
            $request->user()
        );

        $message = $created === 0
            ? 'All starter categories are already installed.'
            : $created . ' starter ' .
              ($created === 1 ? 'category' : 'categories') .
              ' restored.';

        return back()->with('status', $message);
    }

    public function destroy(
        Request $request,
        Category $category
    ): RedirectResponse {
        abort_unless($category->user_id === $request->user()->id, 404);

        // Database FK uses nullOnDelete:
        // transactions survive and become uncategorized.
        $category->delete();

        return back()->with('status',
            'Category deleted. Transactions were preserved.');
    }
}
