<?php

namespace App\Http\Controllers;

use App\Models\TimeIn;
use App\Models\TimeInImage;
use App\Models\User;
use Carbon\CarbonImmutable;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\PathParameter;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class UsersController extends Controller
{
    /**
     * Malay month names used by the mobile client's history filter.
     */
    private const MONTHS = [
        'Januari' => 1,
        'Februari' => 2,
        'Mac' => 3,
        'April' => 4,
        'Mei' => 5,
        'Jun' => 6,
        'Julai' => 7,
        'Ogos' => 8,
        'September' => 9,
        'Oktober' => 10,
        'November' => 11,
        'Disember' => 12,
    ];

    /**
     * Matches a "latitude,longitude" pair such as "3.2407552,101.7184256".
     */
    public const LAT_LNG_PATTERN = '/^-?\d{1,2}(\.\d+)?,\s*-?\d{1,3}(\.\d+)?$/';

    public const IMAGE_RULES = ['image', 'mimes:jpeg,png,jpg,gif', 'max:10240'];

    /**
     * Sign in.
     *
     * Returns the user with a new API token in `data.token`. Signing in revokes any previous token.
     */
    #[Group('Authentication', weight: 0)]
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::once($credentials)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Login failed',
                'data' => [],
            ], Response::HTTP_UNAUTHORIZED);
        }

        /** @var User $user */
        $user = Auth::user();
        $plainToken = $user->issueApiToken();

        $latest = $user->timeIns()->latest('time_in')->first();

        // The client only needs the latest record while it is still waiting for a time out.
        $user->setAttribute('latestTimeIn', $latest?->time_out === null ? $latest : null);
        $user->setAttribute('hasCompleted', false);
        $user->setAttribute('token', $plainToken);
        $user->makeVisible('token');

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful',
            'data' => $user,
        ]);
    }

    /**
     * Sign out.
     *
     * Revokes the API token.
     */
    #[Group('Authentication', weight: 0)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function logout(Request $request): JsonResponse
    {
        $request->user()->revokeApiToken();

        return response()->json([
            'status' => 'success',
            'message' => 'Logout successful',
            'data' => [],
        ]);
    }

    /**
     * List attendance history.
     *
     * The user's attendance records, newest first, with their images. `date` is formatted as `d/m/Y`.
     */
    #[Group('Attendance', weight: 1)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function history(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'type' => ['nullable', Rule::in(config('staticdata.history.type'))],
            'q' => ['nullable', 'string', 'max:255'],
            'month' => ['nullable', Rule::in(array_keys(self::MONTHS))],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'limit' => ['nullable', 'integer', 'between:1,100'],
        ]);

        $query = $request->user()
            ->timeIns()
            ->with('images')
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['q'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('place_in', 'like', "%{$search}%")
                        ->orWhere('place_out', 'like', "%{$search}%");
                });
            });

        if (! empty($filters['month']) && ! empty($filters['year'])) {
            $start = CarbonImmutable::create((int) $filters['year'], self::MONTHS[$filters['month']]);

            $query->whereBetween('date', [
                $start->startOfMonth()->toDateString(),
                $start->endOfMonth()->toDateString(),
            ]);
        }

        $history = $query
            ->latest('time_in')
            ->limit($filters['limit'] ?? 50)
            ->get()
            ->each(fn (TimeIn $item) => $item->date = CarbonImmutable::parse($item->date)->format('d/m/Y'));

        return response()->json([
            'data' => $history,
            'status' => 'success',
            'message' => 'History retrieved successfully',
        ]);
    }

    /**
     * Record time in / time out.
     *
     * Creates a time-in record. If the user already has an open record of the same `type` today,
     * that record is closed with a time out instead. Optionally attaches an `image` (multipart).
     */
    #[Group('Attendance', weight: 1)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function timein(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'place' => ['nullable', 'string', 'max:255'],
            'remark' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(config('staticdata.history.type'))],
            'image' => ['nullable', ...self::IMAGE_RULES],
        ]);

        $user = $request->user();
        $type = $validated['type'] ?? config('staticdata.history.type.overtime');

        $openRecord = $user->timeIns()
            ->open()
            ->whereDate('time_in', today())
            ->where('type', $type)
            ->first();

        if ($openRecord) {
            $openRecord->fill([
                'time_out' => now(),
                'latitude_out' => $validated['latitude'] ?? null,
                'longitude_out' => $validated['longitude'] ?? null,
                'place_out' => $validated['place'] ?? '',
                'remark_out' => $validated['remark'] ?? '',
            ])->save();

            $this->attachImage($request->file('image'), $openRecord);

            return $this->timeInResponse($openRecord, 'Masa keluar berjaya direkod');
        }

        $record = $user->timeIns()->create([
            'time_in' => now(),
            'date' => today()->toDateString(),
            'latitude_in' => $validated['latitude'] ?? null,
            'longitude_in' => $validated['longitude'] ?? null,
            'place_in' => $validated['place'] ?? '',
            'remark' => $validated['remark'] ?? '',
            'type' => $type,
        ]);

        $this->attachImage($request->file('image'), $record);

        return $this->timeInResponse($record, 'Masa masuk berjaya direkod');
    }

    /**
     * Get profile.
     *
     * The signed-in user.
     */
    #[Group('Account', weight: 3)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->setAttribute('hasCompleted', false);
        $user->setAttribute('fullname', $user->name);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile retrieved successfully',
            'data' => $user,
        ]);
    }

    /**
     * Download attendance PDF.
     *
     * The 50 most recent attendance records as a PDF file.
     */
    #[Group('Reports', weight: 2)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function reportDownload(Request $request): Response
    {
        $user = $request->user()->load('historyLimit');

        $html = view('exportpdf', [
            'name' => $user->name,
            'history' => $user->historyLimit,
        ])->render();

        $mpdf = new Mpdf(['tempDir' => storage_path('framework/cache/mpdf')]);
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('report_ot.pdf', Destination::STRING_RETURN), Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="report_ot.pdf"',
        ]);
    }

    /**
     * Upload attendance image.
     *
     * Attaches an image to one of the user's own attendance records.
     */
    #[Group('Attendance', weight: 1)]
    #[BodyParameter('token', 'API token returned by `POST /login`.', required: true, type: 'string')]
    public function uploadPicture(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', ...self::IMAGE_RULES],
            'id' => [
                'required',
                'integer',
                // A user may only attach images to their own records.
                Rule::exists('time_ins', 'id')->where('user_id', $request->user()->id),
            ],
        ]);

        $record = TimeIn::findOrFail($validated['id']);
        $image = $this->attachImage($request->file('image'), $record);

        return response()->json([
            'status' => 'success',
            'message' => 'Upload picture successful',
            'data' => $image,
        ]);
    }

    public function maps(Request $request): View
    {
        $validated = $request->validate([
            'location' => ['required', 'string', 'regex:' . self::LAT_LNG_PATTERN],
        ]);

        $embedUrl = 'https://www.google.com/maps/embed/v1/place?' . http_build_query([
            'key' => config('services.google.maps_key'),
            'q' => $validated['location'],
            'zoom' => 18,
        ]);

        return view('map', ['embedUrl' => $embedUrl]);
    }

    /**
     * Reverse geocode a location.
     *
     * Proxies the Google Geocoding API. Needs `GOOGLE_API_KEY`.
     */
    #[Group('Maps', weight: 4)]
    #[QueryParameter('token', 'API token returned by `POST /login`.', required: true, type: 'string')]
    #[QueryParameter(
        'location',
        'Latitude and longitude separated by a comma.',
        required: true,
        type: 'string',
        example: '3.2407552,101.7184256',
    )]
    public function places(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'location' => ['required', 'string', 'regex:' . self::LAT_LNG_PATTERN],
        ]);

        $apiKey = config('services.google.maps_key');

        if (empty($apiKey)) {
            return response()->json(['message' => 'Geocoding is not configured'], Response::HTTP_SERVICE_UNAVAILABLE);
        }

        $response = Http::timeout(10)->get('https://maps.googleapis.com/maps/api/geocode/json', [
            'latlng' => $validated['location'],
            'key' => $apiKey,
        ]);

        return response()->json($response->json(), $response->status());
    }

    public function webview(Request $request): View
    {
        return view('webview', ['user' => $request->user()]);
    }

    /**
     * Store an uploaded image on the public disk under a random name and link it to the record.
     */
    private function attachImage(?UploadedFile $file, TimeIn $record): ?TimeInImage
    {
        if (! $file) {
            return null;
        }

        $path = $file->store('images', 'public');

        return $record->images()->create([
            'name' => basename($path),
            'url' => url(Storage::url($path)),
        ]);
    }

    private function timeInResponse(TimeIn $record, string $message): JsonResponse
    {
        $record->setAttribute('hasCompleted', false);

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $record,
        ]);
    }
}
