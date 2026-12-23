<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'counts' => Content::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'latest' => Content::latest('updated_at')->take(8)->get(),
        ]);
    }

    public function index(Request $request, string $type)
    {
        $items = Content::where('type', $type)
            ->when($request->q, fn ($query, $q) => $query->where('title', 'like', "%{$q}%"))
            ->latest()->paginate(10)->withQueryString();
        return view('admin.content.index', compact('type', 'items'));
    }

    public function create(string $type)
    {
        return view('admin.content.form', ['type' => $type, 'item' => new Content]);
    }

    public function store(Request $request, string $type)
    {
        Content::create($this->data($request) + ['type' => $type]);
        return to_route('admin.content.index', $type)->with('ok', 'Data tersimpan.');
    }

    public function edit(string $type, Content $content)
    {
        abort_if($content->type !== $type, 404);
        return view('admin.content.form', ['type' => $type, 'item' => $content]);
    }

    public function update(Request $request, string $type, Content $content)
    {
        abort_if($content->type !== $type, 404);
        $old = $content->image;
        $content->update($this->data($request));
        if ($old && $old !== $content->image) Storage::disk('public')->delete($old);
        return to_route('admin.content.index', $type)->with('ok', 'Perubahan tersimpan.');
    }

    public function destroy(string $type, Content $content)
    {
        abort_if($content->type !== $type, 404);
        if ($content->image) Storage::disk('public')->delete($content->image);
        $content->delete();
        return back()->with('ok', 'Data dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'nullable|string|max:60',
            'body' => 'nullable|string',
            'date' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('konten', 'public');
        }
        $data['is_published'] = $request->boolean('is_published');
        return $data;
    }
}
