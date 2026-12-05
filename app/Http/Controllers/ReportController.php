<?php

namespace App\Http\Controllers;

use App\Models\TimeIn;
use Carbon\CarbonImmutable;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\PathParameter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Sample report endpoints. The payloads are static fixtures used by the mobile client demo.
 */
class ReportController extends Controller
{
    /**
     * Report categories: 1 = present (hadir), 2 = absent (tak hadir), 3 = leave (cuti), 4 =
     * approver (pelulus).
     */
    private const REPORT_TYPES = [1, 2, 3, 4];

    /**
     * List staff report (sample).
     *
     * Static sample data. Filter with `type`: 1 present, 2 absent, 3 leave, 4 approver.
     */
    #[Group('Reports', weight: 2)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in(self::REPORT_TYPES)],
        ]);

        $report = collect($this->sampleReport())
            ->when($validated['type'] ?? null, fn ($rows, $type) => $rows->where('type', (int) $type))
            ->values();

        return response()->json($report);
    }

    /**
     * Get attendance settings (sample).
     *
     * Clock-in settings and geofences, plus the user's previous record of the given `type` (1
     * attendance, 2 overtime).
     */
    #[Group('Attendance', weight: 1)]
    #[PathParameter('token', 'API token returned by `POST /login`.', example: 'your-api-token')]
    public function attendance(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in(config('staticdata.history.type'))],
        ]);

        $attendanceType = config('staticdata.history.type.attendance');
        $type = $validated['type'] ?? $attendanceType;

        $previous = $request->user()
            ->timeIns()
            ->where('type', $type)
            ->latest('time_in')
            ->first();

        if ((int) $type === $attendanceType) {
            return response()->json([
                'time_in_setting' => '9:00 AM',
                'time_out_setting' => '11:10 PM',
                'today_status' => 'Hadir',
                'location' => [
                    $this->location('3.2407552', '101.7184256', '0.5'),
                    $this->location('3.234193', '101.715760', '0.2'),
                    $this->location('3.2507552', '101.7284256', '0.2'),
                    $this->location('37.4219983', '-122.084', '0.1'),
                ],
                'previous_history' => $this->previousHistory($previous, 'Awal'),
            ]);
        }

        return response()->json([
            'time_in_setting' => '8:00 AM',
            'time_out_setting' => '5:00 PM',
            'today_status' => 'Hadir',
            'location' => [
                $this->location('3.2407552', '101.7184256', '0.5'),
                $this->location('3.2507552', '101.7284256', '0.2'),
            ],
            'previous_history' => $this->previousHistory($previous, 'Lambat'),
        ]);
    }

    /**
     * A geofence the user may clock in from. Distance is in kilometres.
     *
     * @return array{latitude: string, longitude: string, distance: string}
     */
    private function location(string $latitude, string $longitude, string $distance): array
    {
        return compact('latitude', 'longitude', 'distance');
    }

    /**
     * @return array{date: ?string, time_in: ?string, time_out: ?string, status: string}
     */
    private function previousHistory(?TimeIn $record, string $status): array
    {
        $format = fn (?string $value, string $pattern): ?string => $value
            ? CarbonImmutable::parse($value)->format($pattern)
            : null;

        return [
            'date' => $format($record?->time_in, 'Y-m-d'),
            'time_in' => $format($record?->time_in, 'g:i A'),
            'time_out' => $format($record?->time_out, 'g:i A'),
            'status' => $status,
        ];
    }

    /**
     * @return list<array<string, int|string>>
     */
    private function sampleReport(): array
    {
        $present = [
            'department' => 'IT',
            'unit' => 'Web Development',
            'working_hours' => 'WBF',
            'position' => 'Web Developer',
            'location_time_in' => '3F Office, Ground Floor',
            'time_in' => '8:00 AM',
            'time_out' => '5:00 PM',
            'late' => '00:00',
            'time_in_status' => 'On Time',
        ];

        $notClockedIn = array_merge($present, [
            'location_time_in' => '',
            'time_in' => '',
            'time_out' => '',
            'late' => '',
            'time_in_status' => '',
        ]);

        $johnDoe = ['name' => 'John Doe', 'staff_id' => '12345', ...$present, 'type' => 1];

        return [
            $johnDoe,
            ['name' => 'Jane Doe', 'staff_id' => '12346', ...$present, 'type' => 1],
            $johnDoe,
            $johnDoe,
            $johnDoe,
            ['name' => 'Juan Dela Cruz', 'staff_id' => '12347', ...$notClockedIn, 'type' => 2],
            ['name' => 'Maria Clara', 'staff_id' => '12348', ...$notClockedIn, 'type' => 3],
            ['name' => 'Pedro Penduko', 'staff_id' => '12349', ...$present, 'type' => 4],
        ];
    }
}
