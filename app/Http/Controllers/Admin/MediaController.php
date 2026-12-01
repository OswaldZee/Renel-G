<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index() { return view('admin.media.index', ['media' => Media::latest()->paginate(24)]); }

    public function store(Request $request)
    {
        $data = $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], 'alt_text' => ['required', 'string', 'max:190']]);
        $file = $data['image'];
        $path = $file->store('media', 'public');
        $media = Media::create(['user_id' => auth()->id(), 'path' => $path, 'original_name' => $file->getClientOriginalName(), 'mime_type' => $file->getMimeType(), 'size' => $file->getSize(), 'alt_text' => $data['alt_text']]);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'media.uploaded', 'subject_type' => Media::class, 'subject_id' => $media->id, 'ip_address' => $request->ip()]);
        return back()->with('success', 'Image uploaded. Use this public path in your content: '.Storage::url($path));
    }

    public function destroy(Request $request, Media $media)
    {
        Storage::disk('public')->delete($media->path);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'media.deleted', 'subject_type' => Media::class, 'subject_id' => $media->id, 'ip_address' => $request->ip()]);
        $media->delete();
        return back()->with('success', 'Media item deleted.');
    }
}
