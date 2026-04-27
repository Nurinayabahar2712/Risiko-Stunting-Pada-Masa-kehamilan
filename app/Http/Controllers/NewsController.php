<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();

        return Inertia::render('News/Index', [
            'news' => $news,
        ]);
    }

    public function create()
    {
        return Inertia::render('News/Create');
    }

    public function store(Request $request)
    {
        $type = $request->input('type');

        if ($type === 'berita') {
            $request->validate([
                'title' => 'required|string',
                'content' => 'required|string',
                'image' => 'nullable|image',
                'external_link' => 'nullable|url',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('news_images', 'public');
            }

            News::create([
                'type' => 'berita',
                'title' => $request->title,
                'content' => $request->content,
                'image' => $imagePath,
                'videoUrl' => null,
                'platform' => null,
                'description' => null,
                'caption' => null,
                'external_link' => $request->external_link,
            ]);
        } elseif ($type === 'video') {
            $request->validate([
                'description' => 'required|string',
                'videoUrl' => 'required|url',
            ]);

            try {
                $parsed = $this->parseVideoUrl($request->videoUrl);
            } catch (\Exception $e) {
                return back()->withErrors(['videoUrl' => $e->getMessage()]);
            }

            News::create([
                'type' => 'video',
                'title' => null,
                'content' => null,
                'image' => null,
                'videoUrl' => $parsed['embedUrl'],
                'platform' => $parsed['platform'],
                'description' => $request->description,
                'caption' => null,
                'external_link' => null,
            ]);
        } elseif ($type === 'foto') {
            $request->validate([
                'caption' => 'required|string',
                'image' => 'required|image',
            ]);

            $imagePath = $request->file('image')->store('news_images', 'public');

            News::create([
                'type' => 'foto',
                'title' => null,
                'content' => null,
                'image' => $imagePath,
                'videoUrl' => null,
                'platform' => null,
                'description' => null,
                'caption' => $request->caption,
                'external_link' => null,
            ]);
        } else {
            return response()->json(['error' => 'Tipe konten tidak valid'], 422);
        }

        return redirect()->route('news.index')->with('success', 'Konten berhasil disimpan.');
    }

    public function show($id)
    {
        $news = News::findOrFail($id);
        return Inertia::render('News/Show', ['news' => $news]);
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        $news->image_url = $news->image ? asset('storage/' . $news->image) : null;

        return Inertia::render('News/Edit', ['content' => $news]);
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $type = $news->type;

        if ($type === 'berita') {
            $request->validate([
                'title' => 'required|string',
                'content' => 'required|string',
                'image' => 'nullable|image',
                'external_link' => 'nullable|url',
            ]);

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('news_images', 'public');
                $news->image = $imagePath;
            }

            $news->title = $request->title;
            $news->content = $request->content;
            $news->external_link = $request->external_link;
        } elseif ($type === 'video') {
            $request->validate([
                'description' => 'required|string',
                'videoUrl' => 'required|url',
            ]);

            try {
                $parsed = $this->parseVideoUrl($request->videoUrl);
            } catch (\Exception $e) {
                return back()->withErrors(['videoUrl' => $e->getMessage()]);
            }

            $news->description = $request->description;
            $news->videoUrl = $parsed['embedUrl'];
            $news->platform = $parsed['platform'];
        } elseif ($type === 'foto') {
            $request->validate([
                'caption' => 'required|string',
                'image' => 'nullable|image',
            ]);

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('news_images', 'public');
                $news->image = $imagePath;
            }
            $news->caption = $request->caption;
        }

        $news->save();

        return redirect()->route('news.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return redirect()->route('news.index')->with('success', 'Konten berhasil dihapus.');
    }

    /**
     * Parsing URL video ke embed URL dan platform yang sesuai.
     */
    private function parseVideoUrl(string $videoUrlRaw): array
    {
        $platform = null;
        $embedUrl = null;

        if (str_contains($videoUrlRaw, 'youtube.com') || str_contains($videoUrlRaw, 'youtu.be')) {
            $platform = 'youtube';
            preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11})/', $videoUrlRaw, $matches);
            $videoId = $matches[1] ?? null;
            if (!$videoId) {
                throw new \Exception('URL YouTube tidak valid');
            }
            $embedUrl = "https://www.youtube.com/embed/$videoId";
        } elseif (str_contains($videoUrlRaw, 'instagram.com')) {
            $platform = 'instagram';
            $embedUrl = rtrim($videoUrlRaw, '/') . '/embed';
        } elseif (str_contains($videoUrlRaw, 'facebook.com')) {
            $platform = 'facebook';
            $embedUrl = 'https://www.facebook.com/plugins/video.php?href=' . urlencode($videoUrlRaw);
        } elseif (str_contains($videoUrlRaw, 'tiktok.com')) {
            $platform = 'tiktok';
            $embedUrl = $videoUrlRaw; // TikTok embed biasanya pakai URL asli
        } else {
            throw new \Exception('Platform video tidak didukung');
        }

        return ['platform' => $platform, 'embedUrl' => $embedUrl];
    }
}