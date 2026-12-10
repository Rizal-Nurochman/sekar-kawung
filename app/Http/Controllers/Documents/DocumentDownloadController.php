<?php

namespace App\Http\Controllers\Documents;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentDownloadController extends Controller
{
    private const DOCUMENTS = [
        'inventarisasi' => [
            'path' => 'documents/Form_Inventarisasi_Aktivitas_PCF_Sekar_Kawung 1.0.xlsx',
            'headers' => [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ],
        ],
        'buku-panduan' => [
            'path' => 'documents/User Guide (Admin & Super Admin) Gekiori By Sekar Kawung.pdf',
            'headers' => [
                'Content-Type' => 'application/pdf',
            ],
        ],
    ];

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $document): StreamedResponse
    {
        $user = $request->user();

        abort_unless($user !== null && isset(self::DOCUMENTS[$document]), 404);

        // The admin document routes only require auth, so the controller enforces
        // the side of the app the user belongs to (admin downloads are admin-only,
        // superadmin downloads are superadmin-only) rather than leaking the file.
        $expectedRole = str_starts_with((string) $request->route()?->getName(), 'superadmin.')
            ? UserRole::Superadmin
            : UserRole::Admin;

        abort_unless($user->role === $expectedRole, 404);

        $definition = self::DOCUMENTS[$document];

        abort_unless(Storage::disk('local')->exists($definition['path']), 404);

        return Storage::disk('local')->download(
            $definition['path'],
            basename($definition['path']),
            $definition['headers'],
        );
    }
}
