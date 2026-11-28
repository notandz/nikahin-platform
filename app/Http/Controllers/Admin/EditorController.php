<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationMedia;
use App\Models\InvitationVersion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EditorController extends Controller
{
    /**
     * Tampilkan antarmuka visual editor GrapesJS untuk undangan terpilih.
     */
    public function edit(Invitation $invitation): View
    {
        $invitation->load(['order.package', 'order.material', 'versions', 'media']);

        $defaultMusic = [
            'enabled' => true,
            'autoplay' => true,
            'source' => 'preset',
            'preset' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
            'url' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
            'position' => 'bottom-right',
        ];

        $metaData = array_replace_recursive([
            'music' => $defaultMusic,
        ], is_array($invitation->meta_data) ? $invitation->meta_data : []);

        return view('admin.editor', [
            'invitation' => $invitation,
            'order' => $invitation->order,
            'material' => $invitation->order?->material,
            'package' => $invitation->order?->package,
            'versions' => $invitation->versions,
            'media' => $invitation->media,
            'metaData' => $metaData,
        ]);
    }

    /**
     * Simpan perubahan desain (JSON GrapesJS, compiled HTML/CSS, dan versi).
     */
    public function save(Request $request, Invitation $invitation): JsonResponse
    {
        $validated = $request->validate([
            'design_data' => ['required'],
            'html' => ['nullable', 'string'],
            'css' => ['nullable', 'string'],
            'summary' => ['nullable', 'string', 'max:255'],
            'meta_data' => ['nullable'],
        ]);

        $designData = is_array($validated['design_data'])
            ? json_encode($validated['design_data'])
            : $validated['design_data'];

        // Simpan versi baru untuk audit revisi & rollback
        $version = $invitation->saveNewVersion(
            $designData,
            $request->user(),
            $validated['summary'] ?? ('Revisi otomatis ' . now()->format('d/m/Y H:i'))
        );

        // Bersihkan tag <body> luar dari output GrapesJS getHtml() agar tidak nested di tampilan publik
        $cleanHtml = isset($validated['html'])
            ? trim((string) preg_replace('/^\s*<body[^>]*>|<\/body>\s*$/i', '', $validated['html']))
            : null;

        $metaData = isset($validated['meta_data'])
            ? (is_array($validated['meta_data']) ? $validated['meta_data'] : json_decode((string) $validated['meta_data'], true))
            : $invitation->meta_data;

        // Update compiled html/css jika disertakan
        $invitation->update([
            'meta_data' => $metaData,
            'published_html' => $cleanHtml ?? $invitation->published_html,
            'published_css' => $validated['css'] ?? $invitation->published_css,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Desain berhasil disimpan ke Versi ' . $version->version_number,
            'version_number' => $version->version_number,
            'version_id' => $version->id,
            'saved_at' => $version->created_at->format('H:i:s'),
        ]);
    }

    /**
     * Ambil daftar file media milik undangan untuk GrapesJS Asset Manager.
     */
    public function getAssets(Invitation $invitation): JsonResponse
    {
        $assets = $invitation->media->map(function (InvitationMedia $media) {
            return [
                'id' => $media->id,
                'src' => $media->url,
                'name' => $media->original_name,
                'type' => $media->file_type,
            ];
        });

        return response()->json($assets);
    }

    /**
     * Upload aset gambar atau musik baru langsung dari Asset Manager editor.
     */
    public function uploadAsset(Request $request, Invitation $invitation): JsonResponse
    {
        $rawFiles = $request->file('files') ?? $request->file('file') ?? array_values($request->allFiles());
        $files = Arr::flatten(is_array($rawFiles) ? $rawFiles : [$rawFiles]);
        $files = array_values(array_filter($files));

        if (empty($files)) {
            return response()->json(['error' => 'Tidak ada file yang diunggah'], 422);
        }

        $uploadedMedia = [];

        foreach ($files as $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'mp3'];

            if (! in_array($extension, $allowedExtensions)) {
                return response()->json([
                    'error' => 'Format file tidak diizinkan. Hanya mendukung: ' . implode(', ', $allowedExtensions)
                ], 422);
            }

            if ($file->getSize() > 5 * 1024 * 1024) {
                return response()->json(['error' => 'Ukuran file maksimal adalah 5MB'], 422);
            }

            $fileType = ($extension === 'mp3') ? 'audio' : 'image';
            $fileName = Str::uuid() . '.' . $extension;
            $destinationDir = 'invitations/' . $invitation->id;

            $path = $file->storeAs($destinationDir, $fileName, 'public');

            $media = $invitation->media()->create([
                'file_type' => $fileType,
                'original_name' => $file->getClientOriginalName(),
                'storage_disk' => 'public',
                'file_path' => $path,
                'file_size_bytes' => $file->getSize(),
                'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'created_at' => now(),
            ]);

            $uploadedMedia[] = [
                'id' => $media->id,
                'src' => $media->url,
                'name' => $media->original_name,
                'type' => $media->file_type,
            ];
        }

        return response()->json([
            'data' => $uploadedMedia,
        ]);
    }

    /**
     * Muat data desain dari versi historis tertentu.
     */
    public function loadVersion(Invitation $invitation, InvitationVersion $version): JsonResponse
    {
        if ($version->invitation_id !== $invitation->id) {
            return response()->json(['error' => 'Versi tidak valid untuk undangan ini.'], 404);
        }

        $decoded = json_decode($version->design_data, true);
        $designData = json_last_error() === JSON_ERROR_NONE ? $decoded : $version->design_data;

        return response()->json([
            'version_number' => $version->version_number,
            'design_data' => $designData,
            'summary' => $version->change_summary,
            'created_at' => $version->created_at->format('d M Y H:i'),
        ]);
    }
}
