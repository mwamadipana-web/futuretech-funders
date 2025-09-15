<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Project;
use App\Models\Mentor;
use App\Models\Investor;

class ChatbotController extends Controller
{
    public function respond(Request $request)
    {
        $query = trim((string) $request->input('message', ''));
        if ($query === '') {
            return response()->json(['answer' => 'Please type a question. For example: "How do I create a project?"']);
        }

        $q = Str::of($query)->lower()->replaceMatches('/[^a-z0-9\s]/', ' ')->squish()->value();
        $tokens = $this->tokenize($q);

        // Dynamic stats used in some answers
        $projectCount = Project::count();
        $mentorCount = Mentor::count();
        $investorCount = Investor::count();

        $faq = [
            [
                'keys' => ['create project','new project','start project','add project','launch project','project setup','publish project'],
                'answer' => 'Create a project from My Projects → Create Project. Fill in title, short description, category and stage, then Save. You can upload images/documents from the project page afterward.'
            ],
            [
                'keys' => ['find mentors','mentor','mentors','connect mentor','mentor help','guidance'],
                'answer' => "Open the Mentors tab to browse {$mentorCount} mentors. Filter by expertise/experience and click Message to start a conversation or Profile for details."
            ],
            [
                'keys' => ['find investors','investor','investors','funding','raise money','raise funds','get investment'],
                'answer' => "Open the Investors tab to explore {$investorCount} investors. Filter by focus areas and stage. Click Message to pitch or view their profile first."
            ],
            [
                'keys' => ['matches','matchmaking','compatibility','find matches','match score','recommendations'],
                'answer' => 'Use Find Matches from the header. We compute compatibility from your profile and projects; higher scores mean a better fit.'
            ],
            [
                'keys' => ['profile','edit profile','update profile','change details','update info','settings'],
                'answer' => 'Go to Profile Details → Edit Profile. Keep your skills, interests and links updated for better matching.'
            ],
            [
                'keys' => ['engagement','views','likes','comments','shares','analytics','stats','statistics'],
                'answer' => 'On each project page you can like and comment. Views, likes, comments and shares drive the Engagement Rate shown in Project Stats.'
            ],
            [
                'keys' => ['funding progress','how funding works','funded','amount raised','raise amount','target amount'],
                'answer' => 'Set Funding Amount Needed in the project. Funding Progress = amount_raised ÷ amount_needed. Update raised amounts from Edit Project.'
            ],
            [
                'keys' => ['projects','how many projects','project count','number of projects','total projects'],
                'answer' => "There are currently {$projectCount} projects on the platform. Use My Projects to manage yours."
            ],
            [
                'keys' => ['support','help','contact'],
                'answer' => 'Need help? Message an admin via Messages or use the support email in the footer. I can also guide you—ask me anything about using the site.'
            ],
        ];

        // Score intents by fuzzy keyword overlap and choose the best match
        $bestScore = 0.0;
        $bestAnswer = null;
        foreach ($faq as $item) {
            $score = $this->scoreIntent($tokens, $item['keys']);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestAnswer = $item['answer'];
            }
        }
        if ($bestScore >= 0.35 && $bestAnswer) {
            return response()->json(['answer' => $bestAnswer]);
        }

        // Default fallback
        return response()->json([
            'answer' => 'I can help you use the site. Try: "Create project", "Find mentors", "Find investors", "Edit profile", or "How does matching work?"'
        ]);
    }

    private function tokenize(string $text): array
    {
        $stop = [
            'the','a','an','and','or','to','of','for','on','in','with','about','how','do','does','can','i','me','my','is','are','be','get','make','into','from','it','that','this','please'
        ];
        $parts = preg_split('/\s+/', $text) ?: [];
        $parts = array_values(array_filter($parts, function ($w) use ($stop) {
            return $w !== '' && !in_array($w, $stop, true);
        }));
        // add bigrams for more context
        $bigrams = [];
        for ($i = 0; $i < count($parts) - 1; $i++) {
            $bigrams[] = $parts[$i] . ' ' . $parts[$i+1];
        }
        return array_unique(array_merge($parts, $bigrams));
    }

    private function scoreIntent(array $tokens, array $phrases): float
    {
        $max = 0.0;
        foreach ($phrases as $p) {
            $p = Str::lower($p);
            foreach ($tokens as $t) {
                $sim = $this->similarity($t, $p);
                if ($sim > $max) $max = $sim;
            }
        }
        return $max; // 0..1
    }

    private function similarity(string $a, string $b): float
    {
        if ($a === $b) return 1.0;
        // normalized Levenshtein
        $len = max(strlen($a), strlen($b));
        if ($len === 0) return 0.0;
        $dist = levenshtein($a, $b);
        $lev = 1.0 - ($dist / $len);
        // Jaro-Winkler approximation using similar_text
        similar_text($a, $b, $pct);
        $jw = $pct / 100.0;
        return max($lev, $jw);
    }
}


