<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $category = in_array($request->query('kategori'), Food::CATEGORIES, true) ? $request->query('kategori') : null;
        $location = in_array($request->query('tempat'), Food::LOCATIONS, true) ? $request->query('tempat') : null;
        $sort = $request->query('sort') === 'desc' ? 'desc' : 'asc';

        $foods = Food::where('user_id', $request->user()->id)
            ->where('status', 'tersimpan')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($location, fn ($q) => $q->where('storage_location', $location))
            ->orderBy('expiry_date', $sort)
            ->orderBy('id')
            ->paginate(7)
            ->withQueryString();

        return view('persediaan.index', [
            'foods' => $foods,
            'search' => $search,
            'category' => $category,
            'location' => $location,
            'sort' => $sort,
            'categories' => Food::CATEGORIES,
            'locations' => Food::LOCATIONS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, 'create');
        $request->user()->foods()->create($data + ['status' => 'tersimpan']);

        return back()->with('success', "{$data['name']} berhasil ditambahkan ke persediaan.");
    }

    public function update(Request $request, Food $food)
    {
        $this->authorizeOwner($request, $food);
        $data = $this->validated($request, 'edit');
        // Tanggal berubah -> pengingat yang ditunda dimulai ulang
        $food->update($data + ['remind_at' => null]);

        return back()->with('success', "{$food->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Food $food)
    {
        $this->authorizeOwner($request, $food);
        $food->delete();

        return back()->with('success', "{$food->name} berhasil dihapus.");
    }

    private function validated(Request $request, string $mode): array
    {
        // Simpan mode form agar pop-up yang benar dibuka ulang saat validasi gagal
        session()->flash('food_form', ['mode' => $mode, 'id' => $request->route('food')?->id]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(Food::CATEGORIES)],
            'storage_location' => ['required', Rule::in(Food::LOCATIONS)],
            'expiry_date' => ['required', 'date'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [], [
            'name' => 'nama makanan',
            'category' => 'kategori',
            'storage_location' => 'tempat penyimpanan',
            'expiry_date' => 'tanggal kadaluwarsa',
            'quantity' => 'stok',
        ]);

        return $data + ['notify' => $request->boolean('notify')];
    }

    private function authorizeOwner(Request $request, Food $food): void
    {
        abort_unless($food->user_id === $request->user()->id, 403);
    }
}
