<?php
namespace App\Http\Controllers;

use App\Models\UserAttempt;
use App\Models\UserClick;
use App\Models\Threat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttemptController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'video_id' => 'required|exists:videos,id',
        'clicks' => 'required|array', // array of seconds clicked
    ]);

    $videoId = $request->video_id;
    $clicks = $request->clicks;

    $threats = Threat::where('video_id', $videoId)->get();
    $totalScore = 0;
    $clicksSummary = [];
    $scoredThreats = []; // track threat yang sudah dapat skor

    foreach ($clicks as $clickSecond) {
        $scoreAwarded = 0;
        $matchedThreat = null;

        foreach ($threats as $threat) {
            $earliestTime = $threat->second_mark - $threat->pre_awareness_window;
            $latestTime = $threat->second_mark;

            if ($clickSecond >= $earliestTime && $clickSecond <= $latestTime) {
                // pastikan threat ini belum pernah diklaim
                if (!in_array($threat->id, $scoredThreats)) {
                    $timeDiff = $clickSecond - $earliestTime;
                    $scoreAwarded = max(
                        $threat->max_score - ($timeDiff * $threat->decrement_per_second),
                        0
                    );
                    $matchedThreat = $threat->id;

                    // tandai threat sudah diklaim
                    $scoredThreats[] = $threat->id;
                }
                break;
            }
        }

        $totalScore += $scoreAwarded;
        $clicksSummary[] = [
            'second' => $clickSecond,
            'score' => $scoreAwarded,
            'threat_id' => $matchedThreat
        ];
    }

    $attempt = UserAttempt::create([
        'user_id' => Auth::id(),
        'video_id' => $videoId,
        'total_score' => $totalScore,
        'clicks_summary' => json_encode($clicksSummary),
        'played_at' => now(),
    ]);

    foreach ($clicksSummary as $click) {
        UserClick::create([
            'attempt_id' => $attempt->id,
            'click_second' => $click['second'],
            'score_awarded' => $click['score'],
            'threat_id' => $click['threat_id'],
        ]);
    }

    return response()->json([
        'success' => true,
        'redirect_url' => route('attempts.result', $attempt->id)
    ]);
}







}